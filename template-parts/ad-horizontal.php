<?php
$posicion = $args['posicion'] ?? 'home_top';

$query = new WP_Query(array(
  'post_type' => 'publicidad',
  'posts_per_page' => 1,
  'orderby' => 'date',
  'order' => 'DESC',
  'meta_query' => array(
    array(
      'key' => 'posicion',
      'value' => $posicion,
      'compare' => '=' // ✅ EXACTO
    ),
    array(
      'key' => 'tipo',
      'value' => 'horizontal',
      'compare' => '=' // ✅ EXACTO
    )
  )
));
?>

<div class="container my-4 text-center">

<?php if ($query->have_posts()) : ?>

  <?php while ($query->have_posts()) : $query->the_post(); ?>

    <?php $link = get_field('link'); ?>

    <a href="<?php echo esc_url($link ? $link : '#'); ?>" target="_blank">

      <?php if (has_post_thumbnail()) : ?>
        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" class="ad-horizontal" alt="Publicidad">
      <?php endif; ?>

    </a>

  <?php endwhile; ?>

  <?php wp_reset_postdata(); ?>

<?php endif; ?>

</div>