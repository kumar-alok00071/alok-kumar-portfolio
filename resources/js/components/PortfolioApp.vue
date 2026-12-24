<script setup>
import { computed, defineComponent, h, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import {
    ArrowUpRight,
    BriefcaseBusiness,
    Check,
    Code2,
    Download,
    ExternalLink,
    FileText,
    Layers3,
    Mail,
    MapPin,
    Menu,
    MessageCircle,
    Moon,
    Send,
    Sparkles,
    Sun,
    X,
} from '@lucide/vue';

const root = document.getElementById('portfolio-app');
const profile = ref(JSON.parse(root.dataset.profile || '{}'));
const projects = ref(JSON.parse(root.dataset.projects || '[]'));
const experiences = ref(JSON.parse(root.dataset.experiences || '[]'));
const skillGroups = ref(JSON.parse(root.dataset.skillGroups || '[]'));
const resumeUrl = root.dataset.resumeUrl || '/resume';
const cvDownloadUrl = root.dataset.cvDownloadUrl || '/cv/download';
const privacyUrl = root.dataset.privacyUrl || '/privacy';
const statusMessage = ref(root.dataset.status || '');
const whatsappFollowupUrl = ref('');
const portraitUrl = '/images/alok-kumar.jpg';
const activeSection = ref('home');
const activeCategory = ref('All');
const mobileMenuOpen = ref(false);
const theme = ref(document.documentElement.classList.contains('dark') ? 'dark' : 'light');
const isSubmitting = ref(false);
const formError = ref('');
const fieldErrors = ref({});
let sectionObserver;

const form = reactive({
    name: '',
    email: '',
    company: '',
    opportunity: '',
    message: '',
    consent: false,
    website: '',
});

const navItems = [
    { id: 'home', label: 'Overview', icon: Sparkles },
    { id: 'about', label: 'About', icon: Code2 },
    { id: 'skills', label: 'Toolkit', icon: Layers3 },
    { id: 'projects', label: 'Projects', icon: BriefcaseBusiness },
    { id: 'experience', label: 'Experience', icon: ArrowUpRight },
    { id: 'contact', label: 'Contact', icon: Mail },
];

const categories = computed(() => {
    const unique = [...new Set(projects.value.map((project) => project.category).filter(Boolean))];
    return ['All', ...unique];
});

const filteredProjects = computed(() => {
    if (activeCategory.value === 'All') {
        return projects.value;
    }

    return projects.value.filter((project) => project.category === activeCategory.value);
});

const hasSocialLinks = computed(() => Boolean(profile.value.linkedinUrl || profile.value.githubUrl || profile.value.publicEmail));

const SectionHeading = defineComponent({
    props: {
        eyebrow: { type: String, required: true },
        title: { type: String, required: true },
        description: { type: String, default: '' },
    },
    setup(props) {
        return () => h('div', { class: 'mb-7' }, [
            h('p', { class: 'mb-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#698c2b] dark:text-accent' }, props.eyebrow),
            h('h2', { class: 'text-2xl font-semibold tracking-[-0.04em] sm:text-3xl' }, props.title),
            props.description ? h('p', { class: 'mt-3 max-w-2xl text-sm leading-6 text-muted dark:text-[#a1aaa3]' }, props.description) : null,
        ]);
    },
});

const FormField = defineComponent({
    props: {
        modelValue: { type: String, default: '' },
        label: { type: String, required: true },
        name: { type: String, required: true },
        type: { type: String, default: 'text' },
        placeholder: { type: String, default: '' },
        error: { type: String, default: '' },
        required: { type: Boolean, default: false },
    },
    emits: ['update:modelValue'],
    setup(props, { emit }) {
        return () => h('label', { class: 'block text-xs font-medium text-ink/80 dark:text-[#d0d7d1]', for: props.name }, [
            props.label,
            props.required ? h('span', { class: 'text-red-500' }, ' *') : null,
            h('input', {
                id: props.name,
                name: props.name,
                type: props.type,
                value: props.modelValue,
                placeholder: props.placeholder,
                required: props.required,
                'aria-invalid': Boolean(props.error),
                'aria-describedby': props.error ? `${props.name}-error` : undefined,
                maxlength: 255,
                class: 'mt-2 w-full rounded-xl border border-black/10 bg-[#fcfcfa] px-3.5 py-3 text-sm outline-none transition placeholder:text-muted/70 focus:border-[#91b83d] focus:ring-2 focus:ring-[#91b83d]/15 dark:border-white/10 dark:bg-[#141916] dark:text-white dark:placeholder:text-[#78817a]',
                onInput: (event) => emit('update:modelValue', event.target.value),
            }),
            props.error ? h('span', { id: `${props.name}-error`, class: 'mt-1 block text-xs text-red-600' }, props.error) : null,
        ]);
    },
});

const projectCountLabel = computed(() => `${projects.value.length.toString().padStart(2, '0')} ${projects.value.length === 1 ? 'project' : 'projects'}`);

function handleKeydown(event) {
    if (event.key === 'Escape' && mobileMenuOpen.value) {
        mobileMenuOpen.value = false;
    }
}

function formatDateRange(experience) {
    const format = (value) => {
        if (!value) {
            return '';
        }

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) {
            return value;
        }

        return date.toLocaleDateString('en-AU', { month: 'short', year: 'numeric' });
    };

    const start = format(experience.start_date);
    const end = experience.is_current ? 'Present' : (format(experience.end_date) || 'Present');

    return `${start} – ${end}`;
}

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);

    sectionObserver = new IntersectionObserver((entries) => {
        const visibleSection = entries
            .filter((entry) => entry.isIntersecting)
            .sort((first, second) => second.intersectionRatio - first.intersectionRatio)[0];

        if (visibleSection) {
            activeSection.value = visibleSection.target.id;
        }
    }, {
        rootMargin: '-15% 0px -65% 0px',
        threshold: [0, 0.15, 0.35, 0.6],
    });

    navItems.forEach((item) => {
        const section = document.getElementById(item.id);

        if (section) {
            sectionObserver.observe(section);
        }
    });
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeydown);
    sectionObserver?.disconnect();
});

