<?php

// ==========================
// CONFIGURACIÓN DEL TEMA
// ==========================
function entorno_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus(array(
        'menu-principal' => 'Menú Principal',
        'menu-footer'    => 'Menú Footer'
    ));
}
add_action('after_setup_theme', 'entorno_setup');


// ==========================
// CARGA DE ESTILOS
// ==========================
function entorno_scripts() {
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css');
    wp_enqueue_style('style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'entorno_scripts');


// ==========================
// CPT: PUBLICIDAD
// ==========================
function crear_cpt_publicidad() {
    register_post_type('publicidad', array(
        'labels' => array(
            'name' => 'Publicidad',
            'singular_name' => 'Publicidad',
            'add_new' => 'Agregar anuncio',
            'add_new_item' => 'Nuevo anuncio',
            'edit_item' => 'Editar anuncio'
        ),
        'public' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-megaphone',
        'supports' => array('title', 'thumbnail')
    ));
}
add_action('init', 'crear_cpt_publicidad');


// ==========================
// CONTADOR DE VISTAS
// ==========================
function set_post_views($postID) {
    $key = 'post_views';
    $count = get_post_meta($postID, $key, true);

    if ($count == '') {
        add_post_meta($postID, $key, '0');
    } else {
        $count++;
        update_post_meta($postID, $key, $count);
    }
}

function get_post_views($postID) {
    $count = get_post_meta($postID, 'post_views', true);
    return $count ? $count : "0";
}


// ==========================
// CUSTOMIZER (HEADER + FOOTER)
// ==========================
function entorno_customize($wp_customize) {

    // ===== HEADER =====
    $wp_customize->add_section('entorno_header', array(
        'title' => 'Header',
        'priority' => 30,
    ));

    // Imagen
    $wp_customize->add_setting('header_bg');
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'header_bg_control',
        array(
            'label' => 'Imagen del Header',
            'section' => 'entorno_header',
            'settings' => 'header_bg',
        )
    ));

    // Redes
    $wp_customize->add_setting('facebook_url');
    $wp_customize->add_control('facebook_url', array(
        'label' => 'Facebook URL',
        'section' => 'entorno_header',
        'type' => 'text',
    ));

    $wp_customize->add_setting('instagram_url');
    $wp_customize->add_control('instagram_url', array(
        'label' => 'Instagram URL',
        'section' => 'entorno_header',
        'type' => 'text',
    ));

    $wp_customize->add_setting('tiktok_url');
    $wp_customize->add_control('tiktok_url', array(
        'label' => 'TikTok URL',
        'section' => 'entorno_header',
        'type' => 'text',
    ));

    $wp_customize->add_setting('header_slogan');
    $wp_customize->add_control('header_slogan', array(
        'label' => 'Slogan',
        'section' => 'entorno_header',
        'type' => 'text',
    ));


    // ===== FOOTER =====
    $wp_customize->add_section('footer_section', array(
        'title' => 'Footer',
        'priority' => 40,
    ));

    // Descripción
    $wp_customize->add_setting('footer_desc');
    $wp_customize->add_control('footer_desc', array(
        'label' => 'Descripción',
        'section' => 'footer_section',
        'type' => 'textarea',
    ));

    // Dirección
    $wp_customize->add_setting('footer_direccion');
    $wp_customize->add_control('footer_direccion', array(
        'label' => 'Dirección',
        'section' => 'footer_section',
        'type' => 'text',
    ));

    // Email
    $wp_customize->add_setting('footer_email');
    $wp_customize->add_control('footer_email', array(
        'label' => 'Email',
        'section' => 'footer_section',
        'type' => 'text',
    ));

    // Teléfono
    $wp_customize->add_setting('footer_telefono');
    $wp_customize->add_control('footer_telefono', array(
        'label' => 'Teléfono',
        'section' => 'footer_section',
        'type' => 'text',
    ));
}
add_action('customize_register', 'entorno_customize');