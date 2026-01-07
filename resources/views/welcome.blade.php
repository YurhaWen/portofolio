<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Bindhu Owen &mdash; Fullstack Developer Portfolio</title>

        <!-- Tailwind CSS (CDN) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            navy: {
                                900: '#020617',
                                800: '#020A2B',
                            },
                            accent: {
                                400: '#38bdf8',
                                500: '#0ea5e9',
                            },
                        },
                        fontFamily: {
                            sans: ['Inter', 'system-ui', 'sans-serif'],
                            mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
                        },
                    },
                },
            };
        </script>

        <!-- Fonts -->
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap"
            rel="stylesheet"
        />

        <style>
            html {
                scroll-behavior: smooth;
            }
            .nav-blur {
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
            }
            .hero-gradient {
                background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.24), transparent 60%),
                    radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.5), rgba(15, 23, 42, 1) 65%);
            }
            .underline-gradient {
                background-image: linear-gradient(to right, #38bdf8, #0ea5e9);
                background-size: 100% 2px;
                background-position: 0 100%;
                background-repeat: no-repeat;
            }
        </style>
    </head>
    <body class="min-h-screen bg-navy-900 text-slate-50 font-sans antialiased">
        <!-- Navigation -->
        <header class="fixed inset-x-0 top-0 z-40">
            <nav
                class="mx-auto mt-4 max-w-6xl rounded-2xl border border-slate-800/80 bg-navy-900/80 px-4 py-3 nav-blur shadow-[0_18px_60px_rgba(15,23,42,0.9)] sm:px-6 lg:px-8"
            >
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-2xl bg-gradient-to-br from-accent-500 to-sky-400 text-slate-950 font-semibold shadow-lg shadow-sky-500/40"
                        >
                            BO
                        </div>
                        <div class="leading-tight">
                            <p class="text-sm font-semibold tracking-wide">Bindhu Owen</p>
                            <p class="text-[11px] uppercase tracking-[0.18em] text-slate-400">Fullstack Developer</p>
                        </div>
                    </div>
                    <div class="hidden items-center gap-8 text-sm text-slate-200 md:flex">
                        <a href="#about" class="transition-colors hover:text-accent-400">About</a>
                        <a href="#projects" class="transition-colors hover:text-accent-400">Projects</a>
                        <a href="#skills" class="transition-colors hover:text-accent-400">Skills</a>
                        <a href="#contact" class="transition-colors hover:text-accent-400">Contact</a>
                        <a
                            href="#contact"
                            class="inline-flex items-center gap-2 rounded-full bg-accent-500 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-950 shadow-lg shadow-sky-500/40 transition hover:bg-accent-400"
                        >
                            Let&apos;s build
                            <span class="text-base">↗</span>
                        </a>
                    </div>
                    <button
                        id="mobile-toggle"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-700/90 text-slate-200 md:hidden"
                        aria-label="Toggle navigation"
                    >
                        <svg id="icon-open" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 7h16M4 12h10M4 17h16" />
                        </svg>
                        <svg
                            id="icon-close"
                            xmlns="http://www.w3.org/2000/svg"
                            class="hidden h-4 w-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div id="mobile-menu" class="hidden pt-3 text-sm text-slate-50 md:hidden">
                    <div class="flex flex-col gap-1.5">
                        <a href="#about" class="rounded-lg px-2 py-1.5 hover:bg-slate-900/80">About</a>
                        <a href="#projects" class="rounded-lg px-2 py-1.5 hover:bg-slate-900/80">Projects</a>
                        <a href="#skills" class="rounded-lg px-2 py-1.5 hover:bg-slate-900/80">Skills</a>
                        <a href="#contact" class="rounded-lg px-2 py-1.5 hover:bg-slate-900/80">Contact</a>
                    </div>
                </div>
            </nav>
        </header>

        <main class="pt-28 pb-20 sm:pt-32">
            <!-- Hero -->
            <section class="px-4 sm:px-6 lg:px-8">
                <div
                    class="mx-auto flex max-w-6xl flex-col gap-10 lg:grid lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] lg:items-center"
                >
                    <!-- Hero text -->
                    <div class="hero-gradient relative overflow-hidden rounded-3xl border border-sky-500/30 bg-navy-900/70 p-8 shadow-2xl">
                        <div
                            class="pointer-events-none absolute -left-24 top-0 h-40 w-40 rounded-full bg-sky-500/25 blur-3xl"
                        ></div>
                        <div
                            class="pointer-events-none absolute -right-16 bottom-0 h-40 w-40 rounded-full bg-indigo-500/40 blur-3xl"
                        ></div>

                        <div class="relative text-[11px] font-semibold uppercase tracking-[0.25em] text-sky-200">
                            My Portfolio
                        </div>

                        <div class="relative mt-6 space-y-5">
                            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl lg:text-5xl">
                                <span class="text-slate-100">Hi, I&apos;m</span>
                                <span class="block bg-gradient-to-r from-sky-300 via-cyan-200 to-sky-400 bg-clip-text text-transparent">
                                    Bindhu Owen
                                </span>
                            </h1>
                            <p class="max-w-xl text-sm leading-relaxed text-slate-200 sm:text-base">
                                I&apos;m a <span class="font-semibold text-sky-300">Fullstack Developer</span> who loves
                                turning ideas into reliable, real‑world applications &mdash; from beautiful,
                                responsive interfaces to secure, maintainable backends.
                            </p>
                            <p class="max-w-xl text-sm leading-relaxed text-slate-300">
                                I care about clean architecture, performance, and developer happiness. My typical stack
                                includes Laravel/PHP on the backend and modern JavaScript frameworks with Tailwind CSS
                                on the frontend.
                            </p>

                            <div class="mt-4 flex flex-wrap items-center gap-4">
                                <a
                                    href="#projects"
                                    class="inline-flex items-center justify-center gap-2 rounded-full bg-accent-500 px-5 py-2.5 text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-950 shadow-[0_18px_45px_rgba(56,189,248,0.55)] transition hover:bg-accent-400"
                                >
                                    View Projects
                                    <span class="text-sm">↗</span>
                                </a>
                                <a
                                    href="#contact"
                                    class="inline-flex items-center justify-center gap-2 rounded-full border border-sky-400/40 bg-navy-900/80 px-5 py-2.5 text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-100 transition hover:border-sky-300 hover:bg-slate-900/80"
                                >
                                    Contact Me
                                </a>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center gap-3 text-xs text-slate-300">
                                <div class="inline-flex items-center gap-2 rounded-full bg-slate-900/80 px-3 py-1.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(74,222,128,0.9)]"></span>
                                    <span>Available for remote &amp; freelance work</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="rounded-full bg-slate-900/80 px-3 py-1">Laravel · PHP</span>
                                    <span class="rounded-full bg-slate-900/80 px-3 py-1">TypeScript · Tailwind CSS</span>
                                    <span class="rounded-full bg-slate-900/80 px-3 py-1">MySQL · REST APIs</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hero side / code preview -->
                    <div class="relative mt-1 rounded-3xl border border-sky-500/25 bg-navy-800/70 p-5 shadow-2xl">
                        <div class="flex items-center justify-between text-[11px] text-slate-400">
                            <span class="font-mono">bindhu-owen/profile.ts</span>
                            <span class="rounded-full bg-slate-900/90 px-2 py-0.5 text-[10px] text-sky-300">preview</span>
                        </div>
                        <div class="mt-3 rounded-2xl bg-slate-950/90 p-4 ring-1 ring-slate-800/80">
                            <div class="mb-3 flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full bg-emerald-400/90"></span>
                                <span class="h-2 w-2 rounded-full bg-amber-400/90"></span>
                                <span class="h-2 w-2 rounded-full bg-rose-500/90"></span>
                            </div>
                            <pre
                                class="max-h-72 overflow-auto rounded-xl bg-gradient-to-br from-slate-950 to-slate-900 p-4 text-[11px] leading-relaxed text-sky-100 font-mono"
                            ><code>type Stack = {
  backend: string[];
  frontend: string[];
  tools: string[];
};

export const bindhuOwen = {
  name: "Bindhu Owen",
  role: "Fullstack Developer",
  stack: {
    backend: ["PHP", "Laravel", "Node.js"],
    frontend: ["TypeScript", "Tailwind CSS", "HTML", "CSS"],
    tools: ["REST APIs", "MySQL", "Git & CI/CD"],
  } as Stack,
  availableFor: ["Remote roles", "Freelance projects", "Technical collaboration"],
};</code></pre>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About -->
            <section id="about" class="mt-20 px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-6xl">
                    <div class="grid gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)]">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-slate-900/80 px-3 py-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                                <span class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-300">About</span>
                            </div>
                            <h2 class="mt-4 text-xl font-semibold tracking-tight text-slate-50 sm:text-2xl">
                                I design and build products with a
                                <span class="underline-gradient">fullstack perspective</span>.
                            </h2>
                            <p class="mt-4 text-sm leading-relaxed text-slate-300">
                                As a fullstack programmer, I&apos;m comfortable working across the entire stack:
                                front‑end components, backend APIs, databases, and deployment. I enjoy translating ideas
                                into clear technical plans and shipping features that feel fast and intuitive.
                            </p>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">
                                My code style focuses on readability and maintainability. I break problems into small,
                                testable pieces and use patterns that make it easy for teams to collaborate over time.
                            </p>
                        </div>
                        <div class="space-y-4 text-sm text-slate-200">
                            <div class="rounded-2xl border border-sky-500/20 bg-navy-800/80 p-4">
                                <p class="text-[11px] uppercase tracking-[0.22em] text-slate-400">What I&apos;m good at</p>
                                <ul class="mt-2 list-disc space-y-1.5 pl-4 text-xs text-slate-300 sm:text-[13px]">
                                    <li>Designing RESTful APIs and backend services in Laravel and PHP.</li>
                                    <li>Building responsive, modern UIs with Tailwind CSS, HTML, and JavaScript.</li>
                                    <li>Structuring databases, optimizing queries and using caching strategies.</li>
                                    <li>Integrating authentication, payments and third‑party APIs.</li>
                                </ul>
                            </div>
                            <div class="rounded-2xl border border-sky-500/20 bg-navy-800/80 p-4 text-xs text-slate-300">
                                <p class="text-[11px] uppercase tracking-[0.22em] text-accent-400">Engineering values</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <span class="rounded-full bg-slate-900/90 px-3 py-1">Readable over clever</span>
                                    <span class="rounded-full bg-slate-900/90 px-3 py-1">Small, focused components</span>
                                    <span class="rounded-full bg-slate-900/90 px-3 py-1">Automate what repeats</span>
                                    <span class="rounded-full bg-slate-900/90 px-3 py-1">Measure, then optimize</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="mt-20 px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-6xl">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-slate-900/80 px-3 py-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                                <span class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-300">Projects</span>
                            </div>
                            <h2 class="mt-4 text-xl font-semibold tracking-tight text-slate-50 sm:text-2xl">
                                Real projects I have designed, built, or maintained.
                            </h2>
                        </div>
                    </div>

                    <!-- Main projects -->
                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        <!-- ADVC Shopping Web -->
                        <article
                            class="group relative overflow-hidden rounded-2xl border border-sky-500/25 bg-navy-800/80 p-4 shadow-xl transition hover:-translate-y-1 hover:border-sky-300/60 hover:shadow-[0_22px_70px_rgba(56,189,248,0.35)]"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-slate-50">ADVC Shopping Web</h3>
                                <span class="rounded-full bg-sky-500/10 px-2.5 py-1 text-[10px] font-medium text-sky-200">
                                    HTML · CSS · College project
                                </span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                A simple but well‑structured shopping website created as a university assignment. I focused
                                on semantic HTML, clean CSS, and a layout that looks good on both desktop and mobile.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-[11px] text-slate-300">
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Responsive layout</li>
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Hand‑crafted CSS</li>
                            </ul>
                        </article>

                        <!-- floralish.my.id -->
                        <article
                            class="group relative overflow-hidden rounded-2xl border border-sky-500/25 bg-navy-800/80 p-4 shadow-xl transition hover:-translate-y-1 hover:border-sky-300/60 hover:shadow-[0_22px_70px_rgba(56,189,248,0.35)]"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-slate-50">floralish.my.id</h3>
                                <span class="rounded-full bg-sky-500/10 px-2.5 py-1 text-[10px] font-medium text-sky-200">
                                    Laravel · Tailwind CSS
                                </span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                A modern Laravel + Tailwind website for a floral‑themed brand. I implemented routing,
                                controllers, Blade views, and a clean Tailwind design to keep the UI fast and consistent.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-[11px] text-slate-300">
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Laravel Blade components</li>
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Tailwind utility‑first styling</li>
                            </ul>
                            <div class="mt-4 flex justify-end">
                                <a
                                    href="https://floralish.my.id"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-4 py-2 text-[11px] font-medium text-sky-200 transition hover:bg-sky-500/30 hover:text-sky-100"
                                >
                                    <span>Visit</span>
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Kageps.com -->
                        <article
                            class="group relative overflow-hidden rounded-2xl border border-sky-500/25 bg-navy-800/80 p-4 shadow-xl transition hover:-translate-y-1 hover:border-sky-300/60 hover:shadow-[0_22px_70px_rgba(56,189,248,0.35)]"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-slate-50">Kageps.com &mdash; Kage Private Server</h3>
                                <span class="rounded-full bg-sky-500/10 px-2.5 py-1 text-[10px] font-medium text-sky-200">
                                    C++ · Game server
                                </span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                A private server for the game Growtopia, written in C++. I worked on game logic,
                                networking, and server stability to keep players connected and the economy balanced.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-[11px] text-slate-300">
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Custom game logic</li>
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Networking &amp; performance</li>
                            </ul>
                            <div class="mt-4 flex justify-end">
                                <a
                                    href="https://kageps.com"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-4 py-2 text-[11px] font-medium text-sky-200 transition hover:bg-sky-500/30 hover:text-sky-100"
                                >
                                    <span>Visit</span>
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Warga Setempat Roleplay -->
                        <article
                            class="group relative overflow-hidden rounded-2xl border border-sky-500/25 bg-navy-800/80 p-4 shadow-xl transition hover:-translate-y-1 hover:border-sky-300/60 hover:shadow-[0_22px_70px_rgba(56,189,248,0.35)]"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-slate-50">Warga Setempat Roleplay</h3>
                                <span class="rounded-full bg-sky-500/10 px-2.5 py-1 text-[10px] font-medium text-sky-200">
                                    SA:MP · Pawno · MySQL
                                </span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                A San Andreas Multiplayer roleplay server. I scripted gameplay systems in Pawno,
                                integrated MySQL for player data, and tuned the experience to feel immersive and fair.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-[11px] text-slate-300">
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Roleplay systems &amp; commands</li>
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Database‑driven player data</li>
                            </ul>
                        </article>

                        <!-- AI SurvaAnalytics -->
                        <article
                            class="group relative overflow-hidden rounded-2xl border border-sky-500/25 bg-navy-800/80 p-4 shadow-xl transition hover:-translate-y-1 hover:border-sky-300/60 hover:shadow-[0_22px_70px_rgba(56,189,248,0.35)] md:col-span-2"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-slate-50">AI SurvaAnalytics</h3>
                                <span class="rounded-full bg-sky-500/10 px-2.5 py-1 text-[10px] font-medium text-sky-200">
                                    TypeScript · PostgreSQL · Python (AI)
                                </span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                An AI‑powered analytics project that combines a TypeScript backend, PostgreSQL storage,
                                and Python‑based machine learning. The goal is to process survey or behavioral data and
                                surface insights automatically.
                            </p>
                            <ul class="mt-3 flex flex-wrap gap-2 text-[11px] text-slate-300">
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">Data pipelines &amp; ETL</li>
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">ML models in Python</li>
                                <li class="rounded-full bg-slate-900/90 px-2.5 py-1">API integration with TypeScript</li>
                            </ul>
                        </article>
                    </div>

                    <!-- Clients -->
                    <div class="mt-10 border-t border-slate-800/80 pt-6">
                        <div class="mb-4 flex items-center gap-2">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                            <span class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-300">
                                Clients
                            </span>
                        </div>
                        <div class="grid gap-4 md:grid-cols-2 text-sm text-slate-200">
                            <div class="group rounded-2xl border border-sky-500/20 bg-navy-800/80 p-4 transition hover:-translate-y-1 hover:border-sky-300/60 hover:shadow-[0_22px_70px_rgba(56,189,248,0.35)]">
                                <p class="text-xs font-semibold text-slate-100">geoindosinergi.com</p>
                                <p class="mt-1 text-[11px] uppercase tracking-[0.18em] text-slate-400">
                                    Mining service website
                                </p>
                                <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                    Corporate website for a mining services company. I helped present their services,
                                    projects, and contact information with a professional, trustworthy design.
                                </p>
                                <div class="mt-4 flex justify-end">
                                    <a
                                        href="https://geoindosinergi.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-4 py-2 text-[11px] font-medium text-sky-200 transition hover:bg-sky-500/30 hover:text-sky-100"
                                    >
                                        <span>Visit</span>
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="group rounded-2xl border border-sky-500/20 bg-navy-800/80 p-4 transition hover:-translate-y-1 hover:border-sky-300/60 hover:shadow-[0_22px_70px_rgba(56,189,248,0.35)]">
                                <p class="text-xs font-semibold text-slate-100">ssp-lawyers.co.id</p>
                                <p class="mt-1 text-[11px] uppercase tracking-[0.18em] text-slate-400">
                                    Lawyers website
                                </p>
                                <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                    A law firm website that focuses on clarity and trust. I structured the pages for
                                    practice areas, team profiles, and contact details with a clean, formal layout.
                                </p>
                                <div class="mt-4 flex justify-end">
                                    <a
                                        href="https://ssp-lawyers.co.id"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-4 py-2 text-[11px] font-medium text-sky-200 transition hover:bg-sky-500/30 hover:text-sky-100"
                                    >
                                        <span>Visit</span>
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Skills -->
            <section id="skills" class="mt-20 px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-6xl">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-slate-900/80 px-3 py-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                                <span class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-300">Skills</span>
                            </div>
                            <h2 class="mt-4 text-xl font-semibold tracking-tight text-slate-50 sm:text-2xl">
                                A practical stack for building modern web applications.
                            </h2>
                        </div>
                        <div class="flex flex-wrap gap-1.5 text-[11px] text-slate-300">
                            <button
                                data-skill-filter="all"
                                class="skill-filter rounded-full bg-slate-900/90 px-3 py-1 font-medium text-sky-200 ring-1 ring-sky-400/70"
                            >
                                All
                            </button>
                            <button
                                data-skill-filter="backend"
                                class="skill-filter rounded-full bg-slate-900/70 px-3 py-1"
                            >
                                Backend
                            </button>
                            <button
                                data-skill-filter="frontend"
                                class="skill-filter rounded-full bg-slate-900/70 px-3 py-1"
                            >
                                Frontend
                            </button>
                            <button
                                data-skill-filter="tooling"
                                class="skill-filter rounded-full bg-slate-900/70 px-3 py-1"
                            >
                                Tooling
                            </button>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 text-sm text-slate-200 md:grid-cols-3">
                        <div class="skill-card rounded-2xl border border-sky-500/20 bg-navy-800/80 p-4" data-skill-type="backend">
                            <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Backend</p>
                            <ul class="mt-2 space-y-1.5 text-xs text-slate-300">
                                <li>PHP, Laravel, Node.js</li>
                                <li>RESTful API design &amp; authentication (JWT, Sanctum)</li>
                                <li>MySQL / PostgreSQL, query optimization, migrations</li>
                            </ul>
                        </div>
                        <div class="skill-card rounded-2xl border border-sky-500/20 bg-navy-800/80 p-4" data-skill-type="frontend">
                            <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Frontend</p>
                            <ul class="mt-2 space-y-1.5 text-xs text-slate-300">
                                <li>TypeScript, JavaScript, HTML, CSS</li>
                                <li>Tailwind CSS, modern responsive UI, accessibility</li>
                                <li>Component-based architecture, clean code practices</li>
                            </ul>
                        </div>
                        <div class="skill-card rounded-2xl border border-sky-500/20 bg-navy-800/80 p-4" data-skill-type="tooling">
                            <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Tooling &amp; Practices</p>
                            <ul class="mt-2 space-y-1.5 text-xs text-slate-300">
                                <li>Git, GitHub/GitLab, code reviews</li>
                                <li>Basic CI/CD, environment configuration</li>
                                <li>Clean architecture, SOLID principles, testing mindset</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section id="contact" class="mt-20 px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-6xl">
                    <div class="rounded-3xl border border-sky-500/25 bg-navy-800/80 p-6 shadow-2xl sm:p-8">
                        <div class="inline-flex items-center gap-2 rounded-full bg-slate-900/80 px-3 py-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                            <span class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-300">Contact</span>
                        </div>
                        <h2 class="mt-4 text-xl font-semibold tracking-tight text-slate-50 sm:text-2xl">
                            Reach out directly via social or chat.
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">
                            If you&apos;d like to talk about a project, collaboration, or role, you can contact me using
                            any of the channels below.
                        </p>

                        <div class="mt-5 grid gap-4 text-sm text-slate-200 sm:grid-cols-3">
                            <div class="rounded-2xl border border-sky-500/25 bg-navy-900/80 p-4">
                                <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Instagram</p>
                                <a
                                    href="https://instagram.com/bindhuowen"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="mt-1 block text-sm font-medium text-sky-300 hover:underline"
                                >
                                    @bindhuowen
                                </a>
                            </div>
                            <div class="rounded-2xl border border-sky-500/25 bg-navy-900/80 p-4">
                                <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Email</p>
                                <a
                                    href="mailto:Bindhuowen@gmail.com"
                                    class="mt-1 block text-sm font-medium text-sky-300 hover:underline break-all"
                                >
                                    bindhuowen@gmail.com
                                </a>
                            </div>
                            <div class="rounded-2xl border border-sky-500/25 bg-navy-900/80 p-4">
                                <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">WhatsApp</p>
                                <a
                                    href="https://wa.me/6285761427057"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="mt-1 block text-sm font-medium text-sky-300 hover:underline"
                                >
                                    0857 6142 7057
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-800/90 bg-navy-900/90 py-6 text-xs text-slate-400">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} Bindhu Owen. All rights reserved.</p>
                <p class="text-[11px]">
                    Built with <span class="text-accent-400">Laravel</span> &amp; <span class="text-accent-400">Tailwind CSS</span>.
                </p>
            </div>
        </footer>

        <!-- JavaScript: mobile menu, skills filter -->
        <script>
            // Mobile nav toggle
            const mobileToggle = document.getElementById('mobile-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-open');
            const iconClose = document.getElementById('icon-close');

            if (mobileToggle && mobileMenu && iconOpen && iconClose) {
                mobileToggle.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.contains('hidden');
                    mobileMenu.classList.toggle('hidden', !isHidden);
                    iconOpen.classList.toggle('hidden', !isHidden);
                    iconClose.classList.toggle('hidden', isHidden);
                });

                // Close menu when clicking a link
                mobileMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        iconOpen.classList.remove('hidden');
                        iconClose.classList.add('hidden');
                    });
                });
            }

            // Skills filter
            const skillButtons = document.querySelectorAll('.skill-filter');
            const skillCards = document.querySelectorAll('.skill-card');

            skillButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const filter = btn.getAttribute('data-skill-filter');
                    skillButtons.forEach((b) => {
                        b.classList.remove('ring-1', 'ring-sky-400/70', 'text-sky-200', 'bg-slate-900/90');
                        b.classList.add('bg-slate-900/70');
                    });
                    btn.classList.add('ring-1', 'ring-sky-400/70', 'text-sky-200', 'bg-slate-900/90');

                    skillCards.forEach((card) => {
                        const type = card.getAttribute('data-skill-type');
                        if (filter === 'all' || filter === type) {
                            card.classList.remove('hidden');
                        } else {
                            card.classList.add('hidden');
                        }
                    });
                });
            });

        </script>
    </body>
</html>


