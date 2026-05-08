<footer class="site-footer">

  <div class="container text-center footer-main">

    <!-- LOGO -->
    <div class="footer-logo mb-4">
      <?php the_custom_logo(); ?>
    </div>

    <!-- FRASE / DESCRIPCIÓN -->
    <div class="footer-top-text mb-3">
      <p>
        <?php echo esc_html(get_theme_mod('footer_desc')); ?>
      </p>
    </div>

    <!-- MENÚ PRINCIPAL -->
    <div class="footer-nav mb-4">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'menu-footer',
        'container' => false,
        'menu_class' => 'footer-menu d-flex justify-content-center gap-4'
      ));
      ?>
    </div>

    <!-- REDES -->
    <div class="footer-social mb-4">

      <?php if (get_theme_mod('facebook_url')): ?>
        <a href="<?php echo esc_url(get_theme_mod('facebook_url')); ?>" target="_blank">
          <i class="bi bi-facebook"></i>
        </a>
      <?php endif; ?>

      <?php if (get_theme_mod('instagram_url')): ?>
        <a href="<?php echo esc_url(get_theme_mod('instagram_url')); ?>" target="_blank">
          <i class="bi bi-instagram"></i>
        </a>
      <?php endif; ?>

      <?php if (get_theme_mod('tiktok_url')): ?>
        <a href="<?php echo esc_url(get_theme_mod('tiktok_url')); ?>" target="_blank">
          <i class="bi bi-tiktok"></i>
        </a>
      <?php endif; ?>

    </div>

    <!-- LINKS LEGALES -->
    <div class="footer-legal mb-3">
      <a href="#">Términos y Condiciones</a>
      <span>|</span>
      <a href="#">Política de Privacidad</a>
      <span>|</span>
      <a href="#">Aviso Legal</a>
    </div>

    <!-- COPYRIGHT -->
    <div class="footer-copy">
      <p>
        © <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Todos los derechos reservados.
      </p>
    </div>

  </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>