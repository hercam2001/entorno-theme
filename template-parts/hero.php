

<?php
$args = array(
  'category_name' => 'destacado',
  'posts_per_page' => 4
);

$query = new WP_Query($args);

if ($query->have_posts()) :
?>

<div class="container my-5">
  <h1 class="hero-heading">Lo más importante hoy</h1>
<p class="hero-subheading">
  Selección de las noticias clave para entender lo que está pasando ahora.
</p>

<hr>
  <div class="row g-4">

    <!-- PRINCIPAL -->
    <div class="col-lg-8">
      <?php $query->the_post(); ?>

      <a href="<?php the_permalink(); ?>" class="text-white text-decoration-none">
        <div class="hero-main" style="background-image: url('<?php the_post_thumbnail_url('large'); ?>');">
          
          <div class="hero-content">
            <h2><?php the_title(); ?></h2>
            <small><?php echo get_the_date(); ?></small>
            <p><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
          </div>

        </div>
      </a>
    </div>

    <!-- DERECHA (2 GRANDES) -->
    <div class="col-lg-4">
      <div class="row g-4">

        <?php
        $count = 0;
        while ($query->have_posts()) : $query->the_post();
          $count++;
          if ($count <= 2):
        ?>

        <div class="col-12">
          <a href="<?php the_permalink(); ?>" class="text-white text-decoration-none">
            <div class="hero-medium" style="background-image: url('<?php the_post_thumbnail_url('medium_large'); ?>');">

              <div class="hero-content">
                <h5><?php the_title(); ?></h5>
                <small><?php echo get_the_date(); ?></small>
              </div>

            </div>
          </a>
        </div>

        <?php endif; endwhile; ?>

      </div>
    </div>

    <!-- ABAJO FULL -->
    <?php
    if ($count >= 3):
      $query->rewind_posts();
      $i = 0;
      while ($query->have_posts()) : $query->the_post();
        $i++;
        if ($i == 4):
    ?>

    <div class="col-12">
      <a href="<?php the_permalink(); ?>" class="text-white text-decoration-none">
        <div class="hero-wide" style="background-image: url('<?php the_post_thumbnail_url('large'); ?>');">

          <div class="hero-content">
            <h4><?php the_title(); ?></h4>
            <small><?php echo get_the_date(); ?></small>
          </div>

        </div>
      </a>
    </div>

    <?php endif; endwhile; endif; ?>

  </div>
</div>

<?php
wp_reset_postdata();
endif;
?>