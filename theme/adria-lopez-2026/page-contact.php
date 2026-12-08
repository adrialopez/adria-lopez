<?php get_header();
$form = current( get_posts( [ 'post_type' => 'wpcf7_contact_form', 'title' => 'Contact 2026', 'numberposts' => 1 ] ) )
     ?: current( get_posts( [ 'post_type' => 'wpcf7_contact_form', 'title' => 'Contact', 'numberposts' => 1 ] ) ); ?>
<section class="contact al-contact-page">
  <div class="ck-in contact-grid">
    <div>
      <p class="section-label">Contact</p>
      <h1>Let's work together.</h1>
      <p class="al-lead">Whether you're looking for strategic expertise, a speaker for your next event, an educational collaboration or support with a digital project, I'd be happy to hear from you.</p>
      <p class="al-lead">Let's connect and explore how we can work together.</p>
      <div class="contact-links">
        <a href="mailto:<?php echo esc_attr( AL_EMAIL ); ?>"><?php echo esc_html( AL_EMAIL ); ?></a>
        <a href="<?php echo esc_url( AL_LINKEDIN ); ?>" target="_blank" rel="noopener">linkedin.com/in/adrialopezmolina</a>
        <a href="<?php echo esc_url( AL_X ); ?>" target="_blank" rel="noopener">X @adrial_BCN</a>
      </div>
    </div>
    <div>
      <?php if ( $form && shortcode_exists( 'contact-form-7' ) ) { echo do_shortcode( '[contact-form-7 id="' . $form->ID . '"]' ); } ?>
      <p class="al-legal">This site is protected by reCAPTCHA. The Google <a href="https://policies.google.com/privacy">Privacy Policy</a> and <a href="https://policies.google.com/terms">Terms of Service</a> apply.</p>
    </div>
  </div>
</section>
<?php get_footer(); ?>
