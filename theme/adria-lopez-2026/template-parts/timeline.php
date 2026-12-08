<div class="timeline">
  <?php foreach ( al_jobs() as $j ) : ?>
    <article class="timeline-item">
      <div class="timeline-date"><?php echo esc_html( $j[0] ); ?></div>
      <div class="timeline-content">
        <h3><?php echo esc_html( $j[1] ); ?></h3>
        <div class="company"><?php echo esc_html( $j[2] ); ?></div>
        <?php if ( ! empty( $args['full'] ) ) : ?>
          <p><?php echo esc_html( $j[3] ); ?></p>
          <?php al_list( $j[4], 'al-bullets' ); ?>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>
