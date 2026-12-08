<?php
/** Dos idiomas sin plugins: inglés en la raíz, castellano bajo /es/ con las mismas plantillas. */

function al_slugs_es() {
    return [ '' => 'es', 'about' => 'es/sobre-mi', 'speaking-teaching' => 'es/ponencias-docencia', 'consulting' => 'es/proyectos', 'contact' => 'es/contacto' ];
}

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

function al_url( $slug = '', $lang = null ) {
    $lang = $lang ?: al_lang();
    $path = 'es' === $lang ? al_slugs_es()[ $slug ] : $slug;
    return esc_url( home_url( $path ? '/' . $path . '/' : '/' ) );
}

/** Slug (inglés) de la página actual: '' portada, null si no es una de las del menú. */
function al_current() {
    if ( is_front_page() ) { return ''; }
    if ( ! is_page() ) { return null; }
    $slug = get_post_field( 'post_name', get_queried_object_id() );
    return isset( al_slugs_es()[ $slug ] ) ? $slug : null;
}

add_filter( 'query_vars', function ( $v ) { $v[] = 'al_lang'; return $v; } );

add_action( 'init', function () {
    $front = (int) get_option( 'page_on_front' );
    foreach ( al_slugs_es() as $slug => $path ) {
        $q = $slug ? 'pagename=' . $slug : 'page_id=' . $front;
        add_rewrite_rule( '^' . $path . '/?$', 'index.php?' . $q . '&al_lang=es', 'top' );
    }
    if ( get_option( 'al_rewrite' ) !== AL_VERSION ) {
        flush_rewrite_rules( false );
        update_option( 'al_rewrite', AL_VERSION );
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
            return array_map( function ( $s ) { return [ 'loc' => al_url( $s, 'es' ) ]; }, array_keys( al_slugs_es() ) );
        }
        public function get_max_num_pages( $object_subtype = '' ) { return 1; }
    } );
}, 20 );
