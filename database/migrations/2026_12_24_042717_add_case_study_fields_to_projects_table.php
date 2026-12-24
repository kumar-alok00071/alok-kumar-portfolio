<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->string('contribution_type')->default('personal')->after('role');
            $table->text('problem')->nullable()->after('summary');
            $table->json('objectives')->nullable()->after('problem');
            $table->json('responsibilities')->nullable()->after('objectives');
            $table->text('architecture')->nullable()->after('responsibilities');
            $table->json('features')->nullable()->after('architecture');
            $table->text('decisions')->nullable()->after('features');
            $table->text('outcome')->nullable()->after('decisions');
            $table->text('lessons_learned')->nullable()->after('outcome');
            $table->text('confidentiality_notes')->nullable()->after('lessons_learned');
            $table->string('demo_url')->nullable()->after('confidentiality_notes');
            $table->string('repository_url')->nullable()->after('demo_url');
            $table->string('image_path')->nullable()->after('repository_url');
            $table->json('screenshots')->nullable()->after('image_path');
            $table->boolean('featured')->default(false)->after('published');
        });

        $projects = DB::table('projects')->whereNull('slug')->get(['id', 'title']);

        foreach ($projects as $project) {
            $baseSlug = Str::slug($project->title) ?: 'project-'.$project->id;
            $slug = $baseSlug;
            $suffix = 2;

            while (DB::table('projects')->where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$suffix}";
                $suffix++;
            }

            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'contribution_type',
                'problem',
                'objectives',
                'responsibilities',
                'architecture',
                'features',
                'decisions',
                'outcome',
                'lessons_learned',
                'confidentiality_notes',
                'demo_url',
                'repository_url',
                'image_path',
                'screenshots',
                'featured',
            ]);
        });
    }
};
