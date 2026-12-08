<?php get_header();
$form = current( get_posts( [ 'post_type' => 'wpcf7_contact_form', 'title' => 'es' === al_lang() ? 'Contacto 2026' : 'Contact 2026', 'numberposts' => 1 ] ) )
     ?: current( get_posts( [ 'post_type' => 'wpcf7_contact_form', 'title' => 'Contact', 'numberposts' => 1 ] ) ); ?>
<section class="contact al-contact-page">
  <div class="ck-in contact-grid">
    <div>
      <p class="section-label"><?php echo esc_html( al_t( 'Contact' ) ); ?></p>
      <h1><?php echo esc_html( al_t( 'Let\'s work together.' ) ); ?></h1>
      <p class="al-lead"><?php echo esc_html( al_t( 'Whether you\'re looking for strategic expertise, a speaker for your next event, an educational collaboration or support with a digital project, I\'d be happy to hear from you.' ) ); ?></p>
      <p class="al-lead"><?php echo esc_html( al_t( 'Let\'s connect and explore how we can work together.' ) ); ?></p>
      <div class="contact-links">
        <a href="mailto:<?php echo esc_attr( AL_EMAIL ); ?>"><?php echo esc_html( AL_EMAIL ); ?></a>
        <a href="<?php echo esc_url( AL_LINKEDIN ); ?>" target="_blank" rel="noopener">linkedin.com/in/adrialopezmolina</a>
        <a href="<?php echo esc_url( AL_X ); ?>" target="_blank" rel="noopener">X @adrial_BCN</a>
      </div>
    </div>
    <div>
      <?php if ( $form && shortcode_exists( 'contact-form-7' ) ) { echo do_shortcode( '[contact-form-7 id="' . $form->ID . '"]' ); } ?>
      <p class="al-legal"><?php echo esc_html( al_t( 'This site is protected by reCAPTCHA. Google' ) ); ?> <a href="https://policies.google.com/privacy"><?php echo esc_html( al_t( 'Privacy Policy' ) ); ?></a> <?php echo esc_html( al_t( 'and' ) ); ?> <a href="https://policies.google.com/terms"><?php echo esc_html( al_t( 'Terms of Service' ) ); ?></a> <?php echo esc_html( al_t( 'apply.' ) ); ?></p>
    </div>
  </div>
</section>
<?php get_footer(); ?>
