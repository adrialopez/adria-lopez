<section id="speaking" class="al-alt">
  <div class="ck-in">
    <p class="section-label"><?php echo esc_html( al_t( 'Speaking & Events' ) ); ?></p>
    <h2 class="al-sec-h"><?php echo esc_html( al_t( 'Sharing insights on the future of marketing.' ) ); ?></h2>
    <p class="al-lead"><?php echo esc_html( al_t( 'Sharing insights on data-driven marketing, digital media, technology and the intersection of advertising and innovation at industry events and conferences.' ) ); ?></p>
    <p class="al-lead"><?php echo esc_html( al_t( 'My experience working with international marketing teams and technology ecosystems provides a practical perspective on how organisations can adapt, innovate and improve their marketing capabilities.' ) ); ?></p>
    <?php $talks = [
    [ al_image( 'youtube_1_id' ) ?: 'y9lpdtZ4q8g', 'Think Digital Summit 2025' ],
    [ al_image( 'youtube_2_id' ) ?: 'vfdYca1hkRM', al_t( 'How SEAT designed a pioneering 360º privacy strategy' ) ],
]; ?>
    <?php get_template_part( 'template-parts/events' ); ?>
    <div class="talks-grid">
      <?php foreach ( $talks as $t ) : ?>
        <div class="talk-video"><iframe src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $t[0] ); ?>" title="<?php echo esc_attr( $t[1] ); ?>" allow="encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe><h3 class="talk-title"><?php echo esc_html( $t[1] ); ?></h3></div>
      <?php endforeach; ?>
    </div>
    <p><a class="ck-pill" href="#contact"><?php echo esc_html( al_t( 'Invite me to speak' ) ); ?></a></p>
    <div class="al-teaching" id="teaching">
    <p class="section-label"><?php echo esc_html( al_t( 'Teaching & Education' ) ); ?></p>
    <h3 class="al-sec-h al-sec-h--sm"><?php echo esc_html( al_t( 'Connecting the classroom to the real world of digital marketing.' ) ); ?></h3>
    <p class="al-lead"><?php echo esc_html( al_t( 'Since 2019, I have combined my professional career with teaching, helping the next generation of digital professionals understand how marketing, technology and data work in practice.' ) ); ?></p>
    <p class="al-lead"><?php echo esc_html( al_t( 'My approach is based on connecting academic knowledge with real business challenges, industry developments and practical applications.' ) ); ?></p>
    <?php get_template_part( 'template-parts/schools' );
    al_list( [ al_t( 'Digital marketing strategy' ), al_t( 'Data-driven marketing' ), al_t( 'AI applied to marketing' ), al_t( 'Marketing analytics' ), al_t( 'Digital media and performance' ), al_t( 'Marketing technology' ), al_t( 'Business analytics' ) ], 'al-chips' ); ?>
    <p><a class="ck-pill" href="#contact"><?php echo esc_html( al_t( 'Academic collaborations & teaching opportunities' ) ); ?></a></p>
</div>
  </div>
</section>
