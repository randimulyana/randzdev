<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\LearningPath;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Post;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class PortfolioContentSeeder extends Seeder
{
    /**
     * Seed production-ready portfolio, blog, and learning platform content.
     */
    public function run(): void
    {
        if (! Role::where('name', 'admin')->exists()) {
            $this->call(RolePermissionSeeder::class);
        }

        $author = $this->resolveAuthor();

        DB::transaction(function () use ($author): void {
            $categories = $this->seedCategories();
            $technologies = $this->seedTechnologies();
            $tags = $this->seedTags();

            $this->seedProjects($categories, $technologies);
            $this->seedCertificates();
            $this->seedPosts($author, $categories, $tags);
            $this->seedLearningPaths($author, $tags);
        });
    }

    /**
     * Resolve the primary content author account without mutating existing passwords.
     */
    protected function resolveAuthor(): User
    {
        $existingAdmin = User::role('admin')->first()
            ?? User::where('email', config('admin.email', 'admin@randz.dev'))->first()
            ?? User::first();

        if ($existingAdmin !== null) {
            return $existingAdmin;
        }

        $author = User::firstOrCreate(
            ['email' => config('admin.email', 'admin@randz.dev')],
            [
                'name' => config('portfolio.profile.name', 'Randi'),
                'password' => Hash::make(Str::random(32)),
            ],
        );

        if (! $author->hasRole('admin')) {
            $author->assignRole('admin');
        }

        return $author;
    }

    /**
     * Seed core content categories keyed by slug.
     *
     * @return array<string, Category>
     */
    protected function seedCategories(): array
    {
        $definitions = [
            [
                'name' => 'Web Applications',
                'slug' => 'web-applications',
                'description' => 'Full-stack web platforms, SaaS tools, and custom client software systems.',
                'meta_title' => 'Web Applications — Randz.dev',
                'meta_description' => 'Explore full-stack web applications and real-world software engineering builds.',
            ],
            [
                'name' => 'Information Systems',
                'slug' => 'information-systems',
                'description' => 'Operational, school, and business management systems designed around real workflows.',
                'meta_title' => 'Information Systems — Randz.dev',
                'meta_description' => 'Case studies on operational and academic information systems built with Laravel.',
            ],
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'Laravel architecture, Eloquent patterns, security hardening, and automated testing.',
                'meta_title' => 'Laravel Articles & Guides — Randz.dev',
                'meta_description' => 'Practical Laravel engineering notes, patterns, and production tutorials.',
            ],
            [
                'name' => 'PHP',
                'slug' => 'php',
                'description' => 'Modern PHP fundamentals, object-oriented design, and clean backend craftsmanship.',
                'meta_title' => 'PHP Programming — Randz.dev',
                'meta_description' => 'Guides and tutorials covering modern PHP 8.3 features and best practices.',
            ],
            [
                'name' => 'Database & SQL',
                'slug' => 'database-sql',
                'description' => 'Relational schema design, indexing strategies, and MySQL query optimization.',
                'meta_title' => 'Database & SQL Optimization — Randz.dev',
                'meta_description' => 'Learn relational modeling, query indexing, and eliminating N+1 bottlenecks.',
            ],
            [
                'name' => 'DevOps & Git',
                'slug' => 'devops-git',
                'description' => 'Git workflows, Docker containers, Linux servers, and reliable cloud deployment.',
                'meta_title' => 'DevOps, Docker & Git — Randz.dev',
                'meta_description' => 'Production deployment checklists, Git branching workflows, and server setup.',
            ],
            [
                'name' => 'Frontend & UI',
                'slug' => 'frontend-ui',
                'description' => 'Blade components, Tailwind CSS v4, Alpine.js, and accessible server-rendered interfaces.',
                'meta_title' => 'Frontend & UI Engineering — Randz.dev',
                'meta_description' => 'Building clean, responsive, dark-mode-ready interfaces with Tailwind CSS and Blade.',
            ],
        ];

        $categories = [];

        foreach ($definitions as $item) {
            $categories[$item['slug']] = Category::updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }

        return $categories;
    }

    /**
     * Seed technical stack entries for portfolio projects.
     *
     * @return array<string, Technology>
     */
    protected function seedTechnologies(): array
    {
        $definitions = [
            ['name' => 'PHP', 'slug' => 'php', 'icon' => 'php'],
            ['name' => 'Laravel', 'slug' => 'laravel', 'icon' => 'laravel'],
            ['name' => 'MySQL', 'slug' => 'mysql', 'icon' => 'mysql'],
            ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css', 'icon' => 'tailwind'],
            ['name' => 'Alpine.js', 'slug' => 'alpine-js', 'icon' => 'alpine'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'icon' => 'javascript'],
            ['name' => 'Vite', 'slug' => 'vite', 'icon' => 'vite'],
            ['name' => 'Docker', 'slug' => 'docker', 'icon' => 'docker'],
            ['name' => 'Linux', 'slug' => 'linux', 'icon' => 'linux'],
            ['name' => 'Git', 'slug' => 'git', 'icon' => 'git'],
            ['name' => 'Pest PHP', 'slug' => 'pest-php', 'icon' => 'pest'],
            ['name' => 'FrankenPHP', 'slug' => 'frankenphp', 'icon' => 'frankenphp'],
            ['name' => 'Bootstrap', 'slug' => 'bootstrap', 'icon' => 'bootstrap'],
            ['name' => 'Midtrans', 'slug' => 'midtrans', 'icon' => 'midtrans'],
            ['name' => 'Nginx', 'slug' => 'nginx', 'icon' => 'nginx'],
            ['name' => 'Railway', 'slug' => 'railway', 'icon' => 'railway'],
        ];

        $technologies = [];

        foreach ($definitions as $item) {
            $technologies[$item['slug']] = Technology::updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }

        return $technologies;
    }

    /**
     * Seed blog topic tags keyed by slug.
     *
     * @return array<string, Tag>
     */
    protected function seedTags(): array
    {
        $names = [
            'php' => 'PHP',
            'laravel' => 'Laravel',
            'mysql' => 'MySQL',
            'tailwind-css' => 'Tailwind CSS',
            'alpinejs' => 'Alpine.js',
            'docker' => 'Docker',
            'git' => 'Git',
            'beginner' => 'Beginner',
            'architecture' => 'Architecture',
            'security' => 'Security',
            'testing' => 'Testing',
            'deployment' => 'Deployment',
            'eloquent' => 'Eloquent',
            'web-development' => 'Web Development',
        ];

        $tags = [];

        foreach ($names as $slug => $name) {
            $tags[$slug] = Tag::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'slug' => $slug],
            );
        }

        return $tags;
    }

    /**
     * Seed featured and supporting portfolio case studies.
     *
     * @param  array<string, Category>  $categories
     * @param  array<string, Technology>  $technologies
     */
    protected function seedProjects(array $categories, array $technologies): void
    {
        $baseDate = Carbon::now();

        $definitions = [
            [
                'category_slug' => 'web-applications',
                'technology_slugs' => ['php', 'laravel', 'mysql', 'tailwind-css', 'alpine-js', 'vite', 'pest-php', 'frankenphp'],
                'attributes' => [
                    'title' => 'Randz.dev — Developer Portfolio & Learning Platform',
                    'slug' => 'randzdev-platform',
                    'short_description' => 'Server-rendered Laravel 13 monolith uniting a personal developer portfolio, Markdown technical blog, and structured programming learning paths with RBAC.',
                    'thumbnail' => '/images/projects/randzdev-platform.svg',
                    'role' => 'Solo Architect & Full-Stack Engineer',
                    'status' => 'completed',
                    'repository_url' => 'https://github.com/randzdev/randzdev',
                    'live_url' => 'https://randz.dev',
                    'started_at' => '2026-09-15',
                    'completed_at' => '2026-11-03',
                    'featured' => true,
                    'published_at' => $baseDate->copy()->subDays(2),
                    'description' => <<<'TEXT'
PROJECT OVERVIEW
Randz.dev is built around the core philosophy "Build. Learn. Document. Share." Instead of acting as a static online resume, the platform unifies project case studies, deep-dive engineering articles, and sequential beginner-friendly programming tracks in one maintainable Laravel 13 application.

PROBLEM
Many developer portfolios stop at static cards and external links, separating personal work from technical writing and structured teaching materials. Managing multiple platforms also fragments SEO authority and creates friction when documenting real project lessons.

SOLUTION
Designed a clean server-rendered Laravel MVC monolith backed by MySQL, Blade components, Tailwind CSS v4, and Spatie Laravel Permission. Public visitors can explore projects, filter blog content, search across articles and projects, and follow guided lessons without being forced to log in.

KEY FEATURES
• Portfolio showcase with featured case studies, categorized technical stacks, and developer journey timeline
• Full Blog CMS with draft/published/archived lifecycle, auto reading time, categories, tags, and SEO metadata
• Learning Platform with ordered curriculum paths, sequential Next/Previous lesson navigation, and interactive code blocks
• Safe Markdown renderer stripping unsafe HTML while providing Highlight.js syntax highlighting and one-click copy
• Granular RBAC (Admin, Author, User) enforced via Form Requests, Policies, and scoped route model binding
• Dynamic XML sitemap, robots rules, global Light/Dark/System theme toggle, and rate-limited contact inbox

CHALLENGES & SOLUTIONS
• Preventing IDOR on nested lesson routes: applied scoped route model binding so a lesson slug can only resolve inside its parent learning path.
• Eliminating dark-mode flash on load: injected a lightweight pre-paint script in the document head before stylesheets render.
• Keeping code blocks educational: wrapped rendered Markdown <pre> blocks in Vanilla JS headers with detected language badges and clipboard fallbacks.

RESULT
Delivered a fast, SEO-ready monolith verified by hundreds of automated Pest feature tests covering authorization boundaries, upload security, public visibility, and production configuration.
TEXT,
                ],
            ],
            [
                'category_slug' => 'web-applications',
                'technology_slugs' => ['php', 'laravel', 'mysql', 'bootstrap', 'midtrans', 'docker', 'nginx', 'linux', 'git', 'railway'],
                'attributes' => [
                    'title' => 'IDonation — Midtrans Snap Donation Platform',
                    'slug' => 'idonation-midtrans',
                    'short_description' => 'Laravel 13 donation platform with Midtrans Snap checkout, SHA-512 verified webhooks, and a Dockerized Railway deployment built on nginx + PHP-FPM.',
                    'thumbnail' => '/images/projects/idonation-midtrans.svg',
                    'role' => 'Full-Stack Laravel Developer',
                    'status' => 'completed',
                    'repository_url' => 'https://github.com/randimulyana/idonation',
                    'live_url' => 'https://idonation-production.up.railway.app/',
                    'started_at' => '2026-11-24',
                    'completed_at' => '2026-12-14',
                    'featured' => true,
                    'published_at' => $baseDate->copy(),
                    'description' => <<<'TEXT'
PROJECT OVERVIEW
IDonation is a live donation platform built on Laravel 13 and Midtrans Snap. It started as an outdated Laravel 6 course project and was rebuilt into a tested, containerized application with a public demo running on Railway.

PROBLEM
The original prototype no longer ran cleanly on modern PHP: the legacy Veritrans SDK broke under PHP 8, donation amounts were accepted without server-side validation, and payment notifications were trusted without verifying their authenticity—making it possible to forge status changes or mismatch an amount against the wrong donation.

SOLUTION
Upgraded the application from Laravel 6 to Laravel 13 and PHP 8.3, replaced the abandoned SDK with midtrans/midtrans-php, and rebuilt the payment lifecycle around Snap tokens, unique ULID order IDs, and signed webhook notifications verified with SHA-512.

KEY FEATURES
• Server-validated donation form (name, email, category, amount) with Indonesian validation messages
• Midtrans Snap popup checkout with sandbox support and a "Bayar" action that refreshes expired tokens for pending donations
• Webhook endpoint that verifies signature_key and re-checks gross_amount before updating a donation status
• Explicit donation lifecycle: pending, success, failed, and expired, with a Bootstrap 5 paginated listing
• Multi-stage Docker image separating dependency builds from the nginx + PHP-FPM runtime
• Entrypoint that waits for MySQL, runs migrations, caches config/routes/views, then starts Supervisor
• Railway deployment with a managed MySQL service, /up healthcheck, and stderr logging

CHALLENGES & SOLUTIONS
• Crossed or duplicate payment notifications: generated unique DON-<ULID> order IDs, reused the same order ID when refreshing a pending token, and matched order_id plus amount on every webhook.
• Fragile container startup: replaced runtime Composer installs with a multi-stage build and an entrypoint that waits for the database, migrates, and warms production caches.
• Orphaned donations on gateway failure: persist the donation first, delete it when Snap token creation fails, and never call Midtrans from inside a database transaction.

RESULT
A publicly accessible demo running on Railway, covered by automated tests for form validation, Snap token creation, gateway failures, token refresh, webhook signatures, amount mismatches, and status transitions. The demo uses Midtrans sandbox mode, so visitors can walk through the full checkout flow without real charges.
TEXT,
                ],
            ],
            [
                'category_slug' => 'information-systems',
                'technology_slugs' => ['php', 'laravel', 'mysql', 'tailwind-css', 'alpine-js', 'javascript', 'vite', 'docker', 'nginx', 'linux', 'git', 'pest-php', 'railway'],
                'attributes' => [
                    'title' => 'HR App — Human Resource Management System',
                    'slug' => 'hr-app',
                    'short_description' => 'Laravel 11 HR management system with role-based dashboards, GPS-tagged attendance, leave workflows, tasks, and payroll—containerized with nginx + PHP-FPM and deployed on Railway.',
                    'thumbnail' => '/images/projects/hr-app.svg',
                    'role' => 'Full-Stack Laravel Developer',
                    'status' => 'completed',
                    'repository_url' => 'https://github.com/randimulyana/hr-app',
                    'live_url' => 'https://hr-app.up.railway.app',
                    'started_at' => '2026-12-02',
                    'completed_at' => '2026-12-16',
                    'featured' => true,
                    'published_at' => $baseDate->copy(),
                    'description' => <<<'TEXT'
PROJECT OVERVIEW
HR App is a human resource management platform built with Laravel 11, MySQL, Tailwind CSS, and Alpine.js. It gives HR a single workspace for employees, departments, roles, attendance, tasks, payroll, and leave requests, while every employee gets a self-service dashboard scoped to their own records.

PROBLEM
Small teams often track attendance in spreadsheets, leave requests over chat, and payroll in separate files. That makes it hard to enforce one attendance record per day, prevent overlapping leave, keep employee logins in sync with HR records, and trust monthly attendance recaps.

SOLUTION
Built a server-rendered Laravel monolith with six role types (HR, Manager, Developer, Salesperson, Finance, Operations). A session-backed employee context resolves the authenticated user's employee and role on every request; route middleware and policies guard HR-only resources while employees only see their own attendance, tasks, payroll slips, and leave requests.

KEY FEATURES
• Role-based dashboards with HR-wide statistics and employee self-service cards backed by six-month presence and payroll charts
• Attendance check-in/check-out with optional browser geolocation, a configurable late cutoff, late-minute calculation, and computed work duration
• HR attendance workspace with month/status filters, summary cards, per-employee monthly recap, CSV export, and one-click generation of missing absent records
• Leave request workflow with overlap validation; confirming a request generates weekday leave attendance rows, while rejecting it removes only the rows that request created
• Tasks and payroll modules where HR manages records and employees update their own task status or open their own salary slips
• Automatic login provisioning: creating an employee creates a linked user account, and later name or email edits keep both records in sync
• Multi-stage Docker image running nginx + PHP-FPM under Supervisor, with an entrypoint that waits for MySQL, migrates, seeds demo data once, and warms production caches

CHALLENGES & SOLUTIONS
• Keeping attendance and leave consistent: attendance is unique per employee per day, leave confirmation only fills weekdays, real check-ins are never overwritten, and manual HR edits detach generated leave rows.
• Balancing authorization with self-service: a single employee-context middleware hydrates the employee and role into the session, while policies enforce record ownership on the server instead of hiding buttons in Blade.
• Safe first boot on Railway: the production entrypoint waits for MySQL, runs migrations, seeds demo data only when the users table is empty, and caches config, routes, and views before starting Supervisor.

RESULT
A publicly accessible demo on Railway with seeded HR, manager, developer, salesperson, finance, and operations accounts, covered by Pest feature tests for authentication, attendance rules, profile updates, and resource authorization.
TEXT,
                ],
            ],
            [
                'category_slug' => 'information-systems',
                'technology_slugs' => ['php', 'laravel', 'mysql', 'tailwind-css', 'alpine-js', 'pest-php'],
                'attributes' => [
                    'title' => 'SIM-PKL — School Internship Management System',
                    'slug' => 'sim-pkl',
                    'short_description' => 'End-to-end vocational high school internship platform streamlining student placement, daily activity journals, mentor approvals, and final grading.',
                    'thumbnail' => '/images/projects/sim-pkl.svg',
                    'role' => 'Full-Stack Laravel Developer',
                    'status' => 'completed',
                    'repository_url' => 'https://github.com/randzdev/sim-pkl',
                    'live_url' => null,
                    'started_at' => '2026-05-01',
                    'completed_at' => '2026-08-20',
                    'featured' => true,
                    'published_at' => $baseDate->copy()->subDays(12),
                    'description' => <<<'TEXT'
PROJECT OVERVIEW
SIM-PKL (Sistem Informasi Manajemen Praktik Kerja Lapangan) digitizes vocational high school internship operations across administrators, supervising teachers, industry mentors, and participating students.

PROBLEM
Paper logbooks and scattered spreadsheet trackers made it difficult for teachers to verify student attendance on time, caused inconsistent scoring across partner companies, and forced administrators to manually compile end-of-term reports.

SOLUTION
Engineered a centralized Laravel web application with strict role-based dashboards. Students submit daily logs and attendance check-ins, industry mentors review and approve entries, supervising teachers monitor progress remotely, and administrators export consolidated assessment summaries.

KEY FEATURES
• Multi-role access control separating Admin, Supervising Teacher, Industry Mentor, and Student workflows
• Placement management matching students to partner companies with capacity and period validation
• Daily internship journal workflow with approval statuses, revision notes, and timestamped audit trails
• Structured competency evaluation rubrics combining school and industry mentor scores
• Automated summary tables and printable evaluation reports replacing manual spreadsheet aggregation

CHALLENGES & SOLUTIONS
• Complex multi-actor permissions: enforced resource-level Laravel Policies so mentors and teachers can only view and grade students assigned to their supervision cohort.
• Reporting query slowdowns: eliminated N+1 queries on student summary lists using eager loading, constrained subqueries, and composite indexes on placement and journal dates.

RESULT
Reduced manual administrative compilation hours, gave supervising teachers real-time visibility into student attendance, and standardized internship grading across partner industries.
TEXT,
                ],
            ],
            [
                'category_slug' => 'web-applications',
                'technology_slugs' => ['php', 'laravel', 'mysql', 'tailwind-css', 'javascript', 'vite'],
                'attributes' => [
                    'title' => 'UMKM Pro — Multi-Page Business & Catalog Platform',
                    'slug' => 'umkm-pro-web',
                    'short_description' => 'High-conversion multi-page web platform tailored for Indonesian SMEs with structured product catalogs, WhatsApp direct ordering, and local SEO.',
                    'thumbnail' => '/images/projects/umkm-pro-web.svg',
                    'role' => 'Lead Web Developer',
                    'status' => 'completed',
                    'repository_url' => 'https://github.com/randzdev/umkm-pro',
                    'live_url' => null,
                    'started_at' => '2026-07-05',
                    'completed_at' => '2026-09-02',
                    'featured' => true,
                    'published_at' => $baseDate->copy()->subDays(24),
                    'description' => <<<'TEXT'
PROJECT OVERVIEW
UMKM Pro is a reusable multi-page business web architecture built to help growing local businesses establish credible online storefronts without heavy e-commerce overhead.

PROBLEM
Many local businesses rely solely on social media feeds where product pricing, service tiers, and customer testimonials get buried—causing repetitive admin chats and lost inquiries from search visitors.

SOLUTION
Developed a responsive Blade + Tailwind CSS platform featuring structured service/product pages, category filtering, client testimonial blocks, and pre-filled WhatsApp order links that route qualified buyers straight to sales admins.

KEY FEATURES
• Dedicated Landing, About, Product Catalog, Gallery, and Contact/Location pages optimized for mobile visitors
• Dynamic product catalog with variant pricing, highlights, and instant search filtering
• Pre-formatted WhatsApp order CTA links carrying selected product names and quantities
• Lightweight admin panel enabling business owners to update prices, banners, and promos independently
• Clean semantic HTML, Open Graph tags, and compressed asset bundling via Vite

CHALLENGES & SOLUTIONS
• Slow mobile loading on image-heavy catalogs: enforced lazy image loading, strict upload size validation, and minimal client-side JavaScript.
• Repetitive order questions: embedded structured specification cards alongside one-tap WhatsApp inquiry templates.

RESULT
Provided small businesses with a fast, maintainable web presence that converts organic search and social clicks into structured customer inquiries.
TEXT,
                ],
            ],
            [
                'category_slug' => 'devops-git',
                'technology_slugs' => ['php', 'laravel', 'mysql', 'docker', 'linux', 'git'],
                'attributes' => [
                    'title' => 'OpsMonitor — Web Maintenance & Uptime Tracker',
                    'slug' => 'opsmonitor-maintenance',
                    'short_description' => 'Internal operations dashboard for tracking client website healthchecks, SSL certificate expiry dates, scheduled backups, and monthly maintenance logs.',
                    'thumbnail' => '/images/projects/opsmonitor.svg',
                    'role' => 'Backend & DevOps Engineer',
                    'status' => 'in_progress',
                    'repository_url' => 'https://github.com/randzdev/opsmonitor',
                    'live_url' => null,
                    'started_at' => '2026-10-15',
                    'completed_at' => null,
                    'featured' => false,
                    'published_at' => $baseDate->copy()->subDays(5),
                    'description' => <<<'TEXT'
PROJECT OVERVIEW
OpsMonitor centralizes ongoing post-launch website care for client deliverables—tracking HTTP availability, SSL validity, dependency security patches, and routine database backups in one place.

PROBLEM
After delivering client websites, tracking domain renewals, SSL certificates, and monthly backup verification across multiple servers quickly becomes error-prone when managed through ad-hoc reminders.

SOLUTION
Building a lightweight Laravel scheduled-task monitor that probes configured client /up endpoints, logs response latencies, tracks SSL expiration thresholds, and organizes monthly maintenance checklists.

KEY FEATURES
• Automated HTTP health probing with status history and latency tracking
• Domain and SSL certificate renewal countdown alerts before expiration windows
• Structured monthly maintenance checklist covering backups, package updates, and log reviews
• Containerized local environment using Docker and MySQL for predictable development

CHALLENGES & SOLUTIONS
• Preventing overlapping scheduled checks: designed queued probe jobs with per-site timeout bounds and clean failure recording.

RESULT
Currently in active development to standardize post-launch SLA reporting across all delivered client systems.
TEXT,
                ],
            ],
        ];

        foreach ($definitions as $entry) {
            $attributes = $entry['attributes'];
            $attributes['category_id'] = $categories[$entry['category_slug']]->id;

            $project = Project::updateOrCreate(
                ['slug' => $attributes['slug']],
                $attributes,
            );

            $technologyIds = collect($entry['technology_slugs'])
                ->map(fn (string $slug): int => $technologies[$slug]->id)
                ->all();

            $project->technologies()->sync($technologyIds);
        }
    }

    /**
     * Seed certifications and achievements from the configured credential list.
     */
    protected function seedCertificates(): void
    {
        $definitions = config('portfolio.certifications', []);
        $baseDate = Carbon::now();

        foreach ($definitions as $index => $definition) {
            $name = trim((string) ($definition['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $type = Str::lower((string) ($definition['type'] ?? 'certification'));

            if (! in_array($type, Certificate::TYPES, true)) {
                $type = 'certification';
            }

            $issuedAt = null;

            if (! empty($definition['issued_at'])) {
                try {
                    $issuedAt = Carbon::parse($definition['issued_at']);
                } catch (\Throwable) {
                    $issuedAt = null;
                }
            } elseif (! empty($definition['period'])) {
                try {
                    $issuedAt = Carbon::parse($definition['period']);
                } catch (\Throwable) {
                    $issuedAt = null;
                }
            }

            $expiredAt = null;

            if (! empty($definition['expired_at'])) {
                try {
                    $expiredAt = Carbon::parse($definition['expired_at']);
                } catch (\Throwable) {
                    $expiredAt = null;
                }
            } elseif (! empty($definition['detail']) && preg_match('/Valid until\s+(.+)/i', (string) $definition['detail'], $matches)) {
                try {
                    $expiredAt = Carbon::parse($matches[1]);
                } catch (\Throwable) {
                    $expiredAt = null;
                }
            }

            Certificate::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'title' => $name,
                    'type' => $type,
                    'issuer' => (string) ($definition['issuer'] ?? 'Independent'),
                    'issued_at' => $issuedAt?->toDateString(),
                    'expired_at' => $expiredAt?->toDateString(),
                    'credential_id' => $definition['credential_id'] ?? null,
                    'credential_url' => $definition['credential_url'] ?? null,
                    'image' => $definition['image'] ?? null,
                    'document_url' => $definition['document_url'] ?? null,
                    'description' => $definition['description'] ?? null,
                    'featured' => $definition['featured'] ?? true,
                    'sort_order' => $definition['sort_order'] ?? $index,
                    'published_at' => isset($definition['published_at'])
                        ? Carbon::parse($definition['published_at'])
                        : $baseDate->copy(),
                ],
            );
        }
    }

    /**
     * Seed technical blog posts, tutorials, guides, case studies, and notes.
     *
     * @param  array<string, Category>  $categories
     * @param  array<string, Tag>  $tags
     */
    protected function seedPosts(User $author, array $categories, array $tags): void
    {
        $baseDate = Carbon::now();

        $definitions = [
            [
                'category_slug' => 'laravel',
                'tag_slugs' => ['laravel', 'php', 'architecture', 'security'],
                'attributes' => [
                    'title' => 'Building Thin Controllers & Clean Authorization in Laravel 13',
                    'slug' => 'thin-controllers-clean-authorization-laravel-13',
                    'excerpt' => 'How to keep Laravel controllers focused on HTTP orchestration while delegating validation to Form Requests and access checks to Policies.',
                    'featured_image' => '/images/posts/thin-controllers-laravel.svg',
                    'type' => 'article',
                    'status' => 'published',
                    'reading_time' => 5,
                    'meta_title' => 'Thin Controllers & Clean Authorization in Laravel 13',
                    'meta_description' => 'Practical Laravel 13 patterns for thin controllers, Form Requests, Policies, and scoped route model binding.',
                    'published_at' => $baseDate->copy()->subDays(1),
                    'content' => <<<'MD'
When a Laravel application grows beyond a handful of endpoints, the quickest way to create maintenance pain is stuffing validation rules, permission checks, file uploads, and business side effects directly inside controller methods.

Keeping controllers **thin and predictable** makes every endpoint easy to read, test, and secure.

## The Responsibility of a Controller

A well-structured controller should do only four things:

1. Authorize the action (`Gate::authorize(...)` or Form Request `authorize()`)
2. Accept validated input from a dedicated `FormRequest`
3. Delegate state changes to models or focused helpers
4. Return a redirect, view, or JSON response

> Controllers are HTTP adapters—not the place for complex domain invariants.

## 1. Validate & Authorize Early with Form Requests

Moving validation into `StorePostRequest` or `UpdateProjectRequest` keeps controller actions concise and testable:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('posts.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'content' => ['required', 'string'],
        ];
    }
}
```

## 2. Enforce Ownership with Policies

Permissions alone tell you *what* a user can generally do (`posts.update`), while a Policy verifies *which specific record* they are allowed to mutate:

```php
public function update(User $user, Post $post): bool
{
    return $user->hasRole('admin')
        || ($user->can('posts.update') && $post->author_id === $user->id);
}
```

## 3. Prevent IDOR with Scoped Bindings

Whenever a resource is nested inside a parent—such as a lesson inside a learning path—always scope route bindings so mismatched IDs or slugs return `404` automatically:

```php
Route::resource('learning-paths.lessons', LessonController::class)
    ->scoped()
    ->except(['show']);
```

| Layer | Primary Job | Where It Lives |
|---|---|---|
| Form Request | Input validation & action gate | `app/Http/Requests/` |
| Policy | Record-level ownership & RBAC | `app/Policies/` |
| Controller | HTTP orchestration | `app/Http/Controllers/` |
| Model / Scope | Reusable query constraints | `app/Models/` |

Following this separation from day one keeps your monolith clean without introducing premature abstraction layers.
MD,
                ],
            ],
            [
                'category_slug' => 'frontend-ui',
                'tag_slugs' => ['tailwind-css', 'web-development', 'beginner'],
                'attributes' => [
                    'title' => 'Implementing Zero-Flicker Dark Mode with Tailwind CSS v4 & Vanilla JS',
                    'slug' => 'zero-flicker-dark-mode-tailwind-v4-vanilla-js',
                    'excerpt' => 'Learn how to wire Light, Dark, and System theme preferences in Blade using Tailwind v4 custom variants without flash-of-unthemed-content.',
                    'featured_image' => '/images/posts/tailwind-v4-dark-mode.svg',
                    'type' => 'tutorial',
                    'status' => 'published',
                    'reading_time' => 6,
                    'meta_title' => 'Zero-Flicker Dark Mode with Tailwind CSS v4 & Vanilla JS',
                    'meta_description' => 'Step-by-step guide to class-based dark mode in Tailwind CSS v4 with pre-paint initialization and OS listener support.',
                    'published_at' => $baseDate->copy()->subDays(4),
                    'content' => <<<'MD'
Dark mode feels broken the moment a user sees a bright white flash for 100 milliseconds before JavaScript finishes loading. Fortunately, fixing this in Tailwind CSS v4 and Laravel Blade takes less than 30 lines of code.

## 1. Configure Class-Based Dark Mode in Tailwind CSS v4

In Tailwind CSS v4, declare a custom `dark` variant in `resources/css/app.css` so dark classes respond to `.dark` on the `<html>` element instead of only `@media (prefers-color-scheme: dark)`:

```css
@import 'tailwindcss';

@custom-variant dark (&:where(.dark, .dark *));

:root {
    color-scheme: light;
}

:root.dark {
    color-scheme: dark;
}
```

Setting `color-scheme` ensures native browser scrollbars, date pickers, and form controls adapt automatically.

## 2. Run a Tiny Pre-Paint Script Inside `<head>`

Before `@vite` CSS/JS loads, execute an inline synchronous script inside `<head>` so `.dark` is applied *before* the browser paints the first frame:

```js
(function () {
    try {
        const theme = localStorage.getItem('theme') || 'system';
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isDark = theme === 'dark' || (theme === 'system' && prefersDark);

        document.documentElement.classList.toggle('dark', isDark);
    } catch (_) {}
})();
```

## 3. Sync System Theme Changes Live

Once your main `app.js` bundle initializes, listen to `matchMedia('(prefers-color-scheme: dark)')` so users on `System` mode see updates immediately when their OS switches themes:

```js
const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

mediaQuery.addEventListener('change', () => {
    if ((localStorage.getItem('theme') || 'system') === 'system') {
        document.documentElement.classList.toggle('dark', mediaQuery.matches);
    }
});
```

With pre-paint initialization plus an accessible dropdown (`Light`, `Dark`, `System`), your server-rendered Blade app delivers an instant, flicker-free theme experience.
MD,
                ],
            ],
            [
                'category_slug' => 'database-sql',
                'tag_slugs' => ['mysql', 'eloquent', 'laravel', 'web-development'],
                'attributes' => [
                    'title' => 'Fixing N+1 Queries & Optimizing MySQL Indexes in Eloquent',
                    'slug' => 'fixing-n-plus-one-queries-mysql-indexes-eloquent',
                    'excerpt' => 'Practical techniques for spotting hidden N+1 queries, using eager loading with constraints, and adding targeted MySQL indexes.',
                    'featured_image' => '/images/posts/eloquent-n-plus-one.svg',
                    'type' => 'guide',
                    'status' => 'published',
                    'reading_time' => 6,
                    'meta_title' => 'Fixing N+1 Queries & Optimizing MySQL Indexes in Eloquent',
                    'meta_description' => 'Eliminate N+1 database queries in Laravel Eloquent and design effective MySQL indexes for public listing pages.',
                    'published_at' => $baseDate->copy()->subDays(8),
                    'content' => <<<'MD'
Slow Laravel pages rarely stem from PHP execution speed—almost every production bottleneck starts with unnecessary SQL round-trips or unindexed `WHERE` and `ORDER BY` clauses.

## Spotting the Classic N+1 Problem

Consider a homepage displaying 10 published articles alongside each author's name and category:

```php
// Bad: triggers 1 query for posts + 10 queries for category + 10 for author
$posts = Post::published()->latest('published_at')->limit(10)->get();
```

When Blade accesses `$post->category->name` and `$post->author->name` inside a `@foreach`, Eloquent lazy-loads each relation one query at a time.

## Eager Loading & Constrained Counts

Load relationships upfront using `with()` and count child records cleanly with `withCount()`:

```php
$posts = Post::query()
    ->published()
    ->with(['author', 'category', 'tags'])
    ->orderByDesc('published_at')
    ->paginate(9);

$learningPaths = LearningPath::query()
    ->published()
    ->withCount([
        'lessons' => fn ($query) => $query->published(),
    ])
    ->get();
```

## Index Columns That Filter and Sort

Every public scope in a CMS filters on `status` and `published_at`, or sorts lessons by `order`. Without indexes, MySQL falls back to scanning rows as tables grow.

```php
Schema::table('posts', function (Blueprint $table) {
    $table->index('status');
    $table->index('published_at');
});
```

You can verify how MySQL executes a query directly using `EXPLAIN`:

```sql
EXPLAIN SELECT id, title, slug, published_at
FROM posts
WHERE status = 'published'
  AND published_at <= NOW()
  AND deleted_at IS NULL
ORDER BY published_at DESC
LIMIT 9;
```

### Quick Checklist Before Shipping

- Always paginate list endpoints (`paginate()` instead of `get()`).
- Use `with()` whenever cards render belongsTo or belongsToMany tags.
- Index `slug`, `status`, `published_at`, and ordering columns in migrations.
MD,
                ],
            ],
            [
                'category_slug' => 'laravel',
                'tag_slugs' => ['laravel', 'security', 'php', 'web-development'],
                'attributes' => [
                    'title' => 'Designing Role-Based Access Control (RBAC) with Spatie Laravel Permission',
                    'slug' => 'designing-rbac-spatie-laravel-permission',
                    'excerpt' => 'Structuring predictable resource.action permissions, idempotent seeders, and server-side policy guards for multi-role Laravel apps.',
                    'featured_image' => '/images/posts/spatie-rbac.svg',
                    'type' => 'tutorial',
                    'status' => 'published',
                    'reading_time' => 5,
                    'meta_title' => 'Designing RBAC with Spatie Laravel Permission',
                    'meta_description' => 'How to structure resource.action permissions, idempotent role seeders, and Laravel Policies safely.',
                    'published_at' => $baseDate->copy()->subDays(14),
                    'content' => <<<'MD'
Checking `if ($user->role === 'admin')` in views and controllers works for two days—until you add an `author` role or need granular permissions for editing posts without granting access to user management.

## 1. Use a Consistent `resource.action` Naming Convention

Define explicit permission names grouped by domain resource:

- `posts.view`, `posts.create`, `posts.update`, `posts.delete`
- `projects.view`, `projects.create`, `projects.update`, `projects.delete`
- `learning_paths.view`, `learning_paths.create`, `learning_paths.update`, `learning_paths.delete`
- `users.view`, `users.create`, `users.update`, `users.delete`

## 2. Write an Idempotent Role & Permission Seeder

Production deployments often re-run seeders. Always clear Spatie's permission cache and use `findOrCreate`:

```php
app(PermissionRegistrar::class)->forgetCachedPermissions();

foreach (self::PERMISSIONS as $permission) {
    Permission::findOrCreate($permission);
}

Role::findOrCreate('admin')->syncPermissions(Permission::all());
Role::findOrCreate('author')->syncPermissions(self::AUTHOR_PERMISSIONS);
Role::findOrCreate('user')->syncPermissions(self::USER_PERMISSIONS);
```

## 3. Combine Permissions with Self-Protection Guards

In admin user management, permissions alone are not enough. Always guard against an administrator accidentally deleting or demoting their own account:

```php
if ($request->user()?->id === $user->id && $validated['role'] !== 'admin') {
    return back()->withErrors([
        'role' => 'You cannot change your own role away from admin.',
    ]);
}
```

Authorization should **never** rely purely on hiding buttons in Blade. Every controller write route must enforce `Gate::authorize()` or a `FormRequest::authorize()` check on the server.
MD,
                ],
            ],
            [
                'category_slug' => 'devops-git',
                'tag_slugs' => ['laravel', 'deployment', 'docker', 'mysql'],
                'attributes' => [
                    'title' => 'Deploying Laravel 13 to Production with FrankenPHP & MySQL',
                    'slug' => 'deploying-laravel-13-production-frankenphp-mysql',
                    'excerpt' => 'Key production lessons covering reverse proxy trust, /up healthchecks, cache warmups, and ephemeral container storage considerations.',
                    'featured_image' => '/images/posts/frankenphp-deployment.svg',
                    'type' => 'case_study',
                    'status' => 'published',
                    'reading_time' => 5,
                    'meta_title' => 'Deploying Laravel 13 with FrankenPHP & MySQL',
                    'meta_description' => 'Production deployment checklist for Laravel 13 behind HTTPS edge proxies with FrankenPHP and MySQL.',
                    'published_at' => $baseDate->copy()->subDays(20),
                    'content' => <<<'MD'
Moving a Laravel monolith from `localhost` to production introduces real-world edge cases that never show up in local development—especially around TLS termination, ephemeral container filesystems, and seeder safety.

## 1. Trust Reverse Proxy Headers for HTTPS URLs

Cloud platforms terminate SSL at the edge and forward plain HTTP traffic to your application container alongside `X-Forwarded-Proto: https`. Without trusting proxy headers in `bootstrap/app.php`, `route()`, asset links, and `sitemap.xml` may generate `http://` URLs:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->trustProxies(at: '*');
})
```

## 2. Configure `/up` Healthchecks & Startup Optimization

Laravel ships with a dedicated `/up` healthcheck route. Pointing your platform health probe to `/up` avoids hitting database-heavy pages during rolling restarts.

```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm ci --ignore-scripts && npm run build
php artisan migrate --force
php artisan db:seed --class=RolePermissionSeeder --force
php artisan storage:link
php artisan optimize
```

## 3. Guard Development Seeders Against Production

Never ship hardcoded admin passwords inside repository seeders. Guard `AdminUserSeeder` explicitly:

```php
if (App::isProduction()) {
    $this->command?->warn('AdminUserSeeder skipped: not allowed in production.');

    return;
}
```

## 4. Plan Persistent Storage Early

Container filesystems reset on every redeploy. Keep static brand assets in `public/images/`, and mount a persistent volume or switch `FILESYSTEM_DISK=s3` (Cloudflare R2 / AWS S3) for dynamic CMS uploads.
MD,
                ],
            ],
            [
                'category_slug' => 'php',
                'tag_slugs' => ['testing', 'php', 'laravel', 'architecture'],
                'attributes' => [
                    'title' => 'Practical Pest PHP Testing Strategies for Solo Developers',
                    'slug' => 'practical-pest-php-testing-strategies-solo-developers',
                    'excerpt' => 'How to build fast, high-signal Pest feature tests covering auth boundaries, IDOR protection, and upload security without slowing down shipping.',
                    'featured_image' => '/images/posts/pest-testing-strategy.svg',
                    'type' => 'note',
                    'status' => 'published',
                    'reading_time' => 4,
                    'meta_title' => 'Practical Pest PHP Testing Strategies',
                    'meta_description' => 'High-leverage Pest feature testing tips for solo Laravel developers covering RBAC, IDOR, and uploads.',
                    'published_at' => $baseDate->copy()->subDays(28),
                    'content' => <<<'MD'
When building solo, manual clicking in the browser feels faster right up until a subtle refactor quietly exposes draft posts or breaks role permissions.

High-signal **Feature tests** give you permanent confidence in seconds.

## Test Behavior & Failure Modes First

Instead of asserting trivial implementation details, prioritize tests that protect user-facing contracts and security boundaries:

- **Public visibility:** ensure drafts, future-scheduled posts, and soft-deleted records return `404`.
- **RBAC boundaries:** verify guests redirect to `/login`, regular users receive `403`, and authors cannot mutate another author's content.
- **Upload validation & path traversal:** confirm non-image MIME types fail validation and local cleanup ignores `../` paths.

```php
test('guests cannot view draft posts on public route', function () {
    $draftPost = Post::factory()->draft()->create();

    $this->get(route('blog.show', $draftPost->slug))
        ->assertNotFound();
});
```

## Keep the Suite Fast

Using SQLite `:memory:` in `phpunit.xml` alongside `BCRYPT_ROUNDS=4` lets hundreds of feature tests complete in seconds.

```bash
php artisan test --compact
php artisan test --filter=SecurityHardeningTest
```

Write tests right alongside each feature slice—it turns every refactor into a safe, calm step forward.
MD,
                ],
            ],
        ];

        foreach ($definitions as $entry) {
            $attributes = $entry['attributes'];
            $attributes['author_id'] = $author->id;
            $attributes['category_id'] = $categories[$entry['category_slug']]->id;

            $post = Post::updateOrCreate(
                ['slug' => $attributes['slug']],
                $attributes,
            );

            $tagIds = collect($entry['tag_slugs'])
                ->map(fn (string $slug): int => $tags[$slug]->id)
                ->all();

            $post->tags()->sync($tagIds);
        }
    }

    /**
     * Seed structured learning paths and sequential lessons.
     */
    protected function seedLearningPaths(User $author, array $tags): void
    {
        $baseDate = Carbon::now();

        $tracks = [
            [
                'attributes' => [
                    'title' => 'Laravel Web Engineering Essentials',
                    'slug' => 'laravel-web-engineering-essentials',
                    'description' => 'Master modern Laravel MVC architecture from routing and Eloquent modeling to Form Request validation, Policies, and automated Pest testing.',
                    'thumbnail' => '/images/learn/laravel-engineering.svg',
                    'difficulty' => 'intermediate',
                    'estimated_duration' => '6 hours',
                    'status' => 'published',
                    'published_at' => $baseDate->copy()->subDays(3),
                ],
                'tags' => ['laravel', 'php', 'eloquent'],
                'modules' => [
                    [
                        'title' => 'Laravel Request Lifecycle',
                        'slug' => 'request-lifecycle',
                        'type' => 'tutorial_set',
                        'description' => 'Trace a request from routing to the response, then persist the data with Eloquent.',
                        'lesson_slugs' => [
                            'laravel-mvc-architecture',
                            'routing-and-controllers',
                            'migrations-and-eloquent',
                        ],
                    ],
                    [
                        'title' => 'Validation, Policies & Pest Tests',
                        'slug' => 'validation-policies-testing',
                        'type' => 'tutorial_set',
                        'description' => 'Guard write endpoints with Form Requests and Policies, then prove the rules with Pest.',
                        'lesson_slugs' => [
                            'form-requests-and-blade',
                            'policies-and-pest-testing',
                        ],
                    ],
                ],
                'lessons' => [
                    [
                        'title' => 'Laravel MVC Architecture & Request Lifecycle',
                        'slug' => 'laravel-mvc-architecture',
                        'excerpt' => 'Understand how an HTTP request flows through middleware, routes, controllers, models, and Blade views.',
                        'order' => 1,
                        'published_at' => $baseDate->copy()->subDays(3),
                        'content' => <<<'MD'
## Concept

Every request entering a Laravel application passes through a predictable pipeline before returning a response. Understanding this flow removes the guesswork when debugging routes, middleware, or views.

```text
Browser Request
   ↓
public/index.php
   ↓
Middleware Stack (Session, CSRF, TrustProxies)
   ↓
Router → Controller → Model / DB
   ↓
Blade View → HTTP Response
```

## Why It Matters

When you know where each responsibility belongs, you avoid putting database queries inside Blade templates or HTTP logic inside Eloquent models.

## Example

```php
Route::get('/projects', [PublicProjectController::class, 'index'])
    ->name('projects.index');
```

## Practice

Inspect `routes/web.php` and trace how `/blog/{post}` resolves a `Post` by its `slug` column instead of numeric `id`.
MD,
                    ],
                    [
                        'title' => 'Routing, Controllers & Scoped Route Binding',
                        'slug' => 'routing-and-controllers',
                        'excerpt' => 'Design clean RESTful routes, named URL generation, and secure parent-child scoped bindings.',
                        'order' => 2,
                        'published_at' => $baseDate->copy()->subDays(3),
                        'content' => <<<'MD'
## Concept

Route model binding automatically injects Eloquent models into controller methods—saving boilerplate `findOrFail()` queries while keeping URLs clean with slugs.

## Why Scoped Binding Matters

When nesting resources like `/learn/{learningPath}/{lesson}`, unscoped bindings could allow a lesson from Path A to be accessed under Path B.

```php
Route::resource('learning-paths.lessons', LessonController::class)
    ->scoped()
    ->except(['show']);
```

## Implementation

Override `getRouteKeyName()` on your Eloquent model to bind cleanly by `slug`:

```php
public function getRouteKeyName(): string
{
    return 'slug';
}
```

## Common Mistake

Forgetting to generate links with `route('projects.show', $project)` and hardcoding `/projects/...` strings inside Blade views.

## Practice

Create a named route and render its URL in Blade using `route()` with model parameters.
MD,
                    ],
                    [
                        'title' => 'Database Migrations & Eloquent Relationships',
                        'slug' => 'migrations-and-eloquent',
                        'excerpt' => 'Model relational schemas cleanly with foreign keys, indexes, SoftDeletes, and eager-loaded Eloquent relations.',
                        'order' => 3,
                        'published_at' => $baseDate->copy()->subDays(3),
                        'content' => <<<'MD'
## Concept

Migrations act as version control for your database schema, while Eloquent relationships (`BelongsTo`, `HasMany`, `BelongsToMany`) express how tables connect in plain PHP.

## Implementation

```php
Schema::create('lessons', function (Blueprint $table) {
    $table->id();
    $table->foreignId('learning_path_id')
        ->constrained('learning_paths')
        ->cascadeOnDelete();
    $table->string('title');
    $table->string('slug');
    $table->unsignedInteger('order')->default(1);
    $table->timestamps();

    $table->unique(['learning_path_id', 'slug']);
});
```

## Eager Loading to Prevent N+1

```php
$paths = LearningPath::query()
    ->published()
    ->withCount(['lessons' => fn ($q) => $q->published()])
    ->get();
```

## Common Mistake

Missing database indexes on columns frequently used in `WHERE` or `ORDER BY` clauses like `status`, `published_at`, and `order`.

## Practice

Write a migration with a foreign key constraint and verify its inverse `down()` method rolls back cleanly.
MD,
                    ],
                    [
                        'title' => 'Validation with Form Requests & Safe Blade Views',
                        'slug' => 'form-requests-and-blade',
                        'excerpt' => 'Isolate input validation rules inside Form Request classes and render user content safely in Blade.',
                        'order' => 4,
                        'published_at' => $baseDate->copy()->subDays(3),
                        'content' => <<<'MD'
## Concept

Never trust raw user input. Form Requests validate and authorize payloads before your controller action executes, while Blade auto-escapes `{{ $value }}` output against XSS.

## Example

```php
public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'subject' => ['required', 'string', 'max:255'],
        'message' => ['required', 'string', 'max:5000'],
    ];
}
```

## Handling Markdown Safely

When rendering Markdown articles, explicitly strip raw HTML and disallow unsafe links:

```php
Str::markdown($markdown, [
    'html_input' => 'strip',
    'allow_unsafe_links' => false,
]);
```

## Common Mistake

Using `{!! $rawUserInput !!}` directly in Blade without sanitization.

## Practice

Extract inline `$request->validate()` calls into a dedicated Form Request class.
MD,
                    ],
                    [
                        'title' => 'Authorization with Policies & Feature Testing in Pest',
                        'slug' => 'policies-and-pest-testing',
                        'excerpt' => 'Protect write endpoints with Laravel Policies and prove authorization rules with concise Pest feature tests.',
                        'order' => 5,
                        'published_at' => $baseDate->copy()->subDays(3),
                        'content' => <<<'MD'
## Concept

Authentication confirms *who* a user is; Authorization decides *what* they are allowed to access or modify.

## Implementation

```php
public function update(User $user, LearningPath $learningPath): bool
{
    return $user->hasRole('admin')
        || ($user->can('learning_paths.update') && $learningPath->created_by === $user->id);
}
```

## Verifying with Pest

```php
test('regular user receives 403 on admin dashboard', function () {
    $user = User::factory()->create()->assignRole('user');

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});
```

## Practice

Write one happy-path test and one `403 Forbidden` test for every controller endpoint you ship.
MD,
                    ],
                ],
            ],
            [
                'attributes' => [
                    'title' => 'Modern PHP Foundations',
                    'slug' => 'modern-php-foundations',
                    'description' => 'A structured beginner roadmap covering PHP 8.3 fundamentals, strict types, control flow, reusable functions, and object-oriented programming.',
                    'thumbnail' => '/images/learn/modern-php.svg',
                    'difficulty' => 'beginner',
                    'estimated_duration' => '4 hours',
                    'status' => 'published',
                    'published_at' => $baseDate->copy()->subDays(10),
                ],
                'tags' => ['php', 'beginner'],
                'modules' => [
                    [
                        'title' => 'PHP Syntax & Types',
                        'slug' => 'php-syntax-and-types',
                        'type' => 'tutorial_set',
                        'description' => 'Start from the request cycle, then practice strict typing and null safety.',
                        'lesson_slugs' => [
                            'what-is-php',
                            'variables-and-data-types',
                        ],
                    ],
                    [
                        'title' => 'Control Flow & Reusable Functions',
                        'slug' => 'control-flow-and-functions',
                        'type' => 'tutorial_set',
                        'description' => 'Make decisions, loop through collections, and extract typed functions.',
                        'lesson_slugs' => [
                            'control-flow-conditionals-and-loops',
                            'functions-and-reusable-code',
                        ],
                    ],
                    [
                        'title' => 'Object-Oriented PHP',
                        'slug' => 'object-oriented-php',
                        'type' => 'ebook',
                        'description' => 'Model real concepts with classes, promoted constructors, and visibility modifiers.',
                        'lesson_slugs' => [
                            'object-oriented-php-basics',
                        ],
                    ],
                ],
                'lessons' => [
                    [
                        'title' => 'What is PHP & How Web Requests Work',
                        'slug' => 'what-is-php',
                        'excerpt' => 'Learn how PHP runs on the server to generate dynamic HTML responses and interact with databases.',
                        'order' => 1,
                        'published_at' => $baseDate->copy()->subDays(10),
                        'content' => <<<'MD'
## Concept

PHP is a server-side programming language designed specifically for web engineering. Unlike JavaScript running inside the visitor's browser, PHP executes on your server, fetches data securely, and returns rendered HTML or JSON.

## Why Learn PHP Today

Modern PHP 8.3 powers fast, strongly typed web systems—especially through frameworks like Laravel—with built-in package management via Composer.

## Your First PHP Script

```php
<?php

