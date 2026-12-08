<?php get_header();
al_head( 'Consulting & Independent Projects', 'Turning digital opportunities into business solutions.', [ 'Alongside my corporate career, I work with businesses, brands and organisations on digital projects, combining strategic thinking with hands-on experience.', 'From digital transformation and marketing technology to eCommerce and business growth, I help identify opportunities, define solutions and move projects forward.', 'The focus is not just on recommendations, but on making things happen.' ] ); ?>
<section>
  <div class="ck-in al-rows">
    <?php foreach ( al_services() as $s ) : ?>
      <article class="al-row">
        <div><h2><?php echo esc_html( $s[0] ); ?></h2><p class="ck-mono al-tags"><?php echo esc_html( $s[1] ); ?></p><p><?php echo esc_html( $s[2] ); ?></p></div>
        <?php al_list( $s[3] ); ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php get_template_part( 'template-parts/cta' ); get_footer(); ?>
