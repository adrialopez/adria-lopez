<?php get_header(); ?>
<div class="page-content" style="padding-top:140px"><?php while ( have_posts() ) : the_post(); ?><h1><?php the_title(); ?></h1><?php the_content(); endwhile; ?></div>
<?php get_footer(); ?>
