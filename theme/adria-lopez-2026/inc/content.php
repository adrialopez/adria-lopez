<?php
/** Textos del briefing. Un solo sitio para portada y páginas. */

function al_pages() {
    return [
        'about' => [ 'nav' => al_t( 'About' ), 'title' => al_t( 'About Adrià López | Marketing, Data & Technology' ), 'desc' => al_t( 'Digital marketing since 2007: media, data, analytics, MarTech and eCommerce. Currently Global Digital Media Lead at SEAT & CUPRA.' ) ],
        'speaking-teaching' => [ 'nav' => al_t( 'Speaking & Teaching' ), 'title' => al_t( 'Speaking & Teaching | Adrià López' ), 'desc' => al_t( 'Conferences, industry events and postgraduate teaching on digital marketing, data and marketing analytics.' ) ],
        'consulting' => [ 'nav' => al_t( 'Projects' ), 'title' => al_t( 'Ecommerce & Digital Projects | Adrià López' ), 'desc' => al_t( 'Online stores, Odoo, Moodle, integrations and mobile apps: Shopify, WooCommerce and PrestaShop projects.' ) ],
        'contact' => [ 'nav' => al_t( 'Contact' ), 'title' => al_t( 'Contact | Adrià López' ), 'desc' => al_t( 'Strategic expertise, speaking, educational collaborations and digital projects. Get in touch.' ) ],
    ];
}

function al_expertise() {
    return [
        al_t( 'Marketing & Media Strategy' ) => al_t( 'Digital strategy and global media: programmatic, paid social, search and retail media.' ),
        al_t( 'Data-Driven Marketing' ) => al_t( 'First-party data, CDPs, audience activation and personalisation.' ),
        al_t( 'Analytics & Measurement' ) => al_t( 'GA4, attribution, Marketing Mix Modelling and dashboards.' ),
        al_t( 'MarTech, AI & Automation' ) => al_t( 'Platform integration, marketing automation and AI workflows.' ),
        al_t( 'eCommerce & Digital Growth' ) => al_t( 'Online stores, conversion and acquisition.' ),
    ];
}

function al_jobs() {
    return [
        [ '2025 — ' . al_t( 'Present' ), 'Global Digital Media Lead', 'SEAT & CUPRA · Martorell, Barcelona', al_t( 'Leading global digital media strategy across biddable channels, including programmatic, paid social, search and retail media.' ) ],
        [ '2017 — 2025', 'Global Data Driven Marketing Manager', 'SEAT & CUPRA · Martorell, Barcelona', al_t( 'Led the data-driven marketing transformation of one of Europe\'s leading automotive groups.' ) ],
        [ '2016 — 2017', 'Digital Analytics & SEO Lead', 'RocaSalvatella · Sant Cugat del Vallès', al_t( 'Led digital analytics and SEO strategy for a consultancy specialising in digital business transformation. Selected clients: FC Barcelona, La Caixa (imaginBank), Enrique Tomás, Codorníu and ARAG.' ) ],
        [ '2007 — 2016', 'Online Marketing Specialist', 'La Salle Campus Barcelona · Barcelona', al_t( 'Developed and managed digital marketing initiatives for an international university specialising in engineering and business education.' ) ],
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
        al_t( 'B2B and B2C stores' ) => al_t( 'Shopify, WooCommerce and PrestaShop, including migrations between platforms.' ),
        al_t( 'ERP & integrations' ) => al_t( 'Odoo and other ERPs, logistics, payments and bespoke development.' ),
        al_t( 'E-learning' ) => al_t( 'Moodle platforms: setup, upgrades and maintenance.' ),
        al_t( 'Mobile apps' ) => al_t( 'Your Shopify store on the App Store, with push notifications.' ),
        al_t( 'Growth' ) => al_t( 'SEO, email, automation and AI-generated content.' ),
    ];
}
