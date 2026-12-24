<?php

namespace App\Services;

use App\Models\Experience;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Str;

class KnowledgeSearchService
{
    /**
     * @var array<int, string>
     */
    private const STOP_WORDS = [
        'the', 'and', 'for', 'are', 'but', 'not', 'you', 'all', 'can', 'has', 'had',
        'was', 'one', 'our', 'out', 'his', 'her', 'how', 'who', 'why', 'what', 'when',
        'where', 'which', 'with', 'about', 'from', 'have', 'this', 'that', 'does', 'did',
        'alok', 'kumar', 'tell', 'please', 'more', 'info', 'into', 'your',
    ];

    /**
     * Search only published, disclosure-approved portfolio records and return a grounded response.
     *
     * @return array{answer: string, sources: array<int, array{type: string, title: string, url: string, snippet: string}>}
     */
    public function ask(string $question): array
    {
        $terms = $this->extractTerms($question);

        if ($terms === []) {
            return [
                'answer' => 'Please ask a more specific question about projects, technical skills, remote availability, experience, or published articles.',
                'sources' => [],
            ];
        }

        $candidates = [];

        foreach ($this->profileDocuments() as $doc) {
            $score = $this->scoreDocument($doc['text'], $terms);
            if ($score > 0) {
                $candidates[] = [...$doc, 'score' => $score];
            }
        }

        foreach (Project::query()->where('published', true)->get() as $project) {
            $text = implode(' ', array_filter([
                $project->title,
                $project->category,
                $project->summary,
                $project->problem,
                $project->architecture,
                $project->role,
                is_array($project->technologies) ? implode(' ', $project->technologies) : '',
                is_array($project->features) ? implode(' ', $project->features) : '',
                $project->outcome,
            ]));
            $score = $this->scoreDocument($text, $terms);
            if ($score > 0) {
                $candidates[] = [
                    'type' => 'Project',
                    'title' => $project->title,
                    'url' => route('projects.show', $project),
                    'snippet' => Str::limit($project->summary, 200),
                    'score' => $score,
                ];
            }
        }

        foreach (Post::query()->where('published', true)->get() as $post) {
            $text = implode(' ', array_filter([
                $post->title,
                $post->category,
                $post->excerpt,
                $post->body,
                is_array($post->tags) ? implode(' ', $post->tags) : '',
            ]));
            $score = $this->scoreDocument($text, $terms);
            if ($score > 0) {
                $candidates[] = [
                    'type' => 'Article',
                    'title' => $post->title,
                    'url' => route('blog.show', $post),
                    'snippet' => Str::limit($post->excerpt, 200),
                    'score' => $score,
                ];
            }
        }

        foreach (Product::query()->where('published', true)->get() as $product) {
            $text = implode(' ', array_filter([
                $product->name,
                $product->tagline,
                $product->summary,
                $product->status,
                is_array($product->technologies) ? implode(' ', $product->technologies) : '',
            ]));
            $score = $this->scoreDocument($text, $terms);
            if ($score > 0) {
                $candidates[] = [
                    'type' => 'Product',
                    'title' => $product->name,
                    'url' => route('products.index'),
                    'snippet' => Str::limit($product->summary, 200),
                    'score' => $score,
                ];
            }
        }

        foreach (Experience::query()->where('public_disclosure_approved', true)->get() as $experience) {
            $text = implode(' ', array_filter([
                $experience->organization,
                $experience->role,
                $experience->engagement_type,
                $experience->summary,
                is_array($experience->responsibilities) ? implode(' ', $experience->responsibilities) : '',
                is_array($experience->technologies) ? implode(' ', $experience->technologies) : '',
            ]));
            $score = $this->scoreDocument($text, $terms);
            if ($score > 0) {
                $candidates[] = [
                    'type' => 'Experience',
                    'title' => "{$experience->role} at {$experience->organization}",
                    'url' => route('resume'),
                    'snippet' => Str::limit($experience->summary ?: $experience->engagement_type, 200),
                    'score' => $score,
                ];
            }
        }

        $matchingSkills = Skill::query()->get()->filter(function (Skill $skill) use ($terms): bool {
            $text = implode(' ', array_filter([$skill->name, $skill->category, $skill->description]));

            return $this->scoreDocument($text, $terms) > 0;
        });

        if ($matchingSkills->isNotEmpty()) {
            $candidates[] = [
                'type' => 'Skills',
                'title' => 'Technical Toolkit',
                'url' => route('home').'#skills',
                'snippet' => 'Matching skills listed in the portfolio: '.$matchingSkills->pluck('name')->join(', ').'.',
                'score' => min(5, $matchingSkills->count()),
            ];
        }

        usort($candidates, fn (array $a, array $b): int => $b['score'] <=> $a['score']);
        $topSources = array_slice($candidates, 0, 5);

        if ($topSources === []) {
            return [
                'answer' => 'No published, verified portfolio content matched that question. Try asking about Laravel, Vue, SQLite, remote availability, or published projects.',
                'sources' => [],
            ];
        }

        $summaryParts = array_map(
            fn (array $source): string => "{$source['title']} ({$source['type']}): {$source['snippet']}",
            array_slice($topSources, 0, 3),
        );

        return [
            'answer' => 'Based on verified portfolio content — '.implode(' ', $summaryParts),
            'sources' => array_map(fn (array $source): array => [
                'type' => $source['type'],
                'title' => $source['title'],
                'url' => $source['url'],
                'snippet' => $source['snippet'],
            ], $topSources),
        ];
    }

    /**
     * @return array<int, array{type: string, title: string, url: string, snippet: string, text: string}>
     */
    private function profileDocuments(): array
    {
        $summary = (string) config('portfolio.summary');
        $remoteNote = (string) config('portfolio.remote_note');
        $availability = (string) config('portfolio.availability');
        $title = (string) config('portfolio.title');
        $location = (string) config('portfolio.location');

        return [
            [
                'type' => 'Profile',
                'title' => config('portfolio.name').' — Overview',
                'url' => route('home'),
                'snippet' => Str::limit($summary, 200),
                'text' => "{$title} {$summary} {$location} portfolio developer full stack ai saas",
            ],
            [
                'type' => 'Availability',
                'title' => 'Remote Work & Australia Availability',
                'url' => route('home').'#about',
                'snippet' => Str::limit($remoteNote, 200),
                'text' => "{$availability} {$remoteNote} remote australia australian india time zone hire employment work visa",
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function extractTerms(string $question): array
    {
        $normalized = Str::lower(preg_replace('/[^a-zA-Z0-9\s]/', ' ', $question) ?? '');
        $parts = preg_split('/\s+/', trim($normalized)) ?: [];

        return array_values(array_unique(array_filter(
            $parts,
            fn (string $word): bool => strlen($word) >= 2 && ! in_array($word, self::STOP_WORDS, true),
        )));
    }

    /**
     * @param  array<int, string>  $terms
     */
    private function scoreDocument(string $text, array $terms): int
    {
        $haystack = Str::lower($text);
        $score = 0;

        foreach ($terms as $term) {
            if (str_contains($haystack, $term)) {
                $score++;
            }
        }

        return $score;
    }
}
