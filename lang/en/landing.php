<?php

return [

    'meta' => [
        'description' => 'WebLab MX — Professional web development agency. We build digital experiences that drive real business results.',
        'title'       => 'WebLab MX — Professional Web Development',
    ],

    'nav' => [
        'services'  => 'Services',
        'portfolio' => 'Portfolio',
        'contact'   => 'Contact',
        'get_quote' => 'Get a Quote',
    ],

    'footer' => [
        'tagline'          => 'Building digital experiences that drive real business results. Based in Mexico, serving clients worldwide.',
        'services_heading' => 'Services',
        'contact_heading'  => 'Contact',
        'get_quote'        => 'Get a Quote',
        'rights'           => 'All rights reserved.',
    ],

    'hero' => [
        'badge'               => 'Web Development Agency — Mexico',
        'h1_before_accent'    => 'We Build Digital',
        'h1_accent'           => 'Experiences',
        'h1_after_accent'     => 'That',
        'h1_last_line'        => 'Drive Results',
        'description'         => 'From clean business websites to complex web applications and automation — we design, build, and launch digital products that grow your business.',
        'cta_primary'         => 'View Our Work',
        'cta_secondary'       => 'Get a Free Quote',
        'stat_projects_value' => '30+',
        'stat_projects_label' => 'Projects delivered',
        'stat_sat_value'      => '98%',
        'stat_sat_label'      => 'Client satisfaction',
        'stat_years_value'    => '4 yrs',
        'stat_years_label'    => 'In the industry',
        'conversions_label'   => 'Conversions',
    ],

    'services' => [
        'badge'        => 'What We Do',
        'heading'      => 'Services Built for Growth',
        'description'  => 'Transparent pricing, clear deliverables, and a team that actually cares about your results.',
        'most_popular' => 'Most Popular',
        'get_started'  => 'Get Started',
        'lets_talk'    => "Let's Talk",
        'items'        => [
            [
                'slug'        => 'web-basic',
                'name'        => 'Web Basic',
                'description' => 'The perfect starting point for small businesses and freelancers who need a clean, fast, and professional online presence.',
                'features'    => ['Up to 5 custom pages', 'Fully responsive design', 'Contact form', 'Basic SEO setup', '30-day support'],
                'price'       => '$599',
                'featured'    => false,
            ],
            [
                'slug'        => 'web-pro',
                'name'        => 'Web Pro',
                'description' => 'A complete custom web application built for growth — with a full CMS, e-commerce capabilities, and advanced performance.',
                'features'    => ['Unlimited pages', 'Custom CMS / Admin panel', 'E-commerce ready', 'Analytics integration', '90-day support'],
                'price'       => '$1,499',
                'featured'    => true,
            ],
            [
                'slug'        => 'automation',
                'name'        => 'Automation',
                'description' => 'Streamline your operations with custom workflows, third-party API integrations, and intelligent process automation.',
                'features'    => ['API integrations', 'Workflow automation', 'Custom dashboards', 'Data pipelines', 'Ongoing support'],
                'price'       => 'Custom',
                'featured'    => false,
            ],
        ],
    ],

    'portfolio' => [
        'badge'        => 'Our Work',
        'heading'      => "Results We're Proud Of",
        'description'  => 'Real projects, real clients, and measurable impact.',
        'tech_stack'   => 'Tech Stack',
        'want_results' => 'Want results like this?',
        'view_site'    => 'View Site',
        'start_project'=> 'Start a Project',
        'items'        => [
            [
                'name'        => 'La Burger',
                'category'    => 'Restaurant Website & Online Ordering',
                'description' => 'A complete digital presence for a local burger chain — online menu, table reservations, delivery integration, and a loyalty program dashboard.',
                'url'         => 'https://laburger.onrender.com/',
                'tech'        => ['Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL', 'Stripe'],
                'metrics'     => [
                    ['label' => 'Conversion Rate', 'value' => '+340%'],
                    ['label' => 'Online Orders',   'value' => '+280%'],
                    ['label' => 'Page Load',        'value' => '1.2s'],
                ],
            ],
        ],
    ],

    'contact' => [
        'badge'          => 'Get In Touch',
        'h2_line1'       => "Let's Build Something",
        'h2_accent'      => 'Together',
        'description'    => "Tell us about your project and we'll get back to you within 24 hours with a tailored proposal.",
        'email_label'    => 'Email',
        'response_label' => 'Response Time',
        'response_value' => 'Within 24 hours',
        'location_label' => 'Based In',
        'location_value' => 'Mexico — Serving Clients Worldwide',
        'next_heading'   => 'What happens next?',
        'step_1'         => 'We review your message and prepare a tailored proposal.',
        'step_2'         => 'We schedule a free discovery call to align on your goals.',
        'step_3'         => 'We start building — with weekly updates along the way.',
        'form' => [
            'name_label'           => 'Name',
            'name_placeholder'     => 'Jane Smith',
            'email_label'          => 'Email',
            'email_placeholder'    => 'jane@company.com',
            'service_label'        => 'Service Interested In',
            'service_placeholder'  => 'Select a service…',
            'service_basic'        => 'Web Basic — $599',
            'service_pro'          => 'Web Pro — $1,499',
            'service_automation'   => 'Automation — Custom quote',
            'service_other'        => 'Other / Not sure yet',
            'message_label'        => 'Message',
            'message_placeholder'  => 'Tell us about your project — what do you need, your timeline, any specific requirements…',
            'submit'               => 'Send Message',
            'no_spam'              => "No spam. We'll only use your info to respond to this inquiry.",
        ],
    ],

];
