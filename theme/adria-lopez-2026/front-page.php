<?php get_header(); $hero = al_image( 'hero_image' ); ?>
<section class="ck-hero al-hero" aria-label="Introduction">
  <?php if ( $hero ) : ?><img class="ck-hero-photo" src="<?php echo esc_url( $hero ); ?>" alt="Adrià López speaking at an event" fetchpriority="high" /><?php endif; ?>
  <div class="ck-hero-tint" aria-hidden="true"></div>
  <div class="al-hero-foot ck-in">
    <p class="ck-mono">Digital Marketing · Data Strategy · Media</p>
    <h1>Adrià <span>López.</span></h1>
    <p class="al-position">Digital Marketing, Media &amp; Data Strategy.</p>
    <p class="al-intro">I help organisations connect marketing strategy, media, data and technology to drive better business outcomes.</p>
    <div class="ck-cta">
      <a href="<?php echo al_url( 'contact' ); ?>" class="ck-pill ck-pill-solid">Get in touch</a>
      <a href="<?php echo al_url( 'experience' ); ?>" class="ck-pill">View experience</a>
    </div>
  </div>
</section>

<section>
  <div class="ck-in al-split">
    <div>
      <p>With 15+ years of experience, I combine strategic vision with hands-on expertise in digital marketing, global media operations, marketing analytics and technology. I have led transformation initiatives, built data-driven marketing capabilities and managed projects across international markets.</p>
      <p>Currently leading global digital media initiatives at SEAT &amp; CUPRA, while teaching, advising businesses and exploring new opportunities at the intersection of marketing and technology.</p>
    </div>
    <div class="about-stats">
      <?php foreach ( [ '15+' => 'Years in digital marketing', '10+' => 'Years in education marketing', '74' => 'Countries, SEAT network' ] as $n => $l ) : ?>
        <div><div class="stat-number"><?php echo esc_html( $n ); ?></div><div class="stat-label"><?php echo esc_html( $l ); ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="logos-strip">
  <div class="ck-in">
    <p class="logos-label">Companies &amp; institutions</p>
    <div class="logos-row">
      <?php foreach ( [ [ 'seat.svg', 'SEAT' ], [ 'cupra.svg', 'CUPRA' ], [ 'audi.svg', 'Audi', 'logo-item--wide' ], [ 'fcbarcelona.svg', 'FC Barcelona', 'logo-item--fcb' ], [ 'lasalle.png', 'La Salle Campus Barcelona', 'logo-item--wide' ], [ 'ivb.svg', 'IVB Wellness' ], [ 'fitstore.png', 'Fitstore', 'logo-item--wide' ], [ 'klok.svg', 'KLOK Longevity' ], [ 'educacion-familia.png', 'Educación para la Familia', 'logo-item--wide logo-item--pill' ], [ 'artehabitable.svg', 'Arte Habitable', 'logo-item--wide' ] ] as $l ) : ?>
        <div class="logo-item <?php echo esc_attr( $l[2] ?? '' ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/' . $l[0] ); ?>" alt="<?php echo esc_attr( $l[1] ); ?>" loading="lazy" /></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="al-alt">
  <div class="ck-in">
    <p class="section-label">Expertise</p>
    <h2>Where marketing, data and technology meet.</h2>
    <p class="al-lead">My work focuses on connecting business objectives with marketing strategy, media, data and technology. From global media operations and marketing transformation to analytics, eCommerce and AI, I combine different disciplines to identify opportunities and turn them into practical solutions.</p>
    <div class="al-cards">
      <?php foreach ( al_expertise() as $id => $e ) : ?>
        <a class="al-card" href="<?php echo al_url( 'expertise' ) . '#' . esc_attr( $id ); ?>"><h3><?php echo esc_html( $e[0] ); ?></h3><p><?php echo esc_html( $e[1] ); ?></p></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section>
  <div class="ck-in">
    <p class="section-label">Experience</p>
    <h2>From strategy to execution.</h2>
    <?php get_template_part( 'template-parts/timeline' ); ?>
    <p><a class="ck-pill" href="<?php echo al_url( 'experience' ); ?>">Full experience</a></p>
  </div>
</section>

<section class="al-alt">
  <div class="ck-in">
    <p class="section-label">Speaking &amp; Teaching</p>
    <h2>Sharing knowledge. Connecting industry and education.</h2>
    <p class="al-lead">Alongside my corporate career, I teach digital marketing, business analytics and marketing intelligence at postgraduate level. I also share insights on data-driven marketing, media and digital transformation through conferences and industry events.</p>
    <?php get_template_part( 'template-parts/events' ); get_template_part( 'template-parts/schools' ); ?>
    <p><a class="ck-pill" href="<?php echo al_url( 'speaking-teaching' ); ?>">Speaking &amp; teaching</a></p>
  </div>
</section>

<section>
  <div class="ck-in">
    <p class="section-label">Consulting</p>
    <h2>Beyond corporate marketing.</h2>
    <p class="al-lead">I also work with businesses and organisations on digital strategy, eCommerce, marketing technology and digital transformation projects — combining strategic thinking with practical implementation.</p>
    <p><a class="ck-pill" href="<?php echo al_url( 'consulting' ); ?>">Explore consulting &amp; projects</a></p>
  </div>
</section>
<?php get_template_part( 'template-parts/cta' ); get_footer(); ?>
