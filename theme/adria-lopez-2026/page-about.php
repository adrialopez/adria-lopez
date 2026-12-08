<?php get_header();
al_head( 'About me', 'Connecting marketing, data and technology to create business impact.' );
$photo = al_image( 'about_image' ); ?>
<section>
  <div class="ck-in al-split al-split--photo">
    <?php if ( $photo ) : ?><div class="about-photo"><img src="<?php echo esc_url( $photo ); ?>" alt="Portrait of Adrià López" /></div><?php endif; ?>
    <div class="al-prose">
      <p>My career has evolved alongside digital marketing itself.</p>
      <p>I started in digital marketing in 2007 at La Salle Campus Barcelona, working across digital marketing, SEO, paid media, eCommerce and web development. This gave me a broad understanding of the digital ecosystem, from acquisition and conversion to technology and analytics.</p>
      <p>Over the years, I moved towards digital analytics, marketing intelligence and data-driven marketing, working with organisations such as FC Barcelona and leading transformation initiatives at SEAT &amp; CUPRA.</p>
      <p class="al-personal">Outside my corporate and consulting work, I perform as CkBoo, my DJ project. Music has been another long-standing passion, allowing me to explore creativity, connect with people and bring a different perspective to my professional life. <a href="https://ckboo.es/">ckboo.es</a></p>
    </div>
  </div>
</section>
<section class="al-alt">
  <div class="ck-in">
    <p class="section-label">Expertise</p>
    <?php al_rows( al_expertise() ); ?>
  </div>
</section>
<section id="experience">
  <div class="ck-in">
    <p class="section-label">Experience</p>
    <?php get_template_part( 'template-parts/timeline' ); ?>
  </div>
</section>
<?php get_template_part( 'template-parts/cta' ); get_footer(); ?>
