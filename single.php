<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container my-5">

  <!-- HERO -->
  <?php if (has_post_thumbnail()) : ?>
    <div class="mb-4">
      <img src="<?php the_post_thumbnail_url('large'); ?>" class="img-fluid w-100 rounded">
    </div>
  <?php endif; ?>

  <!-- META -->
  <div class="mb-3">

    <h3 class="text-primary">
      <?php the_category(', '); ?>
    </h3>

    <small class="text-muted">
  <?php echo get_post_views(get_the_ID()); ?> vistas
</small>

    <h1 class="mt-2"><?php the_title(); ?></h1>

    <small class="text-muted d-block mb-3">
      <?php echo get_the_date(); ?>
    </small>

  </div>

  <!-- CONTENIDO -->
  <div class="post-content">
    <?php the_content(); ?>
    <?php set_post_views(get_the_ID()); ?>
    <?php
$categories = get_the_category();

if ($categories) {

  $category_ids = array();

  foreach ($categories as $cat) {
    $category_ids[] = $cat->term_id;
  }

  $related_query = new WP_Query(array(
    'category__in' => $category_ids,
    'post__not_in' => array(get_the_ID()),
    'posts_per_page' => 3
  ));

  if ($related_query->have_posts()) :
?>

<br>

<div class="mt-5">
  <h3>Noticias relacionadas</h3>

  <div class="row mt-3">

    <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>

      <div class="col-md-4 mb-4">
        <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">

          <div class="card h-100">

            <?php if (has_post_thumbnail()) : ?>
              <img src="<?php the_post_thumbnail_url('medium'); ?>" class="card-img-top">
            <?php endif; ?>

            <div class="card-body">
              <h6><?php the_title(); ?></h6>
            </div>

          </div>

        </a>
      </div>

    <?php endwhile; ?>

  </div>
</div>

<div class="mt-5 d-flex justify-content-between">

  <div>
    <?php previous_post_link('%link', '← Noticia anterior'); ?>
  </div>

  <div>
    <?php next_post_link('%link', 'Siguiente noticia →'); ?>
  </div>

</div>

<?php
  endif;
  wp_reset_postdata();
}
?>
  </div>

</div>

<?php endwhile; endif; ?>

<?php get_footer(); ?>