$developer = 'Randi';
echo "Welcome to Randz.dev, {$developer}!";
```

## Practice

Run `php -v` in your terminal and execute a small script using `php hello.php`.
MD,
                    ],
                    [
                        'title' => 'Variables, Strict Types & Data Types',
                        'slug' => 'variables-and-data-types',
                        'excerpt' => 'Work confidently with strings, integers, floats, booleans, arrays, null safety, and PHP 8 type declarations.',
                        'order' => 2,
                        'published_at' => $baseDate->copy()->subDays(10),
                        'content' => <<<'MD'
## Concept

Every piece of information in PHP carries a type: `string`, `int`, `float`, `bool`, `array`, `object`, or `null`.

```php
<?php

declare(strict_types=1);

$title = 'Modern PHP Foundations';
$lessonCount = 5;
$isPublished = true;
$tags = ['php', 'beginner', 'backend'];
```

## Why Types Matter

Explicit types catch bugs early before invalid values reach your database or UI.

## Common Mistake

Confusing `==` (loose comparison that coerces types) with `===` (strict equality checking both value and type). Always prefer `===`.

## Practice

Create an associative array representing a blog post with keys `title`, `reading_time`, and `published`.
MD,
                    ],
                    [
                        'title' => 'Control Flow: Conditionals & Loops',
                        'slug' => 'control-flow-conditionals-and-loops',
                        'excerpt' => 'Control program decisions using if/else, match expressions, foreach loops, and early returns.',
                        'order' => 3,
                        'published_at' => $baseDate->copy()->subDays(10),
                        'content' => <<<'MD'
## Concept

Conditionals let your program make decisions, while loops process collections of items cleanly.

## Modern `match` Expression

```php
<?php

