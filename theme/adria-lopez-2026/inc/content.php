<?php
/** Textos del briefing. Un solo sitio para portada y páginas. */

/** Secciones de la página única: ancla => etiqueta del menú. */
function al_nav() {
    return [
        'expertise' => al_t( 'Expertise' ),
        'about' => al_t( 'About' ),
        'projects' => al_t( 'Projects' ),
        'speaking' => al_t( 'Speaking & Teaching' ),
        'contact' => al_t( 'Contact' ),
    ];
}

/** Los tres pilares: título => [descripción, etiquetas]. */
function al_expertise() {
    return [
        al_t( 'Ecommerce' ) => [ al_t( 'Online stores that sell, for B2B and B2C.' ), [ al_t( 'Shopify, WooCommerce and PrestaShop' ), al_t( 'B2B and B2C in the same store' ), al_t( 'Migrations between platforms' ), al_t( 'ERP, logistics and payments' ), al_t( 'Conversion optimisation' ), al_t( 'Mobile apps for Shopify' ) ] ],
        al_t( 'Digital Marketing' ) => [ al_t( 'Strategy and media, from planning to results.' ), [ al_t( 'Digital marketing strategy' ), al_t( 'Global media: programmatic, paid social, search and retail media' ), al_t( 'Media agencies and governance' ), al_t( 'SEO and email marketing' ), al_t( 'Brand and performance' ) ] ],
        al_t( 'Data & AI' ) => [ al_t( 'Data, measurement and AI that make marketing work better.' ), [ al_t( 'First-party data and CDPs' ), al_t( 'Analytics, GA4 and attribution' ), al_t( 'Marketing Mix Modelling' ), al_t( 'Dashboards and automated reporting' ), al_t( 'MarTech integration and automation' ), al_t( 'Generative AI workflows and AI agents' ) ] ],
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
