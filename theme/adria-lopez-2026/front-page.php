<?php get_header(); ?>
<section class="ck-hero al-hero" aria-label="<?php echo esc_attr( al_t( 'Introduction' ) ); ?>">
  <?php echo al_img( 'hero_image', [ 'class' => 'ck-hero-photo', 'alt' => al_t( 'Adrià López speaking at an event' ), 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '(max-width: 900px) 160vw, 60vw' ] ); ?>
  <div class="ck-hero-tint" aria-hidden="true"></div>
  <div class="al-hero-foot ck-in">
    <p class="ck-mono al-eyebrow"><?php echo esc_html( al_t( 'Ecommerce · Digital Marketing · Data & AI' ) ); ?></p>
    <h1>Adrià <span>López.</span></h1>
    <div class="al-hero-bot">
    <p class="al-position"><?php echo esc_html( al_t( 'Ecommerce, Digital Marketing, Data & AI.' ) ); ?></p>
    <p class="al-intro"><?php echo esc_html( al_t( 'I help organisations grow online by connecting ecommerce, digital marketing, data and AI.' ) ); ?></p>
    </div>
    <div class="ck-cta">
      <a href="#contact" class="ck-pill ck-pill-solid"><?php echo esc_html( al_t( 'Get in touch' ) ); ?></a>
      <a href="#about" class="ck-pill"><?php echo esc_html( al_t( 'View experience' ) ); ?></a>
    </div>
  </div>
</section>

<section>
  <div class="ck-in al-split">
    <div>
      <p><?php echo esc_html( al_t( 'With 20+ years of experience, I combine strategic vision with hands-on expertise in ecommerce, digital marketing, global media, analytics and AI. I have led transformation initiatives, built data-driven marketing capabilities and managed projects across international markets.' ) ); ?></p>
      <p><?php echo esc_html( al_t( 'Currently leading global digital media initiatives at SEAT & CUPRA, while teaching, advising businesses and exploring new opportunities at the intersection of marketing and technology.' ) ); ?></p>
    </div>
    <div class="about-stats">
      <?php foreach ( [ '20+' => al_t( 'Years of experience' ), '10+' => al_t( 'Years in education marketing' ), '74' => al_t( 'Countries, SEAT network' ) ] as $n => $l ) : ?>
        <div><div class="stat-number"><?php echo esc_html( $n ); ?></div><div class="stat-label"><?php echo esc_html( $l ); ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="logos-strip">
  <div class="ck-in">
    <p class="logos-label"><?php echo esc_html( al_t( 'Companies & institutions' ) ); ?></p>
    <div class="logos-row">
      <?php foreach ( [ [ 'seat.svg', 'SEAT' ], [ 'cupra.svg', 'CUPRA' ], [ 'audi.svg', 'Audi', 'logo-item--wide' ], [ 'fcbarcelona.svg', 'FC Barcelona', 'logo-item--fcb' ], [ 'lasalle.png', 'La Salle Campus Barcelona', 'logo-item--wide' ], [ 'ivb.svg', 'IVB Wellness' ], [ 'fitstore.png', 'Fitstore', 'logo-item--wide' ], [ 'klok.svg', 'KLOK Longevity' ], [ 'educacion-familia.png', 'Educación para la Familia', 'logo-item--wide logo-item--pill' ], [ 'artehabitable.svg', 'Arte Habitable', 'logo-item--wide' ], [ 'logistix.png', 'Logistix', 'logo-item--wide' ], [ 'thinkingidea.png', 'Thinking Idea', 'logo-item--wide' ] ] as $l ) : ?>
        <div class="logo-item <?php echo esc_attr( $l[2] ?? '' ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/' . $l[0] ); ?>" alt="<?php echo esc_attr( $l[1] ); ?>" loading="lazy" /></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach ( [ 'expertise', 'about', 'projects', 'speaking', 'contact' ] as $sec ) { get_template_part( 'template-parts/sec-' . $sec ); }
get_footer(); ?>
