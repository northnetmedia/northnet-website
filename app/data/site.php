<?php
// Shared site content: navigation, pillars, process, sectors, team.
// Copy follows the Northnet Website Design Brief (Vision 2030 folder).

return [
    'nav' => [
        ['label' => 'How We Help', 'url' => '/how-we-help', 'children' => [
            ['label' => 'Business Modernization & Advisory', 'url' => '/business-modernization-advisory', 'desc' => 'Clarity, priorities and a practical roadmap'],
            ['label' => 'Websites & Digital Growth', 'url' => '/websites-digital-growth', 'desc' => 'Visibility, credibility and better leads'],
            ['label' => 'AI, Automation & Productivity', 'url' => '/ai-automation-productivity', 'desc' => 'Smarter workflows and responsible AI'],
            ['label' => 'Ongoing Optimization & Support', 'url' => '/ongoing-optimization-support', 'desc' => 'A long-term digital partner'],
        ]],
        ['label' => 'Our Process', 'url' => '/our-process'],
        ['label' => 'Work', 'url' => '/work'],
        ['label' => 'Insights', 'url' => '/insights'],
        ['label' => 'About', 'url' => '/about'],
    ],

    'pillars' => [
        [
            'key' => 'growth', 'title' => 'Growth',
            'text' => 'Attract more customers, generate better leads, improve credibility and strengthen revenue opportunities through websites, SEO, content, digital marketing and conversion optimization.',
            'url' => '/websites-digital-growth',
        ],
        [
            'key' => 'productivity', 'title' => 'Productivity',
            'text' => 'Help your team accomplish more with less effort through workflow improvement, internal systems, knowledge management, AI-assisted productivity and better processes.',
            'url' => '/ai-automation-productivity',
        ],
        [
            'key' => 'automation', 'title' => 'Automation',
            'text' => 'Reduce repetitive work and eliminate inefficiencies through CRM integrations, reporting automation, customer communication systems, forms, workflows and custom development.',
            'url' => '/ai-automation-productivity',
        ],
        [
            'key' => 'innovation', 'title' => 'Innovation',
            'text' => 'Understand and adopt emerging technology with confidence through AI readiness, AI training, leadership coaching, implementation planning and department improvement initiatives.',
            'url' => '/business-modernization-advisory',
        ],
    ],

    'process' => [
        [
            'step' => 'Assess', 'short' => 'Understand where you are today.',
            'text' => 'We learn how your organization attracts customers, operates internally and serves clients — your goals, your systems, your team and what is getting in the way.',
            'outputs' => ['Current-state summary', 'Website, marketing and workflow review', 'AI and technology readiness'],
            'question' => 'Where are we really starting from?',
        ],
        [
            'step' => 'Prioritize', 'short' => 'Decide what matters most.',
            'text' => 'Not every opportunity deserves attention right now. We weigh impact against effort, cost and readiness so you can see what should happen first — and what can wait.',
            'outputs' => ['Opportunity map', 'Impact-versus-effort ranking', 'Quick wins identified'],
            'question' => 'What will make the biggest difference?',
        ],
        [
            'step' => 'Plan', 'short' => 'Build a practical roadmap.',
            'text' => 'We turn priorities into a phased plan with clear responsibilities, budget ranges, timelines and success measures — so every investment connects to a real goal.',
            'outputs' => ['90-day and 6-month roadmap', 'Budget and timeline ranges', 'Success metrics'],
            'question' => 'What do we do, in what order, and why?',
        ],
        [
            'step' => 'Implement', 'short' => 'Deliver the highest-value work.',
            'text' => 'Our team builds what the plan calls for — websites, marketing, automation, AI workflows, training or custom tools — with testing, training and documentation included.',
            'outputs' => ['Websites and digital growth', 'Automation and AI workflows', 'Team training and handover'],
            'question' => 'How do we get this done well?',
        ],
        [
            'step' => 'Optimize', 'short' => 'Measure, learn and improve.',
            'text' => 'We review results, support your systems and keep refining. Modernization is not a one-time project; it is a habit of steady, measurable improvement.',
            'outputs' => ['Performance reviews', 'Ongoing support and updates', 'Quarterly planning'],
            'question' => 'Is it working, and what comes next?',
        ],
    ],

    'sectors' => [
        ['title' => 'Small and mid-sized businesses', 'text' => 'Growing companies without a full internal digital team.'],
        ['title' => 'Associations and member organizations', 'text' => 'Member communication, portals and engagement.'],
        ['title' => 'Tourism and hospitality', 'text' => 'Hotels, resorts, golf clubs, campgrounds and attractions.'],
        ['title' => 'Professional service firms', 'text' => 'Advisory, financial, legal, health and consulting practices.'],
        ['title' => 'Manufacturers', 'text' => 'Lead generation, catalogues, workflows and reporting.'],
        ['title' => 'Construction and trades', 'text' => 'Contractors, electrical, heating and cooling, and marine.'],
        ['title' => 'Municipalities and community organizations', 'text' => 'Accessible, reliable public-facing digital services.'],
    ],

    'proof' => [
        ['value' => '1998', 'label' => 'Helping organizations online since'],
        ['value' => '25+', 'label' => 'Years of digital delivery experience'],
        ['value' => 'Hundreds', 'label' => 'Of website projects delivered'],
        ['value' => '15+ yrs', 'label' => 'Of partnership with some of our clients'],
    ],

    // Headshots to come: set 'photo' to e.g. 'assets/img/team/fraser.jpg' when available.
    // TODO(Northnet): confirm titles and last names before launch.
    'team' => [
        ['name' => 'Fraser Hardy', 'role' => 'Owner & Strategy Lead', 'bio' => 'Fraser leads Northnet\'s strategy, advisory engagements and client partnerships. He helps leaders understand what technology can realistically do for their organization — and what should happen first.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Roxie', 'role' => 'Technical Development, SEO & Maintenance', 'bio' => 'Roxie keeps client websites fast, secure and visible, bringing technical development, search optimization and maintenance expertise to every project.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Brandon', 'role' => 'Design & Front-End Development', 'bio' => 'Brandon leads design and front-end development, turning strategy into clear, accessible and credible digital experiences.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Hunter', 'role' => 'Marketing & Content', 'bio' => 'Hunter develops content, brand and marketing programs that help clients build authority and stay visible to the right audiences.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Patrick', 'role' => 'Marketing, Research & Operations', 'bio' => 'Patrick supports marketing, research and operations, helping clients and our own team work from clear priorities and reliable information.', 'photo' => null, 'linkedin' => null],
    ],
];
