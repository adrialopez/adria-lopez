<?php
/** Textos del briefing. Un solo sitio para portada y páginas. */

function al_pages() {
    return [
        'about' => [ 'nav' => 'About', 'title' => 'About Adrià López | Marketing, Data & Technology', 'desc' => 'My career has evolved alongside digital marketing itself: marketing strategy, media, data, analytics and technology since 2007.' ],
        'expertise' => [ 'nav' => 'Expertise', 'title' => 'Expertise | Digital Marketing Strategy, Data & MarTech', 'desc' => 'Marketing and media strategy, data-driven marketing, analytics and measurement, MarTech, AI and automation, and eCommerce.' ],
        'experience' => [ 'nav' => 'Experience', 'title' => 'Experience | Adrià López', 'desc' => 'Global Digital Media Lead at SEAT & CUPRA. Previously data-driven marketing, digital analytics, SEO and online marketing.' ],
        'speaking-teaching' => [ 'nav' => 'Speaking & Teaching', 'title' => 'Speaking & Teaching | Adrià López', 'desc' => 'Conferences, industry events and postgraduate teaching on digital marketing, data and marketing analytics.' ],
        'consulting' => [ 'nav' => 'Consulting & Projects', 'title' => 'Digital Marketing Consultant | Consulting & Projects', 'desc' => 'Independent consulting on digital strategy and transformation, eCommerce, marketing technology, AI and automation.' ],
        'contact' => [ 'nav' => 'Contact', 'title' => 'Contact | Adrià López', 'desc' => 'Strategic expertise, speaking, educational collaborations and digital projects. Get in touch.' ],
    ];
}

function al_expertise() {
    return [
        'media' => [ 'Marketing & Media Strategy', 'Connecting business objectives with marketing strategy and media execution.',
            [ 'Digital marketing strategy', 'Full-funnel marketing planning', 'Brand and performance integration', 'Global media strategy and operations', 'Paid media strategy', 'Programmatic advertising', 'Paid social and search', 'Retail media', 'Media investment optimisation', 'Media agency management and governance', 'International market coordination' ] ],
        'data' => [ 'Data-Driven Marketing', 'Using data to understand audiences, improve marketing activation and create more relevant customer experiences.',
            [ 'First-party data strategy', 'Customer Data Platforms (CDP)', 'Audience segmentation and activation', 'Data Management Platforms (DMP)', 'CRM and marketing integration', 'Audience intelligence', 'Personalisation strategies', 'Data governance', 'Marketing data architecture', 'Customer journey optimisation' ] ],
        'analytics' => [ 'Analytics & Measurement', 'Building measurement frameworks that turn marketing data into better business decisions.',
            [ 'Marketing analytics strategy', 'Google Analytics 4', 'Marketing Mix Modelling (MMM)', 'Attribution modelling', 'Media effectiveness', 'Campaign measurement', 'Tagging and tracking governance', 'Server-side measurement', 'Unified reporting and dashboards', 'Performance analysis and optimisation', 'Marketing investment measurement' ] ],
        'martech' => [ 'MarTech, AI & Automation', 'Connecting technology, automation and artificial intelligence to improve marketing capabilities and operational efficiency.',
            [ 'Marketing technology strategy', 'MarTech ecosystem architecture', 'Platform integration', 'Marketing automation', 'AI applied to marketing', 'Generative AI workflows', 'AI agents and LLM-based solutions', 'Data automation', 'Campaign workflow optimisation', 'Digital transformation' ] ],
        'ecommerce' => [ 'eCommerce & Digital Growth', 'Developing digital business capabilities that improve acquisition, conversion and customer experience.',
            [ 'eCommerce strategy', 'Shopify and WooCommerce', 'Digital business development', 'Conversion Rate Optimisation (CRO)', 'Acquisition and performance marketing', 'Customer experience optimisation', 'Marketing automation', 'eCommerce analytics', 'Digital platforms and web strategy', 'Growth strategies' ] ],
    ];
}

