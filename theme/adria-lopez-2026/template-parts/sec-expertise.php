<section id="expertise">
  <div class="ck-in">
    <p class="section-label"><?php echo esc_html( al_t( 'Expertise' ) ); ?></p>
    <h2 class="al-sec-h"><?php echo esc_html( al_t( 'Ecommerce, digital marketing and data & AI.' ) ); ?></h2>
    <div class="al-pillars">
      <?php $n = 0; foreach ( al_expertise() as $title => $p ) : $n++; ?>
        <article class="al-pillar">
          <span class="al-pillar-n"><?php echo esc_html( sprintf( '%02d', $n ) ); ?></span>
          <h3><?php echo esc_html( $title ); ?></h3>
          <p><?php echo esc_html( $p[0] ); ?></p>
          <?php al_list( $p[1], 'al-pill-list' ); ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
