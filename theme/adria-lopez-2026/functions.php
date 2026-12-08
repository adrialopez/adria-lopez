<?php
define( 'AL_VERSION', '2.2.1' );
define( 'AL_EMAIL', 'hola@adria-lopez.com' );
define( 'AL_LINKEDIN', 'https://linkedin.com/in/adrialopezmolina/' );
define( 'AL_X', 'https://x.com/adrial_BCN' );

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
} );

add_action( 'wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    wp_enqueue_style( 'al-fonts', $uri . '/assets/css/fonts.css', [], AL_VERSION );
    wp_enqueue_style( 'al-theme', $uri . '/assets/css/theme.css', [ 'al-fonts' ], AL_VERSION );
    wp_enqueue_script( 'al-main', $uri . '/assets/js/main.js', [], AL_VERSION, true );
} );

require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/seo.php';
if ( function_exists( 'acf_add_local_field_group' ) ) {
    require_once get_template_directory() . '/inc/acf-fields.php';
}

// Crea las páginas del menú al activar el tema (no toca las que ya existan).
add_action( 'after_switch_theme', function () {
    foreach ( al_pages() as $slug => $p ) {
        if ( ! get_page_by_path( $slug ) ) {
            wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p['nav'] ] );
        }
    }
} );

/** Imagen editable (campo ACF de la portada). Devuelve '' si no hay. */
function al_image( $field ) {
    $v = function_exists( 'get_field' ) ? get_field( $field, (int) get_option( 'page_on_front' ) ) : '';
    if ( is_array( $v ) ) { return $v['url']; }
    if ( is_numeric( $v ) ) { return (string) wp_get_attachment_image_url( (int) $v, 'full' ); }
    return (string) $v;
}

/** Cabecera de página interior. */
function al_head( $label, $title, $lead = [] ) {
    echo '<header class="al-phead"><div class="ck-in"><p class="section-label">' . esc_html( $label ) . '</p><h1>' . esc_html( $title ) . '</h1>';
    foreach ( (array) $lead as $p ) { echo '<p class="al-lead">' . esc_html( $p ) . '</p>'; }
    echo '</div></header>';
}

function al_list( $items, $class = 'al-caps' ) {
    echo '<ul class="' . esc_attr( $class ) . '">';
    foreach ( $items as $i ) { echo '<li>' . esc_html( $i ) . '</li>'; }
    echo '</ul>';
}

/** Filas "título + una línea". */
function al_rows( $items ) {
    echo '<div class="al-rows">';
    foreach ( $items as $h => $p ) { echo '<article class="al-row"><h2>' . esc_html( $h ) . '</h2><p>' . esc_html( $p ) . '</p></article>'; }
    echo '</div>';
}

// Páginas retiradas al simplificar: todo vive en About.
add_action( 'template_redirect', function () {
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( in_array( $path, [ 'expertise', 'experience' ], true ) ) {
        wp_safe_redirect( home_url( '/about/' ), 301 );
        exit;
    }
} );

/** <img> con srcset a partir del campo ACF, para no servir el original en móvil. */
function al_img( $field, $attr ) {
    $v  = function_exists( 'get_field' ) ? get_field( $field, (int) get_option( 'page_on_front' ) ) : '';
    $id = is_array( $v ) ? (int) $v['ID'] : ( is_numeric( $v ) ? (int) $v : attachment_url_to_postid( (string) $v ) );
    if ( $id ) { return wp_get_attachment_image( $id, 'full', false, $attr ); }
    if ( ! al_image( $field ) ) { return ''; }
    $out = '<img src="' . esc_url( al_image( $field ) ) . '"';
    foreach ( $attr as $k => $val ) { $out .= ' ' . $k . '="' . esc_attr( $val ) . '"'; }
    return $out . '>';
}
