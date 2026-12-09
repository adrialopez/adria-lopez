<section id="about" class="al-alt">
  <div class="ck-in">
    <p class="section-label"><?php echo esc_html( al_t( 'About me' ) ); ?></p>
    <h2 class="al-sec-h"><?php echo esc_html( al_t( 'Connecting marketing, data and technology to create business impact.' ) ); ?></h2>
    <?php $photo = al_img( 'about_image', [ 'alt' => al_t( 'Portrait of Adrià López' ), 'loading' => 'lazy', 'sizes' => '(max-width: 900px) 100vw, 40vw' ] ); ?>
    <div class="al-split al-split--photo">
      <?php if ( $photo ) : ?><div class="about-photo"><?php echo $photo; ?></div><?php endif; ?>
      <div class="al-prose">
      <p><?php echo esc_html( al_t( 'My career has evolved alongside digital marketing itself.' ) ); ?></p>
      <p><?php echo esc_html( al_t( 'I started in digital marketing in 2007 at La Salle Campus Barcelona, working across digital marketing, SEO, paid media, eCommerce and web development. This gave me a broad understanding of the digital ecosystem, from acquisition and conversion to technology and analytics.' ) ); ?></p>
      <p><?php echo esc_html( al_t( 'Over the years, I moved towards digital analytics, marketing intelligence and data-driven marketing, working with organisations such as FC Barcelona and leading transformation initiatives at SEAT & CUPRA.' ) ); ?></p>
      <p class="al-personal"><?php echo esc_html( al_t( 'Outside my corporate and consulting work, I perform as CkBoo, my DJ project. Music has been another long-standing passion, allowing me to explore creativity, connect with people and bring a different perspective to my professional life.' ) ); ?> <a href="https://ckboo.es/">ckboo.es</a></p>
    </div>
    </div>
    <h3 class="al-sec-h al-sec-h--sm"><?php echo esc_html( al_t( 'Building and transforming digital marketing capabilities.' ) ); ?></h3>
    <?php get_template_part( 'template-parts/timeline' ); ?>
  </div>
</section>
