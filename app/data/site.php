<?php
// Shared site content: navigation, pillars, process, sectors, team.
// Source: Northnet Website Design Brief + Product Catalogue (Vision 2030 folder),
// edited for the public site in the Dec 2026 QA pass. Keep it specific: say what a client gets.

return [
    'nav' => [
        ['label' => 'How We Help', 'url' => '/how-we-help', 'children' => [
            ['label' => 'Business Modernization & Advisory', 'url' => '/business-modernization-advisory', 'desc' => 'Discovery, roadmaps and ongoing advice'],
            ['label' => 'Websites & Digital Growth', 'url' => '/websites-digital-growth', 'desc' => 'Websites, SEO, content and campaigns'],
            ['label' => 'AI, Automation & Productivity', 'url' => '/ai-automation-productivity', 'desc' => 'AI training, workflows and integrations'],
            ['label' => 'Ongoing Optimization & Support', 'url' => '/ongoing-optimization-support', 'desc' => 'Hosting, maintenance and reviews'],
        ]],
        ['label' => 'Our Process', 'url' => '/our-process'],
        ['label' => 'Work', 'url' => '/work'],
        ['label' => 'Insights', 'url' => '/insights'],
        ['label' => 'About', 'url' => '/about'],
    ],

    // The four outcome pillars. They explain what the work should change; the four
    // service categories (services.php) are how visitors choose help.
    'pillars' => [
        ['key' => 'growth', 'title' => 'Growth', 'text' => 'More of the right enquiries, from a website, search presence and marketing that explain what you do and who it is for.'],
        ['key' => 'productivity', 'title' => 'Productivity', 'text' => 'How your people work: clearer processes, information that is easy to find, and AI tools staff know how to use well.'],
        ['key' => 'automation', 'title' => 'Automation', 'text' => 'Repeated steps handled by systems, such as form entries landing in your CRM, follow-up emails and monthly reports.'],
        ['key' => 'innovation', 'title' => 'Innovation', 'text' => 'Deciding which new technology, including AI, is worth adopting, then putting it in place with a policy and a plan.'],
    ],

    // Five-stage method. 'engagement' says which separately scoped piece of work covers the stage.
    'process' => [
        [
            'step' => 'Assess', 'short' => 'Review how things work today.',
            'text' => 'We interview leadership, look at your website, marketing, sales follow-up and internal workflows, and note which tools your team already uses, including any AI.',
            'outputs' => ['Current-state summary', 'List of problems and opportunities', 'AI and technology readiness notes'],
            'question' => 'Where are we really starting from?',
            'engagement' => 'Discovery, or a focused assessment',
        ],
        [
            'step' => 'Prioritize', 'short' => 'Rank what to do first.',
            'text' => 'Each opportunity is weighed for likely impact, effort, cost and how ready your team is. Some work should start now; some should wait.',
            'outputs' => ['Opportunity map', 'Priority ranking', 'Initial recommendations'],
            'question' => 'What will make the biggest difference?',
            'engagement' => 'Discovery',
        ],
        [
            'step' => 'Plan', 'short' => 'Set phases, budgets and owners.',
            'text' => 'The priorities become a phased plan: what happens in the next 90 days and six months, who is responsible, approximate budget ranges and how progress will be measured.',
            'outputs' => ['90-day and 6-month roadmap', 'Budget planning summary', 'Success measures'],
            'question' => 'What do we do, in what order, and why?',
            'engagement' => 'Strategic Implementation Roadmap (scoped after discovery)',
        ],
        [
            'step' => 'Implement', 'short' => 'Build and train.',
            'text' => 'We deliver the projects the plan calls for, such as a website, an integration, an automated workflow or staff training, with testing and documentation. Each project is quoted on its own.',
            'outputs' => ['Delivered project', 'Testing and documentation', 'Team training and handover'],
            'question' => 'How do we get this done well?',
            'engagement' => 'Individual projects, each scoped separately',
        ],
        [
            'step' => 'Optimize', 'short' => 'Support, review and adjust.',
            'text' => 'After launch we look after the systems, check results against the measures you agreed, and recommend the next round of work.',
            'outputs' => ['Support and updates', 'Performance reviews', 'Next-quarter priorities'],
            'question' => 'Is it working, and what comes next?',
            'engagement' => 'Support plan, Quarterly Growth Review or monthly advisory',
        ],
    ],

    'sectors' => [
        ['title' => 'Small and mid-sized businesses', 'text' => 'Growing companies without a full internal digital team.'],
        ['title' => 'Associations and member organizations', 'text' => 'Member communication, portals and document libraries.'],
        ['title' => 'Tourism and hospitality', 'text' => 'Hotels, resorts, golf clubs, campgrounds and attractions.'],
        ['title' => 'Professional service firms', 'text' => 'Advisory, financial, legal, health and consulting practices.'],
        ['title' => 'Manufacturers', 'text' => 'Lead generation, product information and reporting.'],
        ['title' => 'Construction and trades', 'text' => 'Contractors, electrical, heating and cooling, and marine.'],
        ['title' => 'Municipalities and community organizations', 'text' => 'Accessible public information and services.'],
    ],

    // Facts only. "Hundreds of website projects" comes from the owner's Design Brief (§10, proof points).
    'proof' => [
        ['value' => '1998', 'label' => 'Building websites for Ontario organizations since'],
        ['value' => 'Hundreds', 'label' => 'Of website projects delivered'],
        ['value' => '15+ years', 'label' => 'Some of our client relationships'],
    ],

    // Headshots to come: set 'photo' to e.g. 'assets/img/team/fraser.jpg' when available
    // and the About page shows them automatically. Do not add a surname for Patrick until confirmed.
    'team' => [
        ['name' => 'Fraser Hardy', 'role' => 'Owner & Strategy Lead', 'bio' => 'Leads strategy, discovery and advisory engagements, and looks after client partnerships.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Roxie Resmer', 'role' => 'Technical Development, SEO & Maintenance', 'bio' => 'Handles WordPress development, technical SEO, updates and site performance for client websites.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Brandon Hardy', 'role' => 'Design & Front-End Development', 'bio' => 'Designs page layouts and builds the front end, including accessibility and mobile behaviour.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Hunter Jones', 'role' => 'Marketing & Content', 'bio' => 'Plans and writes content, newsletters and social media for client marketing programs.', 'photo' => null, 'linkedin' => null],
        ['name' => 'Patrick', 'role' => 'Marketing, Research & Operations', 'bio' => 'Supports marketing research, reporting and day-to-day operations for clients and the Northnet team.', 'photo' => null, 'linkedin' => null],
    ],
];
