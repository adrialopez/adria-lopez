<?php get_header();
al_head( 'Projects', 'Ecommerce & digital projects.', 'Alongside my corporate career, I build and grow online stores.' ); ?>
<section><div class="ck-in"><?php al_rows( al_services() ); ?></div></section>
<?php get_template_part( 'template-parts/cta' ); get_footer(); ?>
