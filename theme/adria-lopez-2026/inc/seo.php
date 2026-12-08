<?php
function al_meta() {
    if ( is_front_page() ) {
        return [ 'title' => 'Adrià López | Digital Marketing, Media & Data Strategy', 'desc' => 'Digital marketing professional with 15+ years of experience in global media, data-driven marketing, analytics, MarTech and digital transformation.' ];
    }
    return is_page() ? ( al_pages()[ get_post_field( 'post_name', get_queried_object_id() ) ] ?? null ) : null;
}

add_filter( 'pre_get_document_title', function ( $t ) {
    $m = al_meta();
    return $m ? $m['title'] : $t;
} );

add_action( 'wp_head', function () {
    $m = al_meta();
    if ( ! $m ) { return; }
    $url = is_front_page() ? home_url( '/' ) : get_permalink();
    $img = al_image( 'hero_image' );
    printf( '<meta name="description" content="%s">' . "\n", esc_attr( $m['desc'] ) );
    foreach ( [ 'og:type' => 'website', 'og:site_name' => 'Adrià López', 'og:title' => $m['title'], 'og:description' => $m['desc'], 'og:url' => $url, 'og:image' => $img ] as $k => $v ) {
        if ( $v ) { printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $k ), esc_attr( $v ) ); }
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    if ( is_front_page() ) {
        echo '<script type="application/ld+json">' . wp_json_encode( [
            '@context' => 'https://schema.org', '@type' => 'Person', 'name' => 'Adrià López', 'url' => home_url( '/' ), 'image' => $img,
            'jobTitle' => 'Global Digital Media Lead', 'worksFor' => [ '@type' => 'Organization', 'name' => 'SEAT & CUPRA' ],
            'knowsAbout' => array_column( array_values( al_expertise() ), 0 ),
            'sameAs' => [ AL_LINKEDIN, AL_X, 'https://ckboo.es/' ],
        ] ) . '</script>' . "\n";
    }
}, 5 );
