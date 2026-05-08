<h1 class="sidebar-title">Espacios Publicitarios</h1>

<p class="sidebar-description">
Promociona tu marca, negocio o servicio con presencia estratégica dentro de nuestro contenido digital. 
Estos espacios están diseñados para ofrecer visibilidad efectiva ante una audiencia local en constante crecimiento, 
con formatos adaptables y ubicaciones clave dentro del sitio.
</p>

<?php
$query = new WP_Query(array(
  'post_type' => 'publicidad',
  'posts_per_page' => 5,
  'meta_query' => array(
    array(
      'key' => 'posicion',
      'value' => 'sidebar',
      'compare' => '='
    )
  )
));

if ($query->have_posts()) :
  while ($query->have_posts()) : $query->the_post();

    $link = get_field('link');
    $imagen = get_field('imagen');

    // Detectar si ACF devuelve array o URL
    if (is_array($imagen)) {
      $imagen_url = $imagen['url'];
    } else {
      $imagen_url = $imagen;
    }
?>

<br>
<hr> 
<br>

<div class="mb-4 text-center">

  <?php if ($imagen_url): ?>
    
    <a href="<?php echo esc_url($link ? $link : '#'); ?>" target="_blank">
      <img src="<?php echo esc_url($imagen_url); ?>" style="width:100%;">
    </a>

  <?php else: ?>
    
    <p>Sin imagen</p>

  <?php endif; ?>

</div>

<?php
  endwhile;
  wp_reset_postdata();
endif;
?>

