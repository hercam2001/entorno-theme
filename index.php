<?php get_header(); ?>


<?php get_template_part('template-parts/intro-block'); ?>


<!-- HERO FULL WIDTH -->
<?php get_template_part('template-parts/hero'); ?>

<div class="container my-5"><hr></div>

<!-- BLOQUE CON SIDEBAR -->
<div class="container my-5">
  <div class="row">

    <!-- CONTENIDO -->
    <div class="col-lg-8">

      <?php get_template_part('template-parts/ad-horizontal'); ?>

      <?php get_template_part('template-parts/section-latest'); ?>

      <?php get_template_part('template-parts/latest'); ?>

      <?php get_template_part('template-parts/section-categories'); ?>

      <?php
      get_template_part('template-parts/category-block', null, array(
        'category' => 'politica',
        'title' => 'Política',
        'description' => 'Cobertura de hechos delictivos, seguridad y reportes ciudadanos en Tizayuca.'
      ));
      ?>

      <?php get_template_part('template-parts/ad-between'); ?>

    </div>

    <!-- SIDEBAR -->
    <div class="col-lg-4 d-none d-lg-block sidebar-sticky">
      <?php get_template_part('template-parts/sidebar-ads'); ?>
    </div>

  </div>
</div>

<!-- BLOQUE FULL WIDTH (SIN SIDEBAR) -->
<div class="container my-5">


  <?php
  get_template_part('template-parts/category-block', null, array(
    'category' => 'policiaca',
    'title' => 'Seguridad',
    'description' => 'Cobertura de hechos delictivos, seguridad y reportes ciudadanos en Tizayuca.'
  ));

  get_template_part('template-parts/category-block', null, array(
    'category' => 'entretenimiento',
    'title' => 'Entretenimiento',
    'description' => 'Cobertura de hechos delictivos, seguridad y reportes ciudadanos en Tizayuca.'
  ));
  ?>

</div>

<?php get_footer(); ?>