function al_jobs() {
    return [
        [ '2025 — Present', 'Global Digital Media Lead', 'SEAT & CUPRA · Martorell, Barcelona', 'Leading global digital media strategy across biddable channels, including programmatic, paid social, search and retail media.',
            [ 'Defining global digital media strategy and activation frameworks.', 'Coordinating always-on and campaign-based initiatives across 74 countries.', 'Developing media partnerships and Joint Business Plans with global platform partners.', 'Coordinating international media operations and biddable capabilities.', 'Improving media performance, governance and operational efficiency.', 'Supporting cross-market alignment and media transformation initiatives.' ] ],
        [ '2017 — 2025', 'Global Data Driven Marketing Manager', 'SEAT & CUPRA · Martorell, Barcelona', 'Led the data-driven marketing transformation of one of Europe\'s leading automotive groups.',
            [ 'Defined and deployed Marketing & Advertising Technology capabilities.', 'Built first-party data and audience activation strategies across international markets.', 'Led CDP and data-driven marketing initiatives.', 'Introduced Marketing Mix Modelling for media investment planning.', 'Developed marketing measurement frameworks.', 'Automated campaign performance dashboards and reporting.', 'Coordinated data, technology and analytics initiatives with VW Group.', 'Promoted data adoption and collaboration between marketing, technology and media teams.' ] ],
        [ '2016 — 2017', 'Digital Analytics & SEO Lead', 'RocaSalvatella · Sant Cugat del Vallès', 'Led digital analytics and SEO strategy for a consultancy specialising in digital business transformation. Selected clients: FC Barcelona, La Caixa (imaginBank), Enrique Tomás, Codorníu and ARAG.',
            [ 'Managed digital analytics and SEO projects.', 'Implemented measurement frameworks.', 'Developed automated reporting and dashboards.', 'Managed client relationships and digital consultancy projects.' ] ],
        [ '2007 — 2016', 'Online Marketing Specialist', 'La Salle Campus Barcelona · Barcelona', 'Developed and managed digital marketing initiatives for an international university specialising in engineering and business education.',
            [ 'Digital marketing strategy.', 'SEO and SEM.', 'eCommerce development and management.', 'Email marketing.', 'Website strategy and management.', 'Digital acquisition and performance optimisation.', 'Web development and digital project coordination.' ] ],
    ];
}

function al_events() {
    return [ // campo ACF de la foto, nombre
        [ 'speaking_photo_1', 'MRT CUPRA 2025' ],
        [ 'speaking_photo_2', 'Think Digital Summit 2025' ],
        [ 'speaking_photo_5', 'Programmatic Morning MarTech 2025' ],
        [ 'speaking_photo_4', 'Digital Masters by PHD 2023' ],
    ];
}

function al_services() {
    return [
        [ 'Digital Strategy & Transformation', 'Strategy · Digital Marketing · Transformation', 'Helping organisations understand their digital capabilities, identify opportunities and develop strategies that support their business objectives.',
            [ 'Digital marketing strategy', 'Digital transformation roadmaps', 'Marketing and media strategy', 'Digital ecosystem assessment', 'Performance frameworks', 'Technology and platform strategy', 'AI integration into business processes' ] ],
        [ 'eCommerce Strategy & Growth', 'eCommerce · Shopify · WooCommerce · Growth', 'Supporting businesses in building, improving and scaling their digital commerce operations.',
            [ 'Shopify and WooCommerce projects', 'eCommerce architecture and strategy', 'Conversion optimisation', 'Digital acquisition', 'Analytics and measurement', 'Marketing automation', 'Customer experience', 'Growth strategies' ] ],
        [ 'MarTech, AI & Automation', 'Marketing Technology · AI · Automation', 'Identifying and implementing technology solutions that improve marketing operations, connect platforms and make businesses more efficient.',
            [ 'Marketing technology ecosystems', 'Platform integration', 'Data and analytics solutions', 'AI-powered workflows', 'Process automation', 'AI agents and business applications', 'Digital productivity' ] ],
    ];
}
