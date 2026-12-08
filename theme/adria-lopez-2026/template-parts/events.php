<div class="al-events">
  <?php foreach ( al_events() as $e ) : $src = al_image( $e[0] ); if ( ! $src ) { continue; } ?>
    <figure>
      <img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( 'Adrià López at ' . $e[1] ); ?>" loading="lazy" />
      <figcaption><?php echo esc_html( $e[1] ); ?></figcaption>
    </figure>
  <?php endforeach; ?>
</div>
