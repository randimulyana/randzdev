<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Developer Profile Information
    |--------------------------------------------------------------------------
    |
    | Core personal brand details for the single-author portfolio.
    |
    */
    'profile' => [
        'name' => 'Randi Mulyana',
        'role' => 'Web Developer — Laravel & Tailwind',
        'open_to_work' => filter_var(env('PORTFOLIO_OPEN_TO_WORK', true), FILTER_VALIDATE_BOOLEAN),
        'cv_url' => env('PORTFOLIO_CV_URL'),
        'avatar' => null,
        'location' => 'Pasaman, West Sumatra, Indonesia',
        'education' => 'Bachelor of Informatics Education — Universitas PGRI Sumatera Barat',
        'current_focus' => 'Building reliable Laravel and Node.js applications, designing clean database structures, and shipping work to production.',
        'headline' => 'I build web applications, information systems, and business websites with Laravel, Node.js, and MySQL — from requirement analysis to production deployment.',
        'tagline' => 'Building digital experiences through clean code, thoughtful architecture, and practical solutions.',
        'bio' => 'Informatics Education graduate with freelance web development experience since 2022. I have delivered web applications, information systems, and educational platforms for businesses and MSMEs, working across backend development, database design, and production deployment.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Job Search Positioning
    |--------------------------------------------------------------------------
    |
    | Roles and quick highlights shown on the About page for recruiters.
    |
    */
    'target_roles' => [
        'Laravel / Backend Developer',
        'Full-Stack Web Developer',
        'Web Developer',
    ],

    'highlights' => [
        ['label' => 'Applications delivered', 'value' => '7–10'],
        ['label' => 'Clients served', 'value' => '10+'],
        ['label' => 'Building since', 'value' => '2022'],
        ['label' => 'Bachelor GPA', 'value' => '3.56'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Social & Contact Links
    |--------------------------------------------------------------------------
    |
    | Public external links displayed on the homepage hero, about page, and footer.
    |
    */
    'social' => [
        'github' => 'https://github.com/randzdev',
        'linkedin' => 'https://linkedin.com/in/randimulyana',
        'email' => 'randimulyana1931@gmail.com',
        'website' => 'https://randzdev.my.id',
    ],

    /*
    |--------------------------------------------------------------------------
    | Work Experience
    |--------------------------------------------------------------------------
    |
    | Roles taken from the CV, ordered from most recent to oldest.
    |
    */
    'experience' => [
        [
            'role' => 'Freelance Fullstack / Web Developer',
            'company' => 'Online Platform',
            'location' => 'Padang, West Sumatra',
            'period' => 'Jul 2022 — Present',
            'icon' => 'briefcase',
            'highlights' => [
                'Delivered 7–10 web applications, information systems, and business websites based on client requirements.',
                'Served 10+ clients across digital solution projects, including more than 3 businesses and MSMEs.',
                'Designed and implemented backend features with Laravel and built application interfaces with modern frontend tooling.',
                'Designed database structures, managed data integration, and translated business processes into working systems.',
                'Handled testing, debugging, maintenance, and production deployment for 3–5 applications.',
                'Collaborated with clients to analyse requirements, define technical solutions, and keep delivery within project scope.',
            ],
        ],
        [
            'role' => 'Internship Participant',
            'company' => 'Dinas Pemuda dan Olahraga Provinsi Sumatera Barat',
            'location' => 'Padang, West Sumatra',
            'period' => 'Jun 2024 — Aug 2024',
            'icon' => 'users',
            'highlights' => [
                'Supported the production and delivery of MSME empowerment programmes.',
                'Handled data processing, design work, reporting, and field surveys.',
                'Developed an information website to support the office programmes and activities.',
            ],
        ],
        [
            'role' => 'Web Developer Intern',
            'company' => 'CV Mediatama Web',
            'location' => 'Padang, West Sumatra',
            'period' => 'Jul 2021 — Oct 2021',
            'icon' => 'code',
            'highlights' => [
                'Completed a six-month field work internship focused on website development.',
                'Built a company profile website with PHP under mentor guidance, through to deployment and hosting.',
                'Prepared and configured website hosting so the site could be accessed publicly.',
                'Learned PHP frameworks, including CodeIgniter and Laravel, under mentor supervision.',
                'Studied real-world web development workflows and applied technology in client projects.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Education History
    |--------------------------------------------------------------------------
    |
    | Formal education entries, most recent first.
    |
    */
    'education_history' => [
        [
            'degree' => 'Bachelor of Informatics Education (S1)',
            'school' => 'Universitas PGRI Sumatera Barat',
            'location' => 'Padang, West Sumatra',
            'period' => '2022 — 2026',
            'detail' => 'GPA 3.56',
        ],
        [
            'degree' => 'Software Engineering (Rekayasa Perangkat Lunak)',
            'school' => 'SMK Negeri 4 Payakumbuh',
            'location' => 'Lima Puluh Kota, West Sumatra',
            'period' => '2019 — 2022',
            'detail' => 'Final grade 84',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Certifications & Training
    |--------------------------------------------------------------------------
    |
    | Professional certifications and training programmes listed on the CV.
    |
    */
    'certifications' => [
        [
            'name' => 'Software Development',
            'issuer' => 'Certiport',
            'period' => 'Nov 2026',
            'detail' => 'Valid until Nov 2031',
            'type' => 'Certification',
        ],
        [
            'name' => 'MikroTik Certified Network Associate (MTCNA)',
            'issuer' => 'MikroTik',
            'period' => 'Oct 2026',
            'detail' => 'Valid until Oct 2029',
            'type' => 'Certification',
        ],
        [
            'name' => 'CEFR Language Assessment — English',
            'issuer' => 'Altissia',
            'period' => 'Sep 2026',
            'detail' => 'Valid until Sep 2029',
            'type' => 'Certification',
        ],
        [
            'name' => 'Computer Skills Training — Fundamental (Web Developer)',
            'issuer' => 'Universitas PGRI Sumatera Barat',
            'period' => 'Nov 2026',
            'detail' => null,
            'type' => 'Training',
        ],
        [
            'name' => 'Mengenal Pemrograman Komputer',
            'issuer' => 'CodePolitan',
            'period' => null,
            'detail' => null,
            'type' => 'Course',
            'issued_at' => null,
            'expired_at' => '2027-01-02',
            'credential_url' => 'https://www.codepolitan.com/c/KBTFBS0/',
            'document_url' => '/storage/certificates/documents/9j0fF136UIkfKlwDjN204M4PQAj06JMitToW4aQE.pdf',
            'description' => 'tes',
            'featured' => false,
            'sort_order' => 0,
            'published_at' => '2026-12-14 00:00:00',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Languages
    |--------------------------------------------------------------------------
    |
    | Spoken and written languages.
    |
    */
    'languages' => [
        'Bahasa Indonesia',
        'English',
    ],

    /*
    |--------------------------------------------------------------------------
    | Developer Journey Timeline
    |--------------------------------------------------------------------------
    |
    | Chronological milestones representing the developer journey, following
    | the exact progression defined in PRD Section 10.
    |
    */
    'journey' => [
        [
            'period' => '2019',
            'title' => 'Software Engineering Vocational School',
            'description' => 'Started at SMK Negeri 4 Payakumbuh, learning programming fundamentals, databases, and software development workflows.',
        ],
        [
            'period' => 'Jul 2021',
            'title' => 'First Professional Web Project',
            'description' => 'Completed a six-month internship at CV Mediatama Web, building a company profile website with PHP and taking it through hosting and deployment.',
        ],
        [
            'period' => 'Jul 2022',
            'title' => 'Freelance Web Developer',
            'description' => 'Began taking on client projects, delivering business websites and information systems with a focus on backend development.',
        ],
        [
            'period' => '2022',
            'title' => 'Informatics Education Degree',
            'description' => 'Studied Informatics Education at Universitas PGRI Sumatera Barat while continuing freelance development work.',
        ],
        [
            'period' => 'Jun 2024',
            'title' => 'Public Sector Internship',
            'description' => 'Joined Dinas Pemuda dan Olahraga Sumatera Barat, supporting MSME programmes and building an information website for office activities.',
        ],
        [
            'period' => '2026',
            'title' => 'Graduation & Certification',
            'description' => 'Graduated with a GPA of 3.56 and earned certifications in software development, networking (MTCNA), and English proficiency.',
        ],
        [
            'period' => 'Present',
            'title' => 'Building Production Systems',
            'description' => 'Continuing to build Laravel and Node.js applications, sharing technical write-ups, and exploring practical AI integrations.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Categorized Technical Skills
    |--------------------------------------------------------------------------
    |
    | Technical competencies grouped by category without percentage bars,
    | following PRD Section 11.
    |
    */
    'skills' => [
        'Programming' => [
            'PHP',
            'JavaScript',
            'HTML',
            'CSS',
            'SQL',
        ],
        'Frameworks & Libraries' => [
            'Laravel',
            'Node.js',
            'Next.js',
            'Tailwind CSS',
            'Alpine.js',
        ],
        'Tools & Environments' => [
            'Git',
            'GitHub',
            'Docker',
            'Linux',
            'MySQL',
            'VS Code',
            'Vite',
        ],
        'Professional Qualities' => [
            'Responsible',
            'Communicative',
            'Detail-oriented',
            'Continuous learner',
        ],
    ],
];
