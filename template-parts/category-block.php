<?php
$category = $args['category'];
$title = $args['title'];
$description = $args['description'] ?? '';

if ($category === 'policiaca' || $category === 'entretenimiento') {
  $posts_per_page = 6;
  $col_class = 'col-md-4';
} else {
  $posts_per_page = 4;
  $col_class = 'col-md-6';
}

$args_query = array(
  'category_name' => $category,
  'posts_per_page' => $posts_per_page
);

$query = new WP_Query($args_query);

if ($query->have_posts()) :
?>

<div class="container my-5 category-block">

  <!-- HEADER -->
  <div class="category-header d-flex justify-content-between align-items-center mb-3">
    
    <div>
      <h3 class="category-title"><?php echo $title; ?></h3>

      <?php if ($description): ?>
        <p class="category-description">
          <?php echo $description; ?>
        </p>
      <?php endif; ?>
    </div>

    <?php
    $cat = get_category_by_slug($category);
    if ($cat) :
    ?>
      <a href="<?php echo get_category_link($cat->term_id); ?>" class="btn-ver-mas">
        Ver más
      </a>
    <?php endif; ?>

  </div>

  <div class="row">

    <?php while ($query->have_posts()) : $query->the_post(); ?>

      <div class="<?php echo $col_class; ?> mb-4">
        <a href="<?php the_permalink(); ?>" class="category-link">

          <div class="category-card">

            <?php if (has_post_thumbnail()) : ?>
              <div class="category-img">
                <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="">
              </div>
            <?php endif; ?>

            <div class="category-content">

              <!-- FECHA -->
              <span class="category-date">
                <?php echo get_the_date(); ?>
              </span>

              <!-- TÍTULO -->
              <h5 class="category-post-title">
                <?php the_title(); ?>
              </h5>

              <!-- EXTRACTO -->
              <p class="category-excerpt">
                <?php echo wp_trim_words(get_the_excerpt(), 30); ?>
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