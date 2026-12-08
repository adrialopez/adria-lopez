<div class="universities-grid">
  <?php foreach ( [
      [ 'nuclio.webp', 'Nuclio Digital School', al_t( 'Digital Marketing Master (EN) · Digital Traffic Management Master · Since 2020' ) ],
      [ 'il3.svg', 'IL3 — Institut de Formació Contínua', al_t( 'Universitat de Barcelona · Business Data Analytics & Marketing Intelligence · Since 2019' ) ],
  ] as $u ) : ?>
    <div class="university-card">
      <img class="uni-logo" src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/' . $u[0] ); ?>" alt="<?php echo esc_attr( $u[1] ); ?>" loading="lazy" />
      <div><h3 class="university-name"><?php echo esc_html( $u[1] ); ?></h3><div class="university-meta"><?php echo esc_html( $u[2] ); ?></div></div>
    </div>
  <?php endforeach; ?>
</div>
