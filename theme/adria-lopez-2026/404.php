<?php get_header(); al_head( '404', al_t( 'This page doesn\'t exist.' ) ); ?>
<div class="page-content"><p><a href="<?php echo al_url(); ?>"><?php echo esc_html( al_t( 'Back home' ) ); ?></a></p></div>
<?php get_footer(); ?>
