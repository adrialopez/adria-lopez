<?php
/** Dos idiomas sin plugins: inglés en la raíz, castellano bajo /es/ con las mismas plantillas. */

function al_lang() {
    return 'es' === get_query_var( 'al_lang' ) ? 'es' : 'en';
}

/** Texto en el idioma actual; la clave es el texto en inglés. */
function al_t( $s ) {
    static $es = null;
    if ( 'es' !== al_lang() ) { return $s; }
    if ( null === $es ) { $es = require __DIR__ . '/es.php'; }
    return $es[ $s ] ?? $s;
}

function al_url( $anchor = '', $lang = null ) {
    $lang = $lang ?: al_lang();
    return esc_url( home_url( 'es' === $lang ? '/es/' : '/' ) . ( $anchor ? '#' . $anchor : '' ) );
}

/** Enlace a una sección: ancla simple en la portada, URL completa en el resto. */
function al_anchor( $anchor ) {
    return is_front_page() ? '#' . $anchor : al_url( $anchor );
}

function al_current() {
    return is_front_page() ? '' : null;
}

add_filter( 'query_vars', function ( $v ) { $v[] = 'al_lang'; return $v; } );

add_action( 'init', function () {
    add_rewrite_rule( '^es/?$', 'index.php?page_id=' . (int) get_option( 'page_on_front' ) . '&al_lang=es', 'top' );
    if ( get_option( 'al_rewrite' ) !== AL_VERSION ) {
        flush_rewrite_rules( false );
        update_option( 'al_rewrite', AL_VERSION );
    }
} );

// Las páginas sueltas de antes ya son secciones de la portada: redirigen con 301.
add_action( 'template_redirect', function () {
    static $map = [
        'about' => 'about', 'expertise' => 'expertise', 'experience' => 'about', 'consulting' => 'projects', 'speaking-teaching' => 'speaking', 'contact' => 'contact',
        'es/sobre-mi' => 'about', 'es/proyectos' => 'projects', 'es/ponencias-docencia' => 'speaking', 'es/contacto' => 'contact',
    ];
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( isset( $map[ $path ] ) ) {
        wp_redirect( al_url( $map[ $path ], 0 === strpos( $path, 'es/' ) ? 'es' : 'en' ), 301 );
        exit;
    }
} );

// WordPress redirigiría /es/... a la URL inglesa.
add_filter( 'redirect_canonical', function ( $url ) { return 'es' === al_lang() ? false : $url; } );
add_filter( 'get_canonical_url', function ( $url ) {
    $s = al_current();
    return ( null !== $s && 'es' === al_lang() ) ? al_url( $s ) : $url;
} );
add_filter( 'language_attributes', function ( $a ) { return is_admin() ? $a : 'lang="' . ( 'es' === al_lang() ? 'es-ES' : 'en' ) . '"'; } );

// Las URLs en castellano también en el sitemap.
add_action( 'init', function () {
    if ( ! class_exists( 'WP_Sitemaps_Provider' ) ) { return; }
    wp_register_sitemap_provider( 'es', new class extends WP_Sitemaps_Provider {
        public function __construct() { $this->name = 'es'; $this->object_type = 'es'; }
        public function get_url_list( $page_num, $object_subtype = '' ) {
            return [ [ 'loc' => al_url( '', 'es' ) ] ];
        }
        public function get_max_num_pages( $object_subtype = '' ) { return 1; }
    } );
}, 20 );
