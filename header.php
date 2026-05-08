<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$bg = get_theme_mod('header_bg');
$facebook = get_theme_mod('facebook_url');
$instagram = get_theme_mod('instagram_url');
$tiktok = get_theme_mod('tiktok_url');
$slogan = get_theme_mod('header_slogan');
?>

<header class="custom-navbar"
style="background-image: url('<?php echo esc_url($bg ? $bg : get_template_directory_uri().'/assets/img/nav-bg.jpg'); ?>');">

  <div class="container text-center header-content">

    <!-- LOGO CENTRADO -->
    <div class="site-logo mb-3">
      <?php the_custom_logo(); ?>
    </div>

    <!-- REDES -->
    <div class="social-icons justify-content-center mb-3">

      <?php if ($facebook): ?>
        <a href="<?php echo esc_url($facebook); ?>" target="_blank">
          <i class="bi bi-facebook"></i>
        </a>
      <?php endif; ?>

      <?php if ($instagram): ?>
        <a href="<?php echo esc_url($instagram); ?>" target="_blank">
          <i class="bi bi-instagram"></i>
        </a>
      <?php endif; ?>

      <?php if ($tiktok): ?>
        <a href="<?php echo esc_url($tiktok); ?>" target="_blank">
          <i class="bi bi-tiktok"></i>
        </a>
      <?php endif; ?>

    </div>

    <!-- DOMINIO -->
    <p class="header-domain">
      entornonoticias.mx
    </p>

    <!-- LÍNEA -->
    <div class="header-divider"></div>

    <!-- TÍTULO PRINCIPAL -->
    <h1 class="header-title">
      Entorno Tizayuca
    </h1>

    <!-- SLOGAN -->
    <p class="header-text">
      <?php echo esc_html($slogan ? $slogan : ''); ?>
    </p>

  </div>

</header>