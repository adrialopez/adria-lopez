<section id="projects">
  <div class="ck-in">
    <p class="section-label"><?php echo esc_html( al_t( 'Projects' ) ); ?></p>
    <h2 class="al-sec-h"><?php echo esc_html( al_t( 'Ecommerce & digital projects.' ) ); ?></h2>
    <p class="al-lead"><?php echo esc_html( al_t( 'Alongside my corporate career, I build online stores and the systems behind them.' ) ); ?></p>
    <?php al_rows( al_services() ); ?>
  </div>
  <div class="al-plat">
  <div class="ck-in">
    <p class="logos-label"><?php echo esc_html( al_t( 'Platforms' ) ); ?></p>
    <ul class="al-platforms">
      <?php foreach ( [ 'shopify' => 'Shopify', 'woocommerce' => 'WooCommerce', 'prestashop' => 'PrestaShop', 'odoo' => 'Odoo', 'moodle' => 'Moodle' ] as $file => $name ) : ?>
        <li<?php echo in_array( $file, [ 'odoo', 'woocommerce' ], true ) ? ' class="is-wordmark"' : ''; ?>><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/p-' . $file . '.svg' ); ?>" alt="" width="32" height="32" loading="lazy" /><span><?php echo esc_html( $name ); ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
</section>
