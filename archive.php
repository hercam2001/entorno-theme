<?php get_header(); ?>

<div class="container my-5">

  <h1 class="mb-4"><?php single_cat_title(); ?></h1>

  <div class="row">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

      <div class="col-md-4 mb-4">
        <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">

          <div class="card h-100">

            <?php if (has_post_thumbnail()) : ?>
              <img src="<?php the_post_thumbnail_url('medium'); ?>" class="card-img-top">
            <?php endif; ?>

            <div class="card-body">

              <h5><?php the_title(); ?></h5>

              <small class="text-muted"><?php echo get_the_date(); ?></small>

              <p class="card-text">
                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
              </p>

              <small class="text-primary"><?php the_category(', '); ?></small>

            </div>

          </div>

        </a>
      </div>

    <?php endwhile; endif; ?>

  </div>

<nav class="mt-4">
  <ul class="pagination justify-content-center">

    <?php
    $links = paginate_links(array(
      'type'      => 'array',
      'prev_text' => '←',
      'next_text' => '→'
    ));

    if ($links) {
      foreach ($links as $link) {

        // Detectar activo
        $active = strpos($link, 'current') !== false ? 'active' : '';

        echo "<li class='page-item $active'>";
        echo str_replace('page-numbers', 'page-link', $link);
        echo "</li>";
      }
    }
    ?>

  </ul>
</nav>

</div>

<?php get_footer(); ?>