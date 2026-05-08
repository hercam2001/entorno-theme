<?php
$args = array(
  'category__not_in' => array(get_cat_ID('Destacado')),
  'posts_per_page' => 6
);

$query = new WP_Query($args);

if ($query->have_posts()) :
?>

<div class="container my-5">

  <div class="row">

    <?php while ($query->have_posts()) : $query->the_post(); ?>

      <div class="col-md-4 mb-4">
        <a href="<?php the_permalink(); ?>">
          <div class="card h-100">

            <?php if (has_post_thumbnail()) : ?>
              <img src="<?php the_post_thumbnail_url('medium'); ?>" class="card-img-top">
            <?php endif; ?>

            <div class="card-body">
              <h5><?php the_title(); ?></h5>
              <!-- FECHA -->
              <small class="text-muted d-block">
                <?php echo get_the_date(); ?>
              </small>

              <!-- EXTRACTO -->
              <p class="card-text">
                <?php echo wp_trim_words(get_the_excerpt(), 12); ?>
              </p>
            </div>

          </div>
        </a>
      </div>

    <?php endwhile; ?>

  </div>
</div>

<?php
wp_reset_postdata();
endif;
?>