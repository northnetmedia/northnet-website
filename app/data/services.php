<?php
// The four service categories. Offers follow the Product Catalogue (all 22 are available now,
// per owner decision Dec 2026). No prices on the website. Durations are the catalogue's
// typical ranges and are presented as indicative, never as guaranteed dates.
//
// Each category page has its own body view in app/views/services/{slug}.php.
// 'offers' (flat list, used by Schema + llms.txt) is derived from 'offer_groups' in PublicController::services().

return [

    'business-modernization-advisory' => [
        'name'        => 'Business Modernization & Advisory',
        'need'        => 'We have several things to fix and can’t agree on what comes first.',
        'short'       => 'Paid discovery, a phased roadmap and ongoing advice for leaders deciding where to invest.',
        'meta_title'  => 'Business Modernization Discovery, Roadmaps & Advisory in Ontario',
        'meta_description' => 'Discovery engagements, strategic implementation roadmaps and ongoing advisory from Northnet, for Ontario organizations deciding where to invest in websites, marketing, systems and AI.',
        'eyebrow'     => 'Business Modernization & Advisory',
        'headline'    => 'Decide what to fix first, with evidence behind the decision.',
        'lead'        => 'Before you commit budget to a new website, a marketing program, an automation project or AI, we review how your organization works today and rank the options. You get a written summary your leadership team or board can act on.',
        'signs_title' => 'Usually a fit when',
        'signs' => [
            'Several digital projects are competing for the same budget.',
            'You’re planning a major website, marketing or systems investment.',
            'Staff spend hours on workarounds and no one owns fixing them.',
            'Leadership wants a position on AI but doesn’t know what’s realistic.',
            'There’s no internal digital lead to make these calls.',
        ],
        // The three separate engagements, in order. Each one is scoped and agreed on its own.
        'stages' => [
            [
                'name' => 'Business Growth & Modernization Discovery',
                'length' => 'Typically 4–12 weeks',
                'text' => 'Leadership sessions, then a review of your website, marketing and lead generation, sales follow-up, customer journey, internal workflows, technology and AI readiness.',
                'gets' => ['Current-state summary', 'Opportunity map', 'Initial recommendations', 'Priority ranking'],
                'next' => 'Ends with suggested next steps and, if you want one, a proposal for a detailed roadmap. Discovery does not include the roadmap or any implementation.',
            ],
            [
                'name' => 'Strategic Implementation Roadmap',
                'length' => 'Typically 2–4 weeks, after discovery',
                'text' => 'Turns the discovery findings into a phased plan. It is scoped and agreed separately once discovery is complete.',
                'gets' => ['90-day implementation roadmap and 6-month plan', 'Phases, sequence and internal responsibilities', 'Budget planning summary and timeline ranges', 'Success measures and risk notes'],
                'next' => 'You can implement with Northnet, another provider or your own team. Each project is quoted on its own.',
            ],
            [
                'name' => 'Growth & AI Advisory',
                'length' => 'Monthly, ongoing',
                'text' => 'A standing advisory relationship for leaders who want help making decisions about websites, marketing, technology, automation and AI as they come up. Includes a monthly meeting and a quarterly planning session.',
                'gets' => ['Monthly advisory meeting', 'Campaign, technology and AI reviews', 'Quarterly planning session'],
                'next' => 'Advisory time is for decisions and planning. Building work is scoped and quoted separately.',
            ],
        ],
        'offer_groups' => [
            ['title' => 'Strategic path', 'offers' => [
                ['name' => 'Business Growth & Modernization Discovery', 'text' => 'Review of goals, digital presence, marketing, operations, technology and AI readiness, ending in ranked priorities and initial recommendations.'],
                ['name' => 'Strategic Implementation Roadmap', 'text' => 'Phased plan with responsibilities, budget planning, timelines and success measures, scoped after discovery.'],
                ['name' => 'Growth & AI Advisory', 'text' => 'Monthly advisory relationship with quarterly planning. Implementation is separate.'],
                ['name' => 'Quarterly Growth Review', 'text' => 'A review each quarter of performance and opportunities, with next-quarter priorities.'],
            ]],
            ['title' => 'Smaller starting points', 'offers' => [
                ['name' => 'AI Business Assessment', 'text' => 'A short questionnaire on AI readiness, digital growth and productivity, with scores, basic recommendations and a suggested next step. Request it through our enquiry form.', 'url' => '/contact?interest=assessment'],
                ['name' => 'Website Growth Audit', 'text' => 'Fixed-scope website review, typically 1–2 weeks.', 'url' => '/websites-digital-growth#review'],
                ['name' => 'AI Readiness Assessment', 'text' => 'Fixed-scope review of AI readiness, typically 1–3 weeks.', 'url' => '/ai-automation-productivity#find'],
                ['name' => 'Executive AI Briefing', 'text' => 'A single 60–120 minute session for owners, boards and leadership teams.', 'url' => '/ai-automation-productivity#learn'],
            ]],
        ],
        'faqs' => [
            ['q' => 'What does “business modernization” mean in practice?', 'a' => 'Changing how you find customers, run internal work and serve clients so it relies less on manual effort and more on systems that fit. For one organization that is a new website and better follow-up; for another it is connecting a CRM to the website, or training staff to use AI tools safely. Discovery is how we work out which applies to you.'],
            ['q' => 'Why pay for discovery instead of asking for a quote?', 'a' => 'A quote answers the question you asked. Discovery checks whether it is the right question. If several projects are competing for budget, a few weeks of review usually costs less than building the wrong thing first.'],
            ['q' => 'Do we have to start with discovery?', 'a' => 'No. If you already know you need a website redesign, a support plan or a specific automation, we can scope that directly. Discovery is for organizations with several connected needs or no clear starting point.'],
            ['q' => 'Is the roadmap included in discovery?', 'a' => 'No. Discovery produces a current-state summary, priorities and initial recommendations. The detailed roadmap is a separate engagement, typically 2–4 weeks, scoped once discovery is done.'],
            ['q' => 'Do we have to use Northnet to implement the roadmap?', 'a' => 'No. The roadmap is yours. It is written so any capable team can work from it.'],
            ['q' => 'What does it cost?', 'a' => 'It depends on the size of your organization and how many people and systems are involved. We agree scope and investment after a first conversation, before any work starts.'],
        ],
        'testimonial' => null,
        'topics' => ['modernization', 'ai-automation'],
    ],

    'websites-digital-growth' => [
        'name'        => 'Websites & Digital Growth',
        'need'        => 'Our website looks dated and isn’t bringing in the right enquiries.',
        'short'       => 'Website audits, redesigns, custom WordPress development, SEO, content, email and paid campaigns.',
        'meta_title'  => 'Website Design, SEO & Digital Marketing in Ontario',
        'meta_description' => 'Website audits, redesigns, custom WordPress development, SEO, content, email and paid campaigns from Northnet, building websites for Ontario organizations since 1998.',
        'eyebrow'     => 'Websites & Digital Growth',
        'headline'    => 'A website and marketing program built around the enquiries you want.',
        'lead'        => 'We have designed, built and hosted websites for Ontario organizations since 1998. The work starts with what the site needs to do for the business: which visitors matter, what they should do next, and how you will know it is working.',
        'signs_title' => 'Usually a fit when',
        'signs' => [
            'The site looks dated or describes services you no longer lead with.',
            'Visitors arrive, but few of them get in touch.',
            'You don’t show up in search for the services you actually offer.',
            'Updating pages yourself is slow or risky.',
            'You need a portal, booking system, document library or integration a standard theme can’t handle.',
        ],
        'offer_groups' => [
            ['id' => 'review', 'title' => 'Not sure what the site needs? Start with a review.', 'offers' => [
                ['name' => 'Website Growth Audit', 'length' => 'Typically 1–2 weeks', 'text' => 'We review usability, mobile experience, conversion paths, calls to action, search visibility, technical performance, messaging and how you compare with competitors.', 'gets' => ['Website Growth Score', 'Findings report', 'Prioritized improvement list'], 'note' => 'Useful when you are deciding between improving the current site and replacing it.'],
                ['name' => 'Digital Growth Strategy', 'length' => 'Typically 2–4 weeks', 'text' => 'A plan for which channels to use, including SEO, content, email, social media and paid advertising, and how they connect to the website.', 'gets' => ['Channel recommendations', 'Content and SEO priorities', 'Suggested budget split and measurement plan']],
            ]],
            ['id' => 'build', 'title' => 'Build or rebuild', 'offers' => [
                ['name' => 'Website Strategy & Redesign', 'length' => 'Typically 6–20+ weeks', 'text' => 'Site architecture, page planning, design, WordPress development, SEO foundations, forms and calls to action, analytics setup, training and launch support.', 'gets' => ['Optional: ecommerce, member portals, booking systems, document libraries', 'Optional: CRM integrations, copywriting, photo and video coordination']],
                ['name' => 'Custom Digital Solution', 'length' => 'Typically 4–24+ weeks', 'text' => 'Custom WordPress plugins, portals, databases and integrations for needs off-the-shelf plugins don’t meet. Includes requirements, technical planning, testing, documentation and training.', 'gets' => ['Requirements and technical plan', 'Custom development and integrations', 'Testing, documentation and training']],
            ]],
            ['id' => 'grow', 'title' => 'Grow traffic and enquiries', 'intro' => 'Ongoing monthly programs. Each has agreed goals and plain-language reporting.', 'offers' => [
                ['name' => 'SEO Growth Program', 'text' => 'Technical SEO, keyword and competitor research, on-page optimization, content recommendations and reporting. We suggest at least six months before judging results.'],
                ['name' => 'Content & Authority Program', 'text' => 'Articles, website copy, newsletter content and social adaptations planned around the questions your customers ask.'],
                ['name' => 'Email Marketing & Nurture', 'text' => 'Newsletters, templates, list segmentation and automated sequences for prospects, customers or members.'],
                ['name' => 'Social Media & Visibility', 'text' => 'Content calendar, post creation and design, scheduling, engagement support and reporting.'],
                ['name' => 'Paid Campaigns & Landing Pages', 'text' => 'Campaign strategy, targeting, ad creative, landing pages, conversion tracking and ongoing optimization.'],
            ]],
        ],
        'faqs' => [
            ['q' => 'Do you only build WordPress websites?', 'a' => 'WordPress is our main platform, and we write custom WordPress plugins when a site needs something specific. We also build custom PHP applications and integrations when a content management system isn’t the right fit.'],
            ['q' => 'How long does a website redesign take?', 'a' => 'Typically 6 to 20 weeks or more, depending on the number of pages, how much content needs writing, custom functionality and how quickly decisions are made on your side.'],
            ['q' => 'Can you guarantee rankings, or that we’ll appear in AI answers like ChatGPT or Google AI Overviews?', 'a' => 'No one can honestly guarantee either. What we can do is build fast, well-structured pages with clear business information and structured data, write content that answers real customer questions, and report on what changes.'],
            ['q' => 'Can you help if we don’t need a new website?', 'a' => 'Yes. A Website Growth Audit shows what is helping, what is hurting and which fixes are worth making. Many sites improve a lot without a rebuild.'],
            ['q' => 'Will we be able to update the site ourselves?', 'a' => 'Yes. We train your team and can provide short how-to videos for common tasks.'],
        ],
        'testimonial' => ['org' => 'Rizolve Partners'],
        'topics' => ['websites', 'seo-search', 'digital-marketing'],
    ],

    'ai-automation-productivity' => [
        'name'        => 'AI, Automation & Productivity',
        'need'        => 'Our team loses hours to manual work, and we’re not sure how to use AI safely.',
        'short'       => 'AI briefings, readiness assessments, staff training, workflow automation and system integrations.',
        'meta_title'  => 'AI Training, Workflow Automation & Integrations in Ontario',
        'meta_description' => 'Executive AI briefings, AI readiness assessments, staff training, workflow automation, CRM integrations and AI assistants from Northnet, for Ontario organizations.',
        'eyebrow'     => 'AI, Automation & Productivity',
        'headline'    => 'Use AI and automation where they save time, with rules your team understands.',
        'lead'        => 'AI is one of several tools we use. We start by mapping a workflow: who does what, where information gets re-typed, what gets missed. Then we recommend training, automation, an AI tool or a mix, and help put it in place.',
        'signs_title' => 'Usually a fit when',
        'signs' => [
            'Staff re-type the same information into several systems.',
            'People are already using AI tools, each in their own way, with no policy.',
            'Enquiries or customer questions sometimes go unanswered.',
            'Monthly reporting means hours of copying and pasting.',
            'Know-how lives in a few people’s heads.',
        ],
        'offer_groups' => [
            ['id' => 'learn', 'title' => 'Learn', 'intro' => 'For leadership and staff who need a shared understanding before choosing tools.', 'offers' => [
                ['name' => 'Executive AI Briefing', 'length' => 'One 60–120 minute session', 'text' => 'For owners, boards and leadership teams: a plain-language overview of AI, the business risks and opportunities, practical examples, and recommended next steps.'],
                ['name' => 'AI Team Training', 'length' => 'Single session or a series', 'text' => 'Prompting guidance, tool demonstrations, exercises using your own work, and a discussion of privacy and risk. Department-specific sessions are available.'],
            ]],
            ['id' => 'find', 'title' => 'Find the opportunities', 'intro' => 'For organizations that want to know where AI and automation would help before building anything.', 'offers' => [
                ['name' => 'AI Readiness Assessment', 'length' => 'Typically 1–3 weeks', 'text' => 'A leadership interview, a review of current tools and how staff use them, workflow and risk review, and training needs.', 'gets' => ['AI Readiness Scorecard', 'Opportunity summary and risk notes', 'Recommended next steps']],
                ['name' => 'AI Opportunity Workshop', 'length' => 'One 2–4 hour facilitated session', 'text' => 'A department-by-department discussion of where time is lost, scored to produce a ranked list of use cases and quick wins.', 'gets' => ['Prioritized use cases', 'Quick wins', 'Tool and training recommendations']],
                ['name' => 'AI Implementation Roadmap', 'length' => 'Typically 2–4 weeks', 'text' => 'A plan for adopting AI in specific workflows or departments.', 'gets' => ['Prioritized use cases and tools', 'Training plan and policy considerations', 'Phases, budget and timeline ranges']],
            ]],
            ['id' => 'implement', 'title' => 'Implement', 'intro' => 'For a specific workflow or department that is ready to change.', 'offers' => [
                ['name' => 'AI Workflow Implementation', 'length' => 'Typically 2–12 weeks', 'text' => 'We define the use case, choose tools, design the process, build prompts or templates, test, document and train your staff.'],
                ['name' => 'Workflow Automation & Integrations', 'text' => 'Connecting your website forms, CRM, email and reporting tools, with custom development where standard connectors fall short.'],
                ['name' => 'Department Transformation Engagement', 'length' => 'Typically 8 weeks to 6 months', 'text' => 'One function, such as sales follow-up, customer service, administration, HR onboarding or reporting, reviewed and rebuilt with new workflows, training and a way to measure the change.'],
            ]],
        ],
        // Illustrative only. Not client projects.
        'examples' => [
            ['title' => 'Enquiry to CRM', 'text' => 'A website form creates a contact in your CRM, assigns it to the right person and sends a reminder if no one has replied after two days.'],
            ['title' => 'Monthly reporting', 'text' => 'Website, advertising and email figures collected into one dashboard instead of copied into a spreadsheet by hand.'],
            ['title' => 'Internal FAQ assistant', 'text' => 'Staff ask questions in plain language and get answers drawn only from your approved policies and procedures, with a link to the source document.'],
            ['title' => 'Meeting summaries', 'text' => 'A recorded meeting becomes a draft summary and action list that a person checks before it is shared.'],
        ],
        'principles' => [
            'A person reviews anything consequential before it goes to a client or into a record.',
            'We agree which information can be used with which tools, and write it into a short usage policy.',
            'Many AI services process data outside Canada. We tell you where each tool stores data so you can decide what is appropriate.',
            'We measure time saved and quality after review, not just how fast something was generated.',
        ],
        'faqs' => [
            ['q' => 'Where should a small or mid-sized organization start with AI?', 'a' => 'Usually with an Executive AI Briefing or an AI Readiness Assessment, so leadership agrees on what is realistic and what the risks are. Training and one small, well-chosen workflow tend to come next.'],
            ['q' => 'Is it safe to use AI with our business information?', 'a' => 'It depends on the tool, its settings and what you put into it. Part of every engagement is deciding which information can go into which tools, writing that down as a simple policy and training staff on it.'],
            ['q' => 'Will AI replace our staff?', 'a' => 'That is not what we set out to do. The aim is to remove repetitive steps so people spend more time on customers, quality and decisions.'],
            ['q' => 'What kinds of tasks can be automated?', 'a' => 'Common examples are moving form submissions into a CRM, follow-up reminders, recurring reports, appointment reminders, sorting incoming enquiries, and drafting routine documents for a person to review.'],
            ['q' => 'Do you build custom chatbots?', 'a' => 'Yes. We build chatbots and assistants that answer from content you approve, for customers or for staff, and we test them before launch and set up a way to review their answers.'],
        ],
        'testimonial' => null,
        'topics' => ['ai-automation', 'modernization'],
    ],

    'ongoing-optimization-support' => [
        'name'        => 'Ongoing Optimization & Support',
        'need'        => 'We need someone reliable looking after our website after launch.',
        'short'       => 'Canadian website hosting, updates, backups, security monitoring, content changes and regular reviews.',
        'meta_title'  => 'Managed Website Hosting, Maintenance & Support in Canada',
        'meta_description' => 'Website hosting in a Canadian data centre, WordPress updates, backups, security monitoring, content updates and quarterly reviews from Northnet, for Ontario organizations.',
        'eyebrow'     => 'Ongoing Optimization & Support',
        'headline'    => 'Hosting, updates and support from the team that knows your site.',
        'lead'        => 'A support plan covers the routine work that keeps a website secure and current, plus help with content changes and technical questions. Larger work is scoped separately, so it is always clear what a request includes.',
        'signs_title' => 'Usually a fit when',
        'signs' => [
            'Your website brings in leads or bookings and downtime would hurt.',
            'You want updates, backups and security handled by people who know the site.',
            'Your team needs somewhere to send content changes and technical questions.',
            'You want someone to tell you what is worth improving next.',
        ],
        'scope_in' => [
            'Hosting in a Canadian data centre, with SSL certificates',
            'WordPress core, theme and plugin updates',
            'Automated backups and security monitoring',
            'Performance checks and broken-link monitoring',
            'Content updates and technical support within your plan',
            'Monthly reporting and improvement recommendations',
        ],
        'scope_out' => [
            'Redesigns and new sections of the site',
            'New features, custom plugins and integrations',
            'Marketing programs such as SEO, content or campaigns',
            'Large content migrations',
        ],
        'offer_groups' => [
            ['title' => 'Support and review options', 'offers' => [
                ['name' => 'Managed Website & Digital Support', 'text' => 'Monthly plans in three levels, from essential upkeep to enhanced support with more change time and reporting.'],
                ['name' => 'Quarterly Growth Review', 'text' => 'Once a quarter: website performance, marketing and an SEO snapshot, automation and AI opportunities, and a priority plan for the next quarter.'],
                ['name' => 'Growth & AI Advisory', 'text' => 'Monthly strategic guidance for leaders who want a standing advisor alongside their support plan.', 'url' => '/business-modernization-advisory'],
            ]],
        ],
        'faqs' => [
            ['q' => 'Where is our website hosted?', 'a' => 'On managed servers in a Canadian data centre. Services connected to your site, such as email marketing platforms, analytics or AI tools, are run by other companies and may store data elsewhere; we can tell you which ones do.'],
            ['q' => 'What happens if something breaks?', 'a' => 'Contact us through the support form, by email or by phone. We investigate, fix what we can and restore from backup if needed. Support plans reduce risk, but no plan can make a site immune to outages or attacks.'],
            ['q' => 'What’s the difference between a support request and a new project?', 'a' => 'Updating text, images, events or staff details, fixing a bug or answering a technical question is support. Adding a new feature, a new section, an integration or a redesign is a project, which we scope and quote before starting.'],
            ['q' => 'Can you take over a website someone else built?', 'a' => 'Usually. We start by reviewing the code, plugins, hosting and security, then recommend a plan and flag anything that needs fixing first.'],
        ],
        'testimonial' => ['org' => 'Lavallee Health Centre'],
        'topics' => ['websites', 'seo-search'],
    ],
];
