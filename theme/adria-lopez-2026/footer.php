</main>
<footer class="ck-footer">
  <div class="ck-in">
    <p class="al-footer-name">Adrià <span>López</span></p>
    <div class="al-footer-row">
      <span><?php echo esc_html( al_t( 'Digital Marketing · Data Strategy · Media · Barcelona' ) ); ?></span>
      <span class="al-footer-links">
        <a href="<?php echo esc_url( AL_LINKEDIN ); ?>" target="_blank" rel="noopener">LinkedIn</a>
        <a href="<?php echo esc_url( AL_X ); ?>" target="_blank" rel="noopener">X</a>
        <a href="https://ckboo.es/">DJ CkBoo</a>
      </span>
    </div>
    <p class="ck-footer-bottom ck-footer-legal">
      &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> ·
      <a href="<?php echo esc_url( home_url( '/politica-privacidad/' ) ); ?>"><?php echo esc_html( al_t( 'Privacy' ) ); ?></a> ·
      <a href="<?php echo esc_url( home_url( '/politica-cookies/' ) ); ?>">Cookies</a> ·
      <a href="#" class="cky-banner-element"><?php echo esc_html( al_t( 'Cookie settings' ) ); ?></a>
    </p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
