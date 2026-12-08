<?php get_header();
al_head( 'Expertise', 'A multidisciplinary approach to digital business.', 'I combine strategic marketing knowledge with data, media and technology expertise. My experience spans the full digital ecosystem, helping organisations build better marketing capabilities, improve performance and adapt to an increasingly data-driven environment.' ); ?>
<section>
  <div class="ck-in al-rows">
    <?php foreach ( al_expertise() as $id => $e ) : ?>
      <article class="al-row" id="<?php echo esc_attr( $id ); ?>">
        <div><h2><?php echo esc_html( $e[0] ); ?></h2><p><?php echo esc_html( $e[1] ); ?></p></div>
        <?php al_list( $e[2] ); ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php get_template_part( 'template-parts/cta' ); get_footer(); ?>
