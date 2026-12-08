<?php get_header();
al_head( al_t( 'Projects' ), al_t( 'Ecommerce & digital projects.' ), al_t( 'Alongside my corporate career, I build online stores and the systems behind them.' ) ); ?>
<section><div class="ck-in"><?php al_rows( al_services() ); ?></div></section>
<section class="logos-strip">
  <div class="ck-in">
    <p class="logos-label"><?php echo esc_html( al_t( 'Platforms' ) ); ?></p>
    <ul class="al-platforms">
      <?php foreach ( [ 'shopify' => 'Shopify', 'woocommerce' => 'WooCommerce', 'prestashop' => 'PrestaShop', 'odoo' => 'Odoo', 'moodle' => 'Moodle' ] as $file => $name ) : ?>
        <li<?php echo in_array( $file, [ 'odoo', 'woocommerce' ], true ) ? ' class="is-wordmark"' : ''; ?>><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/p-' . $file . '.svg' ); ?>" alt="" width="32" height="32" loading="lazy" /><span><?php echo esc_html( $name ); ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php get_template_part( 'template-parts/cta' ); get_footer(); ?>