$status = 'published';

$badgeColor = match ($status) {
    'published' => 'emerald',
    'draft' => 'amber',
    'archived' => 'gray',
    default => 'blue',
};
```

## Iterating with `foreach`

```php
$skills = ['PHP', 'Laravel', 'MySQL', 'Docker'];

foreach ($skills as $index => $skill) {
    echo ($index + 1) . ". {$skill}\n";
}
```

## Practice

Rewrite a nested `if/else` chain into a clean `match` expression or early return.
MD,
                    ],
                    [
                        'title' => 'Functions, Scope & Reusable Code',
                        'slug' => 'functions-and-reusable-code',
                        'excerpt' => 'Encapsulate logic in typed functions with clear parameters, return types, and zero side-effect surprises.',
                        'order' => 4,
                        'published_at' => $baseDate->copy()->subDays(10),
                        'content' => <<<'MD'
## Concept

Functions allow you to name a block of logic, accept typed inputs, and return a predictable result.

## Example

```php
<?php

function estimateReadingMinutes(string $content, int $wordsPerMinute = 200): int
{
    $wordCount = str_word_count(strip_tags($content));

    return max(1, (int) ceil($wordCount / $wordsPerMinute));
}
```

## Why It Matters

Small, single-purpose functions eliminate duplicated logic and are trivial to unit test.

## Practice

Write a function `formatSlug(string $title): string` that lowercases text and replaces spaces with hyphens.
MD,
                    ],
                    [
                        'title' => 'Object-Oriented PHP: Classes, Properties & Methods',
                        'slug' => 'object-oriented-php-basics',
                        'excerpt' => 'Model real concepts using classes, PHP 8 constructor property promotion, visibility modifiers, and methods.',
                        'order' => 5,
                        'published_at' => $baseDate->copy()->subDays(10),
                        'content' => <<<'MD'
## Concept

Object-Oriented Programming (OOP) groups related data and behavior into cohesive classes.

## Constructor Property Promotion

PHP 8 lets you declare and assign class properties directly in the constructor:

```php
<?php