function setSection(section) {
    activeSection.value = section;
    mobileMenuOpen.value = false;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.getElementById(section)?.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
}

function sendViaWhatsApp() {
    formError.value = '';
    if (!form.name.trim() || !form.email.trim() || !form.message.trim()) {
        formError.value = 'Please fill in your name, work email, and message before sending via WhatsApp.';
        return;
    }
    const lines = [
        'Hi Alok, new portfolio enquiry:',
        `Name: ${form.name.trim()}`,
        `Email: ${form.email.trim()}`,
    ];
    if (form.company.trim()) {
        lines.push(`Company: ${form.company.trim()}`);
    }
    if (form.opportunity.trim()) {
        lines.push(`Role: ${form.opportunity.trim()}`);
    }
    lines.push('', 'Message:', form.message.trim());
    const url = `/whatsapp?text=${encodeURIComponent(lines.join('\n'))}`;
    window.open(url, '_blank', 'noopener,noreferrer');
}

function toggleTheme() {
    theme.value = theme.value === 'dark' ? 'light' : 'dark';
    document.documentElement.classList.toggle('dark', theme.value === 'dark');

    try {
        localStorage.setItem('portfolio-theme', theme.value);
    } catch (error) {
        // The theme still changes for this visit if browser storage is unavailable.
    }
}

async function submitContact() {
    isSubmitting.value = true;
    formError.value = '';
    fieldErrors.value = {};
    statusMessage.value = '';

    try {
        const response = await fetch(root.dataset.contactUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(form),
        });
        const payload = await response.json();

        if (!response.ok) {
            if (response.status === 422 && payload.errors) {
                fieldErrors.value = payload.errors;
                formError.value = 'Please check the highlighted fields and try again.';
            } else if (response.status === 429) {
                formError.value = 'Too many messages were sent. Please wait a minute and try again.';
            } else {
                formError.value = payload.message || 'Your message could not be sent. Please try again.';
            }

            return;
        }

        statusMessage.value = payload.message;
        whatsappFollowupUrl.value = payload.whatsapp_url || '';
        Object.assign(form, {
            name: '',
            email: '',
            company: '',
            opportunity: '',
            message: '',
            consent: false,
            website: '',
        });

        if (whatsappFollowupUrl.value) {
            window.open(whatsappFollowupUrl.value, '_blank', 'noopener,noreferrer');
        }
    } catch (error) {
        formError.value = 'We could not reach the server. Please check your connection and try again.';
    } finally {
        isSubmitting.value = false;
    }
}
</script>

