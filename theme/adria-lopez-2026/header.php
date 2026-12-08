<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ck-skip" href="#main"><?php echo esc_html( al_t( 'Skip to content' ) ); ?></a>
<header class="ck-top" id="ck-top">
  <div class="ck-in ck-top-in">
    <a href="<?php echo al_url(); ?>" class="ck-logo al-logo">Adrià <span>López</span></a>
    <nav class="ck-nav" id="ck-nav" aria-label="<?php echo esc_attr( al_t( 'Main navigation' ) ); ?>">
      <a href="<?php echo al_url(); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php echo esc_html( al_t( 'Home' ) ); ?></a>
      <?php foreach ( al_pages() as $slug => $p ) : ?>
        <a href="<?php echo al_url( $slug ); ?>"<?php echo is_page( $slug ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $p['nav'] ); ?></a>
      <?php endforeach; ?>
    </nav>
    <?php $other = 'es' === al_lang() ? 'en' : 'es'; ?>
    <a class="al-lang" href="<?php echo al_url( (string) al_current(), $other ); ?>" hreflang="<?php echo esc_attr( $other ); ?>" lang="<?php echo esc_attr( $other ); ?>" aria-label="<?php echo 'es' === $other ? 'Ver en español' : 'View in English'; ?>"><?php echo esc_html( strtoupper( $other ) ); ?></a>
    <div class="al-toggle">
      <span aria-current="true">PRO</span>
      <a href="https://ckboo.es/" title="<?php echo esc_attr( al_t( 'DJ mode: CkBoo' ) ); ?>">CkBoo</a>
    </div>
    <button class="ck-burger" id="ck-burger" aria-label="<?php echo esc_attr( al_t( 'Open menu' ) ); ?>" aria-expanded="false" aria-controls="ck-nav" type="button"><span></span><span></span><span></span></button>
  </div>
</header>
<main id="main">
