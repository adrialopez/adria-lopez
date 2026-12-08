<?php
/** Textos del briefing. Un solo sitio para portada y páginas. */

function al_pages() {
    return [
        'about' => [ 'nav' => 'About', 'title' => 'About Adrià López | Marketing, Data & Technology', 'desc' => 'Digital marketing since 2007: media, data, analytics, MarTech and eCommerce. Currently Global Digital Media Lead at SEAT & CUPRA.' ],
        'speaking-teaching' => [ 'nav' => 'Speaking & Teaching', 'title' => 'Speaking & Teaching | Adrià López', 'desc' => 'Conferences, industry events and postgraduate teaching on digital marketing, data and marketing analytics.' ],
        'consulting' => [ 'nav' => 'Projects', 'title' => 'Ecommerce & Digital Projects | Adrià López', 'desc' => 'Online stores for B2B and B2C, integrations, mobile apps and growth: Shopify, WooCommerce and PrestaShop.' ],
        'contact' => [ 'nav' => 'Contact', 'title' => 'Contact | Adrià López', 'desc' => 'Strategic expertise, speaking, educational collaborations and digital projects. Get in touch.' ],
    ];
}

function al_expertise() {
    return [
        'Marketing & Media Strategy' => 'Digital strategy and global media: programmatic, paid social, search and retail media.',
        'Data-Driven Marketing' => 'First-party data, CDPs, audience activation and personalisation.',
        'Analytics & Measurement' => 'GA4, attribution, Marketing Mix Modelling and dashboards.',
        'MarTech, AI & Automation' => 'Platform integration, marketing automation and AI workflows.',
        'eCommerce & Digital Growth' => 'Online stores, conversion and acquisition.',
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
        'B2B and B2C stores' => 'Shopify, WooCommerce and PrestaShop, including migrations between platforms.',
        'Integrations & custom development' => 'ERP, logistics, payments and bespoke apps.',
        'Mobile apps' => 'Your Shopify store on the App Store, with push notifications.',
        'Growth' => 'SEO, email, automation and AI-generated content.',
    ];
}
