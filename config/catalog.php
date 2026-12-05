<?php

/*
|--------------------------------------------------------------------------
| Site content
|--------------------------------------------------------------------------
|
| Services, projects, testimonials and process steps. Edit here; no code
| changes are needed. Icon names refer to resources/icons.php.
|
*/

return [

    'services' => [
        [
            'slug' => 'computer-repair-it-support',
            'title' => 'Computer Repair & IT Support',
            'icon' => 'wrench',
            'summary' => 'Careful repairs and dependable technical support for laptops and desktops, so you can get back to work.',
            'overview' => "Whether a laptop won't power on or your whole team needs machines that run smoothly, we diagnose the problem before recommending a fix and explain your options in plain language. Tell us what's happening and we'll confirm how we can help.",
            'items' => [
                'Laptop repairs',
                'Desktop computer repairs',
                'Hardware replacement',
                'Laptop screen and keyboard replacement',
                'Computer diagnostics',
                'Operating system installation',
                'Computer upgrades',
                'Troubleshooting and technical support',
            ],
            'ideal_for' => [
                'Individuals and families with a faulty or slow computer',
                'Students and remote workers who depend on their laptop',
                'Small offices and startups without in-house IT',
            ],
        ],
        [
            'slug' => 'web-design-development',
            'title' => 'Web Design & Development',
            'icon' => 'globe',
            'summary' => 'Modern, fast websites and web applications designed around your goals, from a single landing page to a full online store.',
            'overview' => 'A website is often the first impression a customer gets. We design and build sites that are clear, fast and easy to manage, from a single landing page to a full online store or a custom web application.',
            'items' => [
                'Business website design',
                'E-commerce website development',
                'Portfolio websites',
                'School websites',
                'Custom web applications',
                'Website redesign',
                'Website maintenance',
                'Landing page development',
                'UI/UX design',
            ],
            'ideal_for' => [
                'Businesses launching or refreshing their online presence',
                'Retailers and brands ready to sell online',
                'Schools, professionals and organizations that need a credible home on the web',
            ],
        ],
        [
            'slug' => 'mobile-app-development',
            'title' => 'Mobile App Development',
            'icon' => 'smartphone',
            'summary' => 'Android, iOS and cross-platform apps with clear UX design and solid back-end integration.',
            'overview' => 'We build mobile apps that people enjoy using, with thoughtful design, reliable back-end integration and the maintenance to keep them current as devices and operating systems change.',
            'items' => [
                'Android application development',
                'iOS application development',
                'Cross-platform mobile applications',
                'Custom business applications',
                'Mobile app UI/UX design',
                'API and backend integration',
                'Application maintenance and updates',
            ],
            'ideal_for' => [
                'Startups validating a product idea',
                'Businesses that want to serve customers or staff through an app',
                'Teams that need an existing app updated or connected to their systems',
            ],
        ],
        [
            'slug' => 'business-automation',
            'title' => 'Business Automation & Digital Solutions',
            'icon' => 'workflow',
            'summary' => 'Automate repetitive work, connect your tools and give your team time back with workflows, integrations and custom systems.',
            'overview' => 'Repetitive tasks slow teams down and invite mistakes. We map how your business actually works, then automate the routine parts: notifications, bookings, data entry, reporting and the connections between your tools.',
            'items' => [
                'Business process automation',
                'Workflow automation',
                'AI-powered automation',
                'Automated email notifications',
                'CRM solutions',
                'Appointment and booking automation',
                'Data entry and reporting automation',
                'API integrations',
                'Custom business management systems',
            ],
            'ideal_for' => [
                'Small businesses buried in manual admin',
                'Service businesses that take bookings and appointments',
                'Growing teams whose tools and data need to work together',
            ],
        ],
    ],

    'why_choose_us' => [
        [
            'icon' => 'cpu',
            'title' => 'Technical expertise',
            'text' => "Hardware diagnostics, web engineering, mobile development and automation are covered by specialists, so you don't have to piece together several providers.",
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Reliability',
            'text' => 'Clear scope, honest timelines and updates as work progresses, so you always know where things stand.',
        ],
        [
            'icon' => 'sparkles',
            'title' => 'Quality service',
            'text' => 'Careful repairs, clean maintainable code and thorough testing before anything is handed over.',
        ],
        [
            'icon' => 'users',
            'title' => 'Customer-focused solutions',
            'text' => 'We start with what you are trying to achieve, then recommend the simplest solution that gets you there, not the most expensive one.',
        ],
        [
            'icon' => 'headset',
            'title' => 'Ongoing support',
            'text' => 'Maintenance, updates and technical help continue after delivery, for devices, websites, apps and automations alike.',
        ],
    ],

    'process' => [
        ['title' => 'Consultation', 'text' => "We talk through your goals, your devices or business, and any problems you're facing. The first conversation is free."],
        ['title' => 'Understanding Requirements', 'text' => 'We write down what you need, who will use it and what success looks like, then confirm scope, timeline and cost with you.'],
        ['title' => 'Planning and Development', 'text' => 'We plan the work, then carry out the repair, build the product or set up the automation, sharing progress along the way.'],
        ['title' => 'Testing and Delivery', 'text' => "Everything is tested before handover. We walk you through the result and make sure you're comfortable using it."],
        ['title' => 'Ongoing Support', 'text' => 'We stay available for updates, maintenance and technical help as your needs change.'],
    ],

    'platforms' => ['Windows', 'macOS', 'Linux', 'Android', 'iOS', 'Web'],

    'project_categories' => ['Web', 'Mobile', 'Automation', 'Hardware'],

    /*
     * Current entries are concepts, not client case studies. Add new projects here.
     * Set 'sample' to false for genuine work; add an optional 'url' for a live project.
     * 'image' and its metadata provide the preview image; 'visual' selects the fallback illustration.
     * Add 'technologies' when a project's stack is confirmed; otherwise 'tags' describe concept highlights.
     */
    'projects' => [
        [
            'id' => 'computer-repair-support',
            'title' => 'Computer Repairs & Technical Support',
            'category' => 'Hardware',
            'description' => 'Our core specialty: reliable laptop and desktop repairs, hardware replacement, diagnostics, upgrades and hands-on technical support.',
            'tags' => ['Laptop repairs', 'Desktop repairs', 'Hardware', 'Diagnostics'],
            'detail_label' => 'Service highlights',
            'visual' => 'repair',
            'image' => 'images/home/computer-repair.webp',
            'image_alt' => 'Technician carefully repairing a computer at a workbench',
            'image_width' => 900,
            'image_height' => 675,
            'service' => 'computer-repair-it-support',
            'badge' => 'Core specialty',
        ],
        [
            'id' => 'retail-storefront',
            'title' => 'Online store',
            'category' => 'Web',
            'description' => 'A concept for clear product browsing, a simple cart and a smooth checkout experience.',
            'tags' => ['E-commerce', 'Payments', 'Admin dashboard'],
            'visual' => 'storefront',
            'image' => 'images/home/online-store.webp',
            'image_alt' => 'Shopping cart concept image for an online retail project',
            'image_width' => 1600,
            'image_height' => 1000,
            'service' => 'web-design-development',
            'sample' => true,
        ],
        [
            'id' => 'booking-app',
            'title' => 'Appointment booking app',
            'category' => 'Mobile',
            'description' => 'Clients book, reschedule and receive reminders from their phones, with a simple view for staff.',
            'tags' => ['iOS', 'Android', 'Push notifications'],
            'visual' => 'booking',
            'image' => 'images/home/mobile-apps.webp',
            'image_alt' => 'Hand holding a smartphone mockup for an appointment app concept',
            'image_width' => 900,
            'image_height' => 1200,
            'service' => 'mobile-app-development',
            'sample' => true,
        ],
        [
            'id' => 'booking-automation',
            'title' => 'Booking and reminder automation',
            'category' => 'Automation',
            'description' => 'Online bookings that confirm by email, update the calendar and send reminders without anyone lifting a finger.',
            'tags' => ['Workflow', 'Email', 'Calendar sync'],
            'visual' => 'workflow',
            'image' => 'images/home/workflow-automation.webp',
            'image_alt' => 'Business workflow mapped on a whiteboard',
            'image_width' => 900,
            'image_height' => 900,
            'service' => 'business-automation',
            'sample' => true,
        ],
        [
            'id' => 'school-portal',
            'title' => 'School website and parent portal',
            'category' => 'Web',
            'description' => 'A welcoming public site with news, admissions information and a secure area for parents.',
            'tags' => ['CMS', 'Parent portal', 'Responsive'],
            'visual' => 'portal',
            'image' => 'images/home/web-design.webp',
            'image_alt' => 'Professional working on a laptop, representing a school portal concept',
            'image_width' => 900,
            'image_height' => 900,
            'service' => 'web-design-development',
            'sample' => true,
        ],
        [
            'id' => 'sales-crm',
            'title' => 'Sales pipeline CRM',
            'category' => 'Automation',
            'description' => 'Website leads flow into a pipeline with follow-up tasks, status tracking and reporting.',
            'tags' => ['CRM', 'API integration', 'Reporting'],
            'visual' => 'crm',
            'image' => 'images/home/api-integrations.webp',
            'image_alt' => 'Programming code representing connected business systems',
            'image_width' => 900,
            'image_height' => 675,
            'service' => 'business-automation',
            'sample' => true,
        ],
        [
            'id' => 'field-service-app',
            'title' => 'Field service app',
            'category' => 'Mobile',
            'description' => 'Technicians receive jobs, update status and capture customer sign-off on site.',
            'tags' => ['Cross-platform', 'Offline-ready', 'API backend'],
            'visual' => 'field',
            'image' => 'images/home/technology-people.webp',
            'image_alt' => 'Professional using a laptop for a field service concept',
            'image_width' => 900,
            'image_height' => 1200,
            'service' => 'mobile-app-development',
            'sample' => true,
        ],
    ],

    /*
     * Sample reviews below are fictional layout demos and must stay labeled as demos.
     * Replace them only with genuine, permission-granted client feedback.
     */
    'testimonials' => [
        [
            'quote' => 'The repair process was explained clearly, and I knew what to expect at every step. This is placeholder copy for the demo.',
            'name' => 'Demo customer 1',
            'role' => 'Computer repair example',
            'sample' => true,
        ],
        [
            'quote' => 'Getting help with my laptop felt simple. The team kept the focus on solving the problem and answering my questions. Sample text only.',
            'name' => 'Demo customer 2',
            'role' => 'Technical support example',
            'sample' => true,
        ],
        [
            'quote' => 'The new website is easy to use on my phone and makes it quicker to find the information I need. Fictional demo review.',
            'name' => 'Demo customer 3',
            'role' => 'Website project example',
            'sample' => true,
        ],
    ],

    'budget_options' => [
        'Under $1,000',
        '$1,000 to $5,000',
        '$5,000 to $15,000',
        '$15,000 or more',
        'Not sure yet',
    ],

    'timeline_options' => [
        'As soon as possible',
        'Within a month',
        'One to three months',
        'Flexible',
    ],

];


