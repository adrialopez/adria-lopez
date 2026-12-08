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
      <p>My experience combines several disciplines:</p>
      <?php foreach ( [
          'Marketing strategy' => 'Translating business objectives into digital marketing and media strategies, connecting brand and performance across channels and markets.',
          'Media & advertising' => 'Planning, activation, measurement and optimisation across digital channels, including programmatic, paid social, search and international media operations.',
          'Data & analytics' => 'Building measurement frameworks, first-party data strategies, CDPs, attribution models, Marketing Mix Modelling and performance dashboards.',
          'Technology & innovation' => 'Connecting MarTech platforms, developing automation solutions and incorporating AI into marketing processes and business operations.',
      ] as $h => $p ) : ?>
        <h2 class="al-h3"><?php echo esc_html( $h ); ?></h2><p><?php echo esc_html( $p ); ?></p>
      <?php endforeach; ?>
      <p>I enjoy working at the intersection of strategy and execution: understanding business challenges, identifying opportunities and turning them into solutions that teams can actually implement.</p>
      <p>Alongside my corporate career, I teach digital marketing and business analytics at postgraduate level, advise companies on digital projects and explore new ways of applying technology to business.</p>
      <p class="al-personal">Outside my corporate and consulting work, I perform as CkBoo, my DJ project. Music has been another long-standing passion, allowing me to explore creativity, connect with people and bring a different perspective to my professional life. <a href="https://ckboo.es/">ckboo.es</a></p>
    </div>
  </div>
</section>
<?php get_template_part( 'template-parts/cta' ); get_footer(); ?>
