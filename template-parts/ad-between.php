<?php
$query = new WP_Query(array(
  'post_type' => 'publicidad',
  'posts_per_page' => 1,
  'meta_query' => array(
    array(
      'key' => 'posicion',
      'value' => 'entre_bloques',
      'compare' => '='
    ),
    array(
      'key' => 'tipo',
      'value' => 'horizontal',
      'compare' => '='
    )
  )
));

if ($query->have_posts()) :
  while ($query->have_posts()) : $query->the_post();

    $link = get_field('link');
?>

<div class="container my-5 text-center">
  <a href="<?php echo esc_url($link); ?>" target="_blank">

    <?php if (has_post_thumbnail()) : ?>
      <img src="<?php the_post_thumbnail_url('full'); ?>" class="ad-horizontal">
    <?php endif; ?>

  </a>
</div>

<?php
  endwhile;
  wp_reset_postdata();
endif;
?>