class ProjectSummary
{
    public function __construct(
        public readonly string $title,
        public readonly string $status,
        public readonly bool $featured = false,
    ) {}

    public function label(): string
    {
        return $this->featured ? "[Featured] {$this->title}" : $this->title;
    }
}

$project = new ProjectSummary('SIM-PKL', 'completed', true);
echo $project->label();
```

## Practice

Build a `LessonItem` class with `title`, `order`, and `isPublished()` method, then test creating multiple instances.
MD,
                    ],
                ],
            ],
            [
                'attributes' => [
                    'title' => 'Git, GitHub & Developer Workflow',
                    'slug' => 'git-github-developer-workflow',
                    'description' => 'Learn practical version control from repository initialization and clean commits to branching, pull requests, and production .env safety.',
                    'thumbnail' => '/images/learn/git-workflow.svg',
                    'difficulty' => 'beginner',
                    'estimated_duration' => '2.5 hours',
                    'status' => 'published',
                    'published_at' => $baseDate->copy()->subDays(18),
                ],
                'tags' => ['git', 'deployment'],
                'modules' => [
                    [
                        'title' => 'Version Control Foundations',
                        'slug' => 'version-control-foundations',
                        'type' => 'tutorial_set',
                        'description' => 'Initialize repositories safely and commit with intent.',
                        'lesson_slugs' => [
                            'version-control-fundamentals',
                            'daily-commit-workflow',
                        ],
                    ],
                    [
                        'title' => 'Branching & Collaboration',
                        'slug' => 'branching-and-collaboration',
                        'type' => 'tutorial_set',
                        'description' => 'Isolate work on branches and review changes through pull requests.',
                        'lesson_slugs' => [
                            'branching-and-merging',
                            'github-and-pull-requests',
                        ],
                    ],
                    [
                        'title' => 'Production Git Hygiene',
                        'slug' => 'production-git-hygiene',
                        'type' => 'workshop',
                        'description' => 'Keep secrets out of history and inject production configuration safely.',
                        'lesson_slugs' => [
                            'environment-and-git-hygiene',
                        ],
                    ],
                ],
                'lessons' => [
                    [
                        'title' => 'Version Control Fundamentals & Repository Setup',
                        'slug' => 'version-control-fundamentals',
                        'excerpt' => 'Initialize Git safely, configure your identity, and keep generated files out of commit history with .gitignore.',
                        'order' => 1,
                        'published_at' => $baseDate->copy()->subDays(18),
                        'content' => <<<'MD'
## Concept

Git records snapshots of your codebase over time so you can experiment freely, collaborate cleanly, and roll back mistakes without losing work.

## Initial Setup

```bash
git init
git config user.name "Randi"
git config user.email "randi@randz.dev"
git status -sb
```

## Why `.gitignore` Comes First

Always ignore dependencies, build outputs, and environment secrets (`/vendor`, `/node_modules`, `.env`) before your very first commit.

## Practice

Check your current `.gitignore` and run `git status` to ensure no credential files are tracked.
MD,
                    ],
                    [
                        'title' => 'The Daily Loop: Stage, Commit & Meaningful Messages',
                        'slug' => 'daily-commit-workflow',
                        'excerpt' => 'Master git add, diff review, and conventional commit messages that read like an engineering log.',
                        'order' => 2,
                        'published_at' => $baseDate->copy()->subDays(18),
                        'content' => <<<'MD'
## Concept

Small, focused commits make debugging and code review dramatically easier than giant "update everything" commits.

## Daily Workflow

```bash
git status
git diff
git add app/Http/Controllers/PostController.php
git commit -m "feat: add post publish and unpublish actions"
```

## Conventional Prefixes

| Prefix | Meaning |
|---|---|
| `feat:` | New user-facing feature |
| `fix:` | Bug fix |
| `refactor:` | Code improvement without behavior change |
| `docs:` | Documentation updates |

## Practice

Inspect your last 10 commits with `git log -n 10 --oneline`.
MD,
                    ],
                    [
                        'title' => 'Branching & Merging Without Fear',
                        'slug' => 'branching-and-merging',
                        'excerpt' => 'Isolate new features on dedicated branches and merge cleanly back to main.',
                        'order' => 3,
                        'published_at' => $baseDate->copy()->subDays(18),
                        'content' => <<<'MD'
## Concept

Branches let you build new features or fix bugs in isolation while keeping `main` deployable at all times.

```bash
git checkout -b feature/dark-mode
# make commits...
git checkout main
git merge --no-ff feature/dark-mode
```

## Common Mistake

Working on three unrelated tasks directly on `main` at the same time—making it impossible to deploy one fix without releasing half-finished work.

## Practice

Create a temporary feature branch, commit one small change, and inspect `git log --graph --oneline`.
MD,
                    ],
                    [
                        'title' => 'Collaborating with GitHub & Pull Requests',
                        'slug' => 'github-and-pull-requests',
                        'excerpt' => 'Push feature branches cleanly, write clear PR summaries, and keep local branches synced with origin.',
                        'order' => 4,
                        'published_at' => $baseDate->copy()->subDays(18),
                        'content' => <<<'MD'
## Concept

Pull Requests turn code changes into reviewable conversations—even for solo developers verifying their own diff before production deploy.

```bash
git push -u origin feature/dark-mode
```

## What Every Good PR Includes

1. Clear summary of *why* the change is needed
2. List of modified routes, migrations, or dependencies
3. Test results confirming the suite passes

## Practice

Review your own diff with `git diff main...HEAD` before pushing a feature branch.
MD,
                    ],
                    [
                        'title' => 'Safe Environment Config & Production Git Hygiene',
                        'slug' => 'environment-and-git-hygiene',
                        'excerpt' => 'Protect API keys, APP_KEY, and database credentials by separating .env from .env.example.',
                        'order' => 5,
                        'published_at' => $baseDate->copy()->subDays(18),
                        'content' => <<<'MD'
## Concept

Once a secret is pushed to Git history, removing it in a later commit does **not** erase it from past snapshots. Prevention is mandatory.

## Golden Rule

- Commit `.env.example` with empty secret placeholders.
- Keep `.env` strictly local and listed inside `.gitignore`.
- Inject production secrets via platform environment variables (such as Railway or server `.env`).

```bash
git ls-files .env
# Should return empty output!
```

## Practice

Run `git ls-files .env` in your repository root and verify `.env` is untracked.
MD,
                    ],
                ],
            ],
        ];

        foreach ($tracks as $track) {
            $pathAttributes = $track['attributes'];
            $pathAttributes['created_by'] = $author->id;
            $pathAttributes['updated_by'] = $author->id;

            $learningPath = LearningPath::updateOrCreate(
                ['slug' => $pathAttributes['slug']],
                $pathAttributes,
            );

            $lessonModuleMap = [];

            foreach ($track['modules'] ?? [] as $index => $moduleItem) {
                $module = Module::updateOrCreate(
                    [
                        'learning_path_id' => $learningPath->id,
                        'slug' => $moduleItem['slug'],
                    ],
                    [
                        'learning_path_id' => $learningPath->id,
                        'created_by' => $author->id,
                        'updated_by' => $author->id,
                        'title' => $moduleItem['title'],
                        'slug' => $moduleItem['slug'],
                        'description' => $moduleItem['description'],
                        'type' => $moduleItem['type'],
                        'order' => $index + 1,
                        'status' => 'published',
                        'published_at' => $pathAttributes['published_at'],
                    ],
                );

                foreach ($moduleItem['lesson_slugs'] as $lessonSlug) {
                    $lessonModuleMap[$lessonSlug] = $module->id;
                }
            }

            $lessonTags = collect($track['tags'] ?? [])
                ->map(fn (string $slug): ?int => $tags[$slug]->id ?? null)
                ->filter()
                ->values()
                ->all();

            foreach ($track['lessons'] as $lessonItem) {
                $lesson = Lesson::updateOrCreate(
                    [
                        'learning_path_id' => $learningPath->id,
                        'slug' => $lessonItem['slug'],
                    ],
                    [
                        'learning_path_id' => $learningPath->id,
                        'module_id' => $lessonModuleMap[$lessonItem['slug']] ?? null,
                        'created_by' => $author->id,
                        'updated_by' => $author->id,
                        'title' => $lessonItem['title'],
                        'slug' => $lessonItem['slug'],
                        'excerpt' => $lessonItem['excerpt'],
                        'content' => $lessonItem['content'],
                        'order' => $lessonItem['order'],
                        'status' => 'published',
                        'published_at' => $lessonItem['published_at'],
                    ],
                );

                $lesson->tags()->sync($lessonTags);
            }
        }
    }
}