<template>
    <div class="min-h-screen lg:flex">
        <a class="sr-only rounded-full bg-accent px-4 py-2 font-semibold text-ink focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50" href="#home">Skip to content</a>

        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-black/5 bg-paper/95 px-5 py-3 backdrop-blur-xl dark:border-white/10 dark:bg-[#111513]/95 lg:hidden">
            <button class="flex items-center gap-3 text-left" type="button" @click="setSection('home')">
                <img :src="portraitUrl" alt="Alok Kumar portrait" class="h-10 w-10 rounded-2xl object-cover object-top ring-2 ring-accent/70">
                <span>
                    <span class="block text-sm font-semibold">{{ profile.name || 'Alok Kumar' }}</span>
                    <span class="block text-xs text-muted dark:text-[#a1aaa3]">Developer portfolio</span>
                </span>
            </button>
            <div class="flex items-center gap-2">
                <button
                    class="grid h-10 w-10 place-items-center rounded-full border border-black/10 text-ink transition hover:bg-black/5 dark:border-white/10 dark:text-white dark:hover:bg-white/10"
                    type="button"
                    :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                    @click="toggleTheme"
                >
                    <Sun v-if="theme === 'dark'" :size="18" />
                    <Moon v-else :size="18" />
                </button>
                <button
                    class="grid h-10 w-10 place-items-center rounded-full bg-ink text-white dark:bg-white dark:text-ink"
                    type="button"
                    :aria-label="mobileMenuOpen ? 'Close navigation menu' : 'Open navigation menu'"
                    :aria-expanded="mobileMenuOpen"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <X v-if="mobileMenuOpen" :size="19" />
                    <Menu v-else :size="19" />
                </button>
            </div>
        </header>

        <aside class="hidden w-[286px] shrink-0 overflow-y-auto border-r border-black/5 bg-[#fbfcf9] px-6 py-5 dark:border-white/10 dark:bg-[#151a17] lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col">
            <button class="flex items-center gap-3 text-left" type="button" @click="setSection('home')">
                <img :src="portraitUrl" alt="Alok Kumar portrait" class="h-11 w-11 rounded-2xl object-cover object-top ring-2 ring-ink/10 dark:ring-accent/60">
                <span>
                    <span class="block text-sm font-semibold tracking-tight">{{ profile.name || 'Alok Kumar' }}</span>
                    <span class="block text-xs text-muted dark:text-[#a1aaa3]">Developer portfolio</span>
                </span>
            </button>

            <div class="my-4 rounded-2xl border border-black/[0.06] bg-white p-3.5 dark:border-white/10 dark:bg-white/[0.035]">
                <div class="flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-lime-500 opacity-40"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-lime-500"></span>
                    </span>
                    <span class="text-xs font-semibold uppercase tracking-[0.12em] text-muted dark:text-[#a1aaa3]">Open to opportunities</span>
                </div>
                <p class="mb-0 mt-2 text-xs leading-5 text-ink/80 dark:text-[#d9dfd9]">{{ profile.availability || 'Full-time remote roles with Australian companies.' }}</p>
            </div>

            <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-muted dark:text-[#89928b]">Navigate</p>
            <nav aria-label="Main navigation" class="space-y-0.5">
                <button
                    v-for="item in navItems"
                    :key="item.id"
                    type="button"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-sm transition"
                    :class="activeSection === item.id
                        ? 'bg-ink text-white dark:bg-accent dark:text-ink'
                        : 'text-muted hover:bg-black/[0.04] hover:text-ink dark:text-[#a1aaa3] dark:hover:bg-white/[0.06] dark:hover:text-white'"
                    :aria-current="activeSection === item.id ? 'location' : undefined"
                    @click="setSection(item.id)"
                >
                    <component :is="item.icon" :size="17" :stroke-width="1.8" />
                    <span class="flex-1">{{ item.label }}</span>
                    <span v-if="item.id === 'projects'" class="text-[10px] opacity-60">{{ projectCountLabel.split(' ')[0] }}</span>
                </button>
            </nav>

            <div class="mt-4 space-y-2 border-t border-black/[0.06] pt-4 dark:border-white/10">
                <a
                    v-if="profile.cvAvailable"
                    :href="cvDownloadUrl"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-ink px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-[#2a3832] dark:bg-accent dark:text-ink dark:hover:bg-[#e1ff84]"
                >
                    <Download :size="14" /> Download CV
                </a>
                <a
                    :href="resumeUrl"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-black/10 px-3 py-2.5 text-xs font-semibold text-ink transition hover:bg-black/[0.04] dark:border-white/15 dark:text-white dark:hover:bg-white/[0.06]"
                >
                    <FileText :size="14" /> View Resume
                </a>
                <div v-if="hasSocialLinks" class="flex flex-wrap items-center justify-center gap-3 pt-2 text-[11px] font-medium text-muted dark:text-[#a1aaa3]">
                    <a v-if="profile.linkedinUrl" :href="profile.linkedinUrl" target="_blank" rel="noopener noreferrer" class="underline-offset-4 hover:text-ink hover:underline dark:hover:text-white">LinkedIn</a>
                    <a v-if="profile.githubUrl" :href="profile.githubUrl" target="_blank" rel="noopener noreferrer" class="underline-offset-4 hover:text-ink hover:underline dark:hover:text-white">GitHub</a>
                    <a v-if="profile.publicEmail" :href="`mailto:${profile.publicEmail}`" class="underline-offset-4 hover:text-ink hover:underline dark:hover:text-white">Email</a>
                </div>
            </div>

            <div class="mt-auto pt-4">
                <div class="flex items-center justify-between px-1 text-[11px] text-muted dark:text-[#89928b]">
                    <span>Based in {{ profile.location || 'India' }}</span>
                    <span>© {{ new Date().getFullYear() }}</span>
                </div>
            </div>
        </aside>

        <div v-if="mobileMenuOpen" class="fixed inset-0 z-20 bg-black/30 lg:hidden" @click="mobileMenuOpen = false"></div>
        <nav
            v-if="mobileMenuOpen"
            aria-label="Mobile navigation"
            class="fixed inset-x-0 top-[65px] z-30 border-b border-black/5 bg-paper px-5 py-4 shadow-xl dark:border-white/10 dark:bg-[#151a17] lg:hidden"
        >
            <button
                v-for="item in navItems"
                :key="item.id"
                type="button"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm text-ink dark:text-white"
                @click="setSection(item.id)"
            >
                <component :is="item.icon" :size="17" />
                {{ item.label }}
                <ArrowUpRight class="ml-auto text-muted" :size="15" />
            </button>
            <div class="mt-3 flex flex-wrap gap-2 border-t border-black/[0.07] pt-3 dark:border-white/10">
                <a v-if="profile.cvAvailable" :href="cvDownloadUrl" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-ink px-3 py-2.5 text-xs font-semibold text-white dark:bg-accent dark:text-ink">
                    <Download :size="14" /> Download CV
                </a>
                <a :href="resumeUrl" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-black/10 px-3 py-2.5 text-xs font-semibold text-ink dark:border-white/15 dark:text-white">
                    <FileText :size="14" /> Resume
                </a>
            </div>
        </nav>

        <main class="min-w-0 flex-1">
            <div class="mx-auto max-w-[1060px] px-5 pb-16 sm:px-8 lg:px-12">
                <div class="hidden h-[56px] lg:block">
                    <button
                        class="fixed right-8 top-7 z-40 grid h-10 w-10 place-items-center rounded-full border border-black/10 bg-paper text-muted shadow-sm transition hover:bg-white hover:text-ink focus-visible:outline-offset-2 dark:border-white/10 dark:bg-[#151a17] dark:text-[#b4bdb6] dark:hover:bg-white/[0.06] dark:hover:text-white"
                        type="button"
                        :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                        :title="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                        @click="toggleTheme"
                    >
                        <Sun v-if="theme === 'dark'" :size="18" />
                        <Moon v-else :size="18" />
                    </button>
                </div>

                <section id="home" class="scroll-mt-28 pb-16 pt-10 sm:pt-16 lg:pt-9">
                    <div class="mb-8 flex flex-wrap items-center gap-2 text-xs font-medium text-muted dark:text-[#a1aaa3]">
                        <span class="flex items-center gap-1.5"><MapPin :size="14" /> {{ profile.location || 'India' }}</span>
                        <span class="text-black/20 dark:text-white/20">/</span>
                        <span>Remote-first</span>
                        <span class="text-black/20 dark:text-white/20">/</span>
                        <span>Australia-friendly</span>
                    </div>
                    <div class="relative overflow-hidden rounded-[28px] bg-ink px-6 py-9 text-white sm:px-10 sm:py-12 lg:px-12 lg:py-14">
                        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
                        <div class="pointer-events-none absolute -right-4 -top-12 h-48 w-48 rounded-full border border-white/10"></div>
                        <div class="pointer-events-none absolute bottom-[-110px] right-[26%] h-48 w-48 rounded-full bg-accent/10 blur-3xl"></div>
                        <div class="relative grid items-center gap-10 lg:grid-cols-[1.35fr_0.65fr]">
                            <div class="max-w-3xl">
                            <p class="mb-5 flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.22em] text-accent">
                                <Sparkles :size="14" />
                                {{ profile.title || 'Full Stack Developer · AI Application Developer' }}
                            </p>
                            <h1 class="max-w-2xl text-4xl font-semibold leading-[1.08] tracking-[-0.055em] sm:text-5xl lg:text-[62px]">
                                Thoughtful software.<br class="hidden sm:block">
                                <span class="text-accent">Built for people.</span>
                            </h1>
                            <p class="mt-6 max-w-xl text-sm leading-7 text-white/70 sm:text-base">
                                {{ profile.summary }}
                            </p>
                            <p class="mt-3 max-w-xl text-xs leading-6 text-white/50">
                                Interested in working across Australian time zones and discussing employment arrangements that work for both sides.
                            </p>
                            <div class="mt-8 flex flex-wrap gap-3">
                                <button class="inline-flex items-center gap-2 rounded-full bg-accent px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e1ff84]" type="button" @click="setSection('projects')">
                                    Explore projects <ArrowUpRight :size="16" />
                                </button>
                                <a :href="resumeUrl" class="inline-flex items-center gap-2 rounded-full border border-white/20 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                                    View resume <FileText :size="15" />
                                </a>
                                <a v-if="profile.cvAvailable" :href="cvDownloadUrl" class="inline-flex items-center gap-2 rounded-full border border-white/20 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                                    Download CV <Download :size="15" />
                                </a>
                                <button class="inline-flex items-center gap-2 rounded-full border border-white/15 px-5 py-3 text-sm font-semibold text-white/85 transition hover:bg-white/10" type="button" @click="setSection('contact')">
                                    Get in touch <Mail :size="15" />
                                </button>
                            </div>
                            <div class="mt-10 flex flex-wrap gap-x-7 gap-y-3 border-t border-white/10 pt-5 text-xs text-white/60">
                                <span class="flex items-center gap-2"><Check class="text-accent" :size="14" /> Full-time remote roles</span>
                                <span class="flex items-center gap-2"><Check class="text-accent" :size="14" /> Based in {{ profile.location || 'India' }}</span>
                                <span class="flex items-center gap-2"><Check class="text-accent" :size="14" /> Open to Australian teams</span>
                            </div>
                            </div>
                            <div class="hidden justify-end lg:flex">
                                <div class="relative">
                                    <div class="absolute -inset-2 rounded-[26px] border border-accent/30"></div>
                                    <img :src="portraitUrl" alt="Alok Kumar — Senior Full-Stack Software Engineer" class="relative h-64 w-64 rounded-[22px] object-cover object-top shadow-2xl ring-2 ring-white/15">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-7 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-black/[0.06] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]">
                            <span class="text-xs text-muted dark:text-[#a1aaa3]">Focus</span>
                            <p class="mb-0 mt-2 text-sm font-semibold">Full-stack &amp; AI products</p>
                        </div>
                        <div class="rounded-2xl border border-black/[0.06] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]">
                            <span class="text-xs text-muted dark:text-[#a1aaa3]">Currently building with</span>
                            <p class="mb-0 mt-2 text-sm font-semibold">Laravel · Vue · Tailwind</p>
                        </div>
                        <div class="rounded-2xl border border-black/[0.06] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]">
                            <span class="text-xs text-muted dark:text-[#a1aaa3]">Availability</span>
                            <p class="mb-0 mt-2 text-sm font-semibold">Remote · Full-time</p>
                        </div>
                    </div>
                </section>

                <section id="about" class="scroll-mt-10 border-t border-black/[0.07] py-14 dark:border-white/10 sm:py-16">
                    <SectionHeading eyebrow="A little about me" title="Building with curiosity and care." />
                    <div class="grid gap-8 md:grid-cols-[1.1fr_0.9fr]">
                        <div>
                            <p class="text-base leading-8 text-ink/75 dark:text-[#c5cdc6]">
                                I enjoy turning complex requirements into clear, dependable software. My interests span full-stack web development, SaaS products, and practical AI-powered applications.
                            </p>
                            <p class="mt-4 text-sm leading-7 text-muted dark:text-[#a1aaa3]">
                                {{ profile.remoteNote }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-[#eef1e9] p-6 dark:bg-white/[0.05]">
                            <p class="mb-4 text-xs font-semibold uppercase tracking-[0.16em] text-muted dark:text-[#a1aaa3]">What I care about</p>
                            <ul class="space-y-4 text-sm">
                                <li class="flex gap-3"><Check class="mt-0.5 shrink-0 text-[#648b1d] dark:text-accent" :size="17" /><span>Useful features over unnecessary complexity</span></li>
                                <li class="flex gap-3"><Check class="mt-0.5 shrink-0 text-[#648b1d] dark:text-accent" :size="17" /><span>Accessible interfaces and clear interactions</span></li>
                                <li class="flex gap-3"><Check class="mt-0.5 shrink-0 text-[#648b1d] dark:text-accent" :size="17" /><span>Reliable delivery and honest communication</span></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="skills" class="scroll-mt-10 border-t border-black/[0.07] py-14 dark:border-white/10 sm:py-16">
                    <SectionHeading eyebrow="Tools & interests" title="An evidence-backed toolkit." description="Skills are grouped by area and linked to published work where verified—no arbitrary percentage bars." />
                    <div v-if="skillGroups.length" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <article v-for="(group, index) in skillGroups" :key="group.category" class="rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]">
                            <div class="mb-4 flex items-center justify-between">
                                <span class="grid h-9 w-9 place-items-center rounded-xl" :class="index === 0 ? 'bg-[#eaf4d2] text-[#55771e] dark:bg-accent/15 dark:text-accent' : 'bg-[#f0f1ed] text-muted dark:bg-white/[0.07] dark:text-[#c0c9c1]'">
                                    <Code2 v-if="index === 0" :size="17" />
                                    <Layers3 v-else :size="17" />
                                </span>
                                <span class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted dark:text-[#89928b]">0{{ index + 1 }}</span>
                            </div>
                            <h3 class="text-sm font-semibold">{{ group.category }}</h3>
                            <ul class="mt-4 space-y-2.5">
                                <li v-for="skill in group.items" :key="skill.id" class="text-xs">
                                    <span class="font-semibold text-ink/90 dark:text-[#e1e7e2]">{{ skill.name }}</span>
                                    <p v-if="skill.description" class="mt-0.5 leading-5 text-muted dark:text-[#a1aaa3]">{{ skill.description }}</p>
                                </li>
                            </ul>
                        </article>
                    </div>
                </section>

                <section id="projects" class="scroll-mt-10 border-t border-black/[0.07] py-14 dark:border-white/10 sm:py-16">
                    <SectionHeading eyebrow="Selected work" title="Projects with a purpose." description="A focused, evidence-led collection. Select any project to read the full structured case study." />

                    <div v-if="categories.length > 2" class="mb-6 flex flex-wrap gap-2" role="group" aria-label="Filter projects by category">
                        <button
                            v-for="category in categories"
                            :key="category"
                            type="button"
                            class="rounded-full px-4 py-1.5 text-xs font-semibold transition"
                            :class="activeCategory === category
                                ? 'bg-ink text-white dark:bg-accent dark:text-ink'
                                : 'border border-black/10 text-muted hover:bg-black/[0.04] hover:text-ink dark:border-white/15 dark:text-[#a1aaa3] dark:hover:bg-white/[0.06] dark:hover:text-white'"
                            :aria-pressed="activeCategory === category"
                            @click="activeCategory = category"
                        >
                            {{ category }}
                        </button>
                    </div>

                    <div v-if="filteredProjects.length" class="grid gap-4 md:grid-cols-2">
                        <article v-for="(project, index) in filteredProjects" :key="project.id" class="group flex flex-col overflow-hidden rounded-2xl border border-black/[0.07] bg-white transition hover:-translate-y-1 hover:shadow-xl hover:shadow-black/[0.04] dark:border-white/10 dark:bg-white/[0.035] dark:hover:shadow-black/20">
                            <div class="relative flex h-40 items-end overflow-hidden bg-[#e8eddc] p-5 dark:bg-[#273126]">
                                <div class="absolute -right-4 -top-12 h-40 w-40 rounded-full border border-black/10 dark:border-white/10"></div>
                                <div class="absolute -right-[-28px] -top-5 h-28 w-28 rounded-full border border-black/10 dark:border-white/10"></div>
                                <div class="absolute bottom-[-42px] left-[35%] h-28 w-28 rounded-full bg-[#cce787]/60 blur-2xl"></div>
                                <span class="relative z-10 grid h-11 w-11 place-items-center rounded-2xl bg-white/75 text-ink backdrop-blur dark:bg-black/20 dark:text-accent">
                                    <Layers3 v-if="index === 0" :size="20" />
                                    <Code2 v-else :size="20" />
                                </span>
                                <span class="relative z-10 ml-auto rounded-full bg-white/75 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.1em] text-ink/70 backdrop-blur dark:bg-black/25 dark:text-white/75">{{ project.status }}</span>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#698c2b] dark:text-accent">{{ project.category }}</span>
                                    <ArrowUpRight class="text-muted transition group-hover:-translate-y-0.5 group-hover:translate-x-0.5 dark:text-[#89928b]" :size="17" />
                                </div>
                                <h3 class="mt-2 text-lg font-semibold tracking-tight">
                                    <a :href="`/projects/${project.slug}`" class="hover:text-[#698c2b] dark:hover:text-accent">{{ project.title }}</a>
                                </h3>
                                <p class="mt-2 text-sm leading-6 text-muted dark:text-[#a1aaa3]">{{ project.summary }}</p>
                                <p class="mt-4 text-xs text-ink/70 dark:text-[#c2cbc4]"><span class="font-semibold">Role:</span> {{ project.role }}</p>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <span v-for="technology in project.technologies" :key="technology" class="rounded-full border border-black/[0.07] px-2.5 py-1 text-[10px] text-muted dark:border-white/10 dark:text-[#b3bcb5]">{{ technology }}</span>
                                </div>
                                <div class="mt-auto flex flex-wrap items-center gap-4 border-t border-black/[0.06] pt-4 text-xs font-semibold dark:border-white/10" style="margin-top: 1.25rem;">
                                    <a :href="`/projects/${project.slug}`" class="inline-flex items-center gap-1.5 text-ink underline decoration-[#9ab553] underline-offset-4 hover:text-[#698c2b] dark:text-white dark:hover:text-accent">
                                        Read case study <ArrowUpRight :size="14" />
                                    </a>
                                    <a v-if="project.demo_url" :href="project.demo_url" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-muted hover:text-ink dark:text-[#a1aaa3] dark:hover:text-white">
                                        Demo <ExternalLink :size="12" />
                                    </a>
                                    <a v-if="project.repository_url" :href="project.repository_url" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-muted hover:text-ink dark:text-[#a1aaa3] dark:hover:text-white">
                                        Repo <ExternalLink :size="12" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div v-else class="rounded-2xl border border-dashed border-black/15 p-8 text-sm text-muted dark:border-white/15 dark:text-[#a1aaa3]">
                        No published projects match this filter yet.
                    </div>
                </section>

                <section id="experience" class="scroll-mt-10 border-t border-black/[0.07] py-14 dark:border-white/10 sm:py-16">
                    <SectionHeading eyebrow="Experience" title="The story behind the work." description="A clear timeline helps teams understand the context and contribution behind each role." />
                    <div v-if="experiences.length" class="space-y-4">
                        <article v-for="experience in experiences" :key="experience.id" class="rounded-2xl border border-black/[0.07] bg-white p-6 dark:border-white/10 dark:bg-white/[0.035] sm:p-7">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <div>
                                    <h3 class="text-base font-semibold">{{ experience.role }}</h3>
                                    <p class="mt-0.5 text-sm text-[#698c2b] dark:text-accent">{{ experience.organization }} · {{ experience.engagement_type }}</p>
                                </div>
                                <span class="text-xs font-medium text-muted dark:text-[#a1aaa3]">{{ formatDateRange(experience) }}</span>
                            </div>
                            <p v-if="experience.summary" class="mt-3 text-sm leading-6 text-muted dark:text-[#a1aaa3]">{{ experience.summary }}</p>
                            <ul v-if="experience.responsibilities?.length" class="mt-4 list-disc space-y-1.5 pl-5 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">
                                <li v-for="(item, idx) in experience.responsibilities" :key="idx">{{ item }}</li>
                            </ul>
                            <div v-if="experience.technologies?.length" class="mt-4 flex flex-wrap gap-2">
                                <span v-for="tech in experience.technologies" :key="tech" class="rounded-full border border-black/[0.07] px-2.5 py-1 text-[10px] text-muted dark:border-white/10 dark:text-[#b3bcb5]">{{ tech }}</span>
                            </div>
                        </article>
                    </div>
                    <div v-else class="rounded-2xl border border-black/[0.07] bg-white p-6 dark:border-white/10 dark:bg-white/[0.035] sm:p-8">
                        <div class="flex flex-col gap-5 sm:flex-row">
                            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#eaf4d2] text-[#55771e] dark:bg-accent/15 dark:text-accent"><BriefcaseBusiness :size="19" /></div>
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#698c2b] dark:text-accent">Profile detail to complete</p>
                                <h3 class="mt-2 text-base font-semibold">Add your verified experience</h3>
                                <p class="mt-2 max-w-2xl text-sm leading-6 text-muted dark:text-[#a1aaa3]">Add only confirmed job titles, organizations, dates, and disclosure-approved achievements in the <code class="font-mono text-xs">experiences</code> table before publishing.</p>
                                <button class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ink underline decoration-[#9ab553] underline-offset-4 dark:text-white" type="button" @click="setSection('contact')">Start a conversation <ArrowUpRight :size="15" /></button>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="contact" class="scroll-mt-10 border-t border-black/[0.07] py-14 dark:border-white/10 sm:py-16">
                    <div class="grid gap-9 lg:grid-cols-[0.9fr_1.1fr]">
                        <div>
                            <SectionHeading eyebrow="Say hello" title="Let's talk about what you're building." :description="profile.remoteNote" />
                            <div class="mt-6 rounded-2xl bg-[#eef1e9] p-5 dark:bg-white/[0.05]">
                                <p class="text-sm font-semibold">Direct contact &amp; links</p>
                                <div v-if="hasSocialLinks" class="mt-3 flex flex-col gap-2 text-sm">
                                    <a v-if="profile.publicEmail" :href="`mailto:${profile.publicEmail}`" class="inline-flex items-center gap-2 font-medium text-ink underline decoration-[#9ab553] underline-offset-4 dark:text-white">
                                        <Mail :size="14" /> {{ profile.publicEmail }}
                                    </a>
                                    <a v-if="profile.linkedinUrl" :href="profile.linkedinUrl" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-muted hover:text-ink dark:text-[#a1aaa3] dark:hover:text-white">
                                        LinkedIn <ExternalLink :size="13" />
                                    </a>
                                    <a v-if="profile.githubUrl" :href="profile.githubUrl" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-muted hover:text-ink dark:text-[#a1aaa3] dark:hover:text-white">
                                        GitHub <ExternalLink :size="13" />
                                    </a>
                                    <a href="/whatsapp" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-muted hover:text-ink dark:text-[#a1aaa3] dark:hover:text-white">
                                        WhatsApp <ExternalLink :size="13" />
                                    </a>
                                </div>
                                <p v-else class="mb-0 mt-2 text-xs leading-5 text-muted dark:text-[#a1aaa3]">Configure your verified email, LinkedIn, and GitHub URLs in <code class="font-mono">.env</code> when ready to publish. No unverified contact details are shown here.</p>
                            </div>
                        </div>
                        <form class="rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] sm:p-7" @submit.prevent="submitContact">
                            <div v-if="statusMessage" role="status" class="mb-5 rounded-xl bg-[#eff7dc] p-3 text-sm text-[#45651a] dark:bg-accent/10 dark:text-accent">
                                <div class="flex items-start gap-2">
                                    <Check class="mt-0.5 shrink-0" :size="17" />
                                    <span>{{ statusMessage }}</span>
                                </div>
                                <a v-if="whatsappFollowupUrl" :href="whatsappFollowupUrl" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-1.5 pl-6 text-xs font-semibold underline underline-offset-4">
                                    Open WhatsApp copy <ExternalLink :size="12" />
                                </a>
                            </div>
                            <div v-if="formError" role="alert" class="mb-5 rounded-xl bg-red-50 p-3 text-sm text-red-700 dark:bg-red-400/10 dark:text-red-300">{{ formError }}</div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <FormField v-model="form.name" label="Your name" name="name" placeholder="Jane Smith" :error="fieldErrors.name?.[0]" required />
                                <FormField v-model="form.email" label="Work email" name="email" type="email" placeholder="jane@company.com" :error="fieldErrors.email?.[0]" required />
                                <FormField v-model="form.company" label="Company" name="company" placeholder="Company name" :error="fieldErrors.company?.[0]" />
                                <FormField v-model="form.opportunity" label="Role / opportunity" name="opportunity" placeholder="Full Stack Developer" :error="fieldErrors.opportunity?.[0]" />
                            </div>
                            <label class="mt-4 block text-xs font-medium text-ink/80 dark:text-[#d0d7d1]" for="message">Message <span class="text-red-500">*</span></label>
                            <textarea id="message" v-model="form.message" name="message" required rows="4" maxlength="5000" placeholder="Tell me a little about the opportunity..." class="mt-2 w-full resize-y rounded-xl border border-black/10 bg-[#fcfcfa] px-3.5 py-3 text-sm outline-none transition placeholder:text-muted/70 focus:border-[#91b83d] focus:ring-2 focus:ring-[#91b83d]/15 dark:border-white/10 dark:bg-[#141916] dark:text-white dark:placeholder:text-[#78817a]" :aria-invalid="Boolean(fieldErrors.message)" :aria-describedby="fieldErrors.message ? 'message-error' : undefined"></textarea>
                            <p v-if="fieldErrors.message" id="message-error" class="mt-1 text-xs text-red-600">{{ fieldErrors.message[0] }}</p>
                            <div class="absolute -left-[10000px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                                <label for="website">Leave this field empty</label>
                                <input id="website" v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>
                            <label class="mt-4 flex cursor-pointer items-start gap-2.5 text-xs leading-5 text-muted dark:text-[#a1aaa3]">
                                <input v-model="form.consent" type="checkbox" name="consent" required class="mt-0.5 h-4 w-4 rounded border-black/20 accent-[#779d2c]">
                                <span>I agree that my details may be used to respond to this enquiry. <span class="text-red-500">*</span></span>
                            </label>
                            <p v-if="fieldErrors.consent" class="mt-1 text-xs text-red-600">{{ fieldErrors.consent[0] }}</p>
                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                <button class="inline-flex items-center gap-2 rounded-full bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2a3832] disabled:cursor-not-allowed disabled:opacity-60 dark:bg-accent dark:text-ink dark:hover:bg-[#e1ff84]" type="submit" :disabled="isSubmitting">
                                    <Send :size="15" /> {{ isSubmitting ? 'Sending...' : 'Send enquiry' }}
                                </button>
                                <button class="inline-flex items-center gap-2 rounded-full border border-emerald-600/40 bg-emerald-500/10 px-5 py-3 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-500/20 dark:border-emerald-400/40 dark:bg-emerald-500/15 dark:text-emerald-300 dark:hover:bg-emerald-500/25" type="button" @click="sendViaWhatsApp">
                                    <MessageCircle :size="15" /> Send via WhatsApp
                                </button>
                            </div>
                            <p class="mt-3 text-[11px] text-muted dark:text-[#89928b]">Your message is stored securely and routed via email &amp; WhatsApp.</p>
                        </form>
                    </div>
                </section>

                <footer class="flex flex-col gap-3 border-t border-black/[0.07] py-6 text-xs text-muted dark:border-white/10 dark:text-[#89928b] sm:flex-row sm:items-center sm:justify-between">
                    <span>Built with Laravel, Vue, Tailwind CSS, and SQLite.</span>
                    <div class="flex flex-wrap items-center gap-4">
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="/blog">Writing</a>
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="/products">Products</a>
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="/building">Building</a>
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="/ask">Ask</a>
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" :href="resumeUrl">Resume</a>
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" :href="privacyUrl">Privacy</a>
                        <span class="flex items-center gap-2"><MapPin :size="13" /> {{ profile.location || 'India' }} · Open to remote opportunities</span>
                    </div>
                </footer>
            </div>
        </main>
    </div>
</template>
