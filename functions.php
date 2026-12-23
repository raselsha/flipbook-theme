<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/indexnow.php';

function flipbook_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'automatic-feed-links' );
    add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor-style.css' ) );
}
add_action( 'after_setup_theme', 'flipbook_theme_setup' );

function flipbook_theme_assets() {
    $ver = wp_get_theme()->get( 'Version' );
    wp_enqueue_style( 'flipbook-fonts', get_template_directory_uri() . '/assets/css/fonts.css', array(), $ver );
    if ( flipbook_theme_is_phone_preview() ) {
        // Just the fonts: the phone preview page draws its own few styles
        // (template/phone-preview.php), and the plugin brings its own.
        return;
    }
    wp_enqueue_style( 'flipbook-main', get_template_directory_uri() . '/assets/css/main.css', array( 'flipbook-fonts' ), $ver );
    wp_enqueue_script( 'flipbook-main', get_template_directory_uri() . '/assets/js/main.js', array(), $ver, true );
    if ( is_front_page() ) {
        wp_enqueue_style( 'flipbook-tour', get_template_directory_uri() . '/assets/css/tour.css', array( 'flipbook-main' ), $ver );
        wp_enqueue_script( 'flipbook-tour', get_template_directory_uri() . '/assets/js/tour.js', array(), $ver, true );
        wp_enqueue_style( 'flipbook-features', get_template_directory_uri() . '/assets/css/features.css', array( 'flipbook-main' ), $ver );
        wp_enqueue_script( 'flipbook-features', get_template_directory_uri() . '/assets/js/features.js', array(), $ver, true );
    }
}
add_action( 'wp_enqueue_scripts', 'flipbook_theme_assets' );

/**
 * Favicon: the theme's own brand mark, overriding whatever Site Icon is set
 * in Settings → General. Filtering get_site_icon_url (rather than printing
 * separate <link> tags) keeps WP's own wp_site_icon() output and its
 * /favicon.ico redirect both pointing at these files.
 */
function flipbook_theme_site_icon_url( $url, $size ) {
    $base = get_template_directory_uri() . '/assets/img/';
    // ?ver busts the browser's long-lived favicon cache when the icon changes.
    $ver  = '?ver=' . rawurlencode( wp_get_theme()->get( 'Version' ) );
    if ( 180 === (int) $size ) {
        return $base . 'apple-touch-icon.png' . $ver;
    }
    if ( $size <= 32 ) {
        return $base . 'favicon-32.png' . $ver;
    }
    return ( $size <= 192 ? $base . 'favicon-192.png' : $base . 'favicon-270.png' ) . $ver;
}
add_filter( 'get_site_icon_url', 'flipbook_theme_site_icon_url', 10, 2 );

function flipbook_theme_svg_favicon() {
    printf( '<link rel="icon" href="%s" type="image/svg+xml" />' . "\n", esc_url( get_template_directory_uri() . '/assets/img/favicon.svg?ver=' . rawurlencode( wp_get_theme()->get( 'Version' ) ) ) );
}
add_action( 'wp_head', 'flipbook_theme_svg_favicon', 98 );

/**
 * front-page.php calls do_shortcode() directly (the hero's mock preview
 * links out to /demo/ pages, but the "Live flipbook" section embeds the
 * real shortcode inline) — that's a shortcode used outside any post's saved
 * post_content, which pdf-embed-viewer's own has_shortcode()-based
 * asset-loading check can't see ahead of time. That gap is handled on the
 * plugin's side (PDFEV\Enque_Style::late_frontend_style(), a wp_footer
 * fallback keyed off Shortcode::$shortcode_used), not here — nothing needs
 * enqueuing from the theme for it.
 */

/**
 * Customizer: container width. Everything else in main.css reads
 * var(--container) (see :root), so this is the whole control surface —
 * changing it changes every .u-container-based section at once.
 */
function flipbook_theme_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'flipbook_theme_layout', array(
        'title'    => __( 'Layout', 'flipbook-theme' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'flipbook_container_width', array(
        'default'           => 1240,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( 'flipbook_container_width', array(
        'type'        => 'number',
        'section'     => 'flipbook_theme_layout',
        'label'       => __( 'Container Width (px)', 'flipbook-theme' ),
        'description' => __( 'Max width of the page content — the hero, sections, and the Live flipbook window all share this.', 'flipbook-theme' ),
        'input_attrs' => array( 'min' => 720, 'max' => 1600, 'step' => 10 ),
    ) );
}
add_action( 'customize_register', 'flipbook_theme_customize_register' );

function flipbook_theme_customize_css() {
    $width = absint( get_theme_mod( 'flipbook_container_width', 1240 ) );
    if ( $width === 1240 ) {
        return;
    }
    printf( '<style>:root{--container:%dpx;}</style>' . "\n", $width );
}
add_action( 'wp_head', 'flipbook_theme_customize_css', 20 );

function flipbook_theme_customize_preview_js() {
    if ( ! is_customize_preview() ) {
        return;
    }
    wp_add_inline_script( 'customize-preview', "
        (function(){
            wp.customize('flipbook_container_width', function(value){
                value.bind(function(newval){
                    var id = 'flipbook-container-width-preview';
                    var el = document.getElementById(id);
                    if (!el) {
                        el = document.createElement('style');
                        el.id = id;
                        document.head.appendChild(el);
                    }
                    el.textContent = ':root{--container:' + newval + 'px;}';
                });
            });
        })();
    " );
}
add_action( 'customize_preview_init', 'flipbook_theme_customize_preview_js' );

/**
 * Hero backdrop: a 32px grid with cells and accent dots that twinkle
 * (ThriveDesk-style), drawn entirely with CSS (.hero-fx in main.css). The
 * positions are pseudo-random but seeded, so every page load renders the
 * same markup and full-page caching keeps working.
 */
function flipbook_theme_hero_fx() {
    $cell = 32;
    $cols = 52;   // 52 x 32 = 1664px wide box, centred on the hero
    mt_srand( 20261107 );
    $pick_cells = function ( $count, $rows_from, $rows_to ) use ( $cols, $cell ) {
        static $taken = array();
        $out = array();
        while ( count( $out ) < $count ) {
            $key = mt_rand( 0, $cols - 1 ) . ':' . mt_rand( $rows_from, $rows_to );
            if ( isset( $taken[ $key ] ) ) {
                continue;
            }
            $taken[ $key ] = true;
            list( $c, $r ) = explode( ':', $key );
            $out[] = sprintf( '<i style="--x:%dpx;--y:%dpx"></i>', $c * $cell, $r * $cell );
        }
        return implode( '', $out );
    };
    $grey   = $pick_cells( 26, 1, 23 );
    $accent = $pick_cells( 18, 1, 23 );
    $dots   = array();
    for ( $i = 0; $i < 44; $i++ ) {
        $dots[] = sprintf( '<i style="--x:%dpx;--y:%dpx"></i>', mt_rand( 0, 272 ) * 6, mt_rand( 2, 126 ) * 6 );
    }
    mt_srand(); // hand the generator back unseeded

    return '<div class="hero-fx" aria-hidden="true"><div class="hero-fx__box">'
        . '<div class="hero-fx__dither"><i></i></div>'
        . '<div class="hero-fx__tint"></div>'
        . '<div class="hero-fx__lines"></div>'
        . '<div class="hero-fx__cells hero-fx__cells--grey">' . $grey . '</div>'
        . '<div class="hero-fx__cells hero-fx__cells--accent">' . $accent . '</div>'
        . '<div class="hero-fx__dots">' . implode( '', $dots ) . '</div>'
        . '</div></div>';
}

/**
 * /demo/ only groups the demo pages (Flipbook, Ebook, Grid, …) and shows
 * nothing itself, yet outside links point at it (lieusoft.com's "Try the
 * live demo"). Send visitors on to the main 3D flipbook demo instead — the
 * same page the footer's "Live demo" link opens.
 */
add_action( 'template_redirect', function () {
    if ( ! is_page( 'demo' ) || wp_get_post_parent_id( get_queried_object_id() ) ) {
        return;
    }
    $flipbook_theme_demo = get_page_by_path( 'demo/flipbook' );
    if ( $flipbook_theme_demo ) {
        wp_safe_redirect( get_permalink( $flipbook_theme_demo ), 301 );
        exit;
    }
} );

/**
 * Phone preview. The home page's "On a phone" section (front-page.php) shows
 * a live flipbook in an iframe the size of a phone screen; this is the page
 * inside it: the home URL with ?phone-preview=1, drawn by
 * template/phone-preview.php. It holds one embed and nothing else.
 *
 * Inside the frame the viewport is phone-sized, so the plugin and its Pro
 * add-on behave exactly as on a real phone: single-page view, the tall
 * phone stage, the compact toolbar. Nothing is restyled to fake it.
 *
 * It is not a page of its own, so it stays out of search results
 * (flipbook_theme_is_noindexed() in inc/seo.php).
 */
function flipbook_theme_is_phone_preview() {
    return isset( $_GET['phone-preview'] ) && is_front_page(); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view switch, nothing is saved
}

add_filter( 'template_include', function ( $template ) {
    return flipbook_theme_is_phone_preview() ? get_template_directory() . '/template/phone-preview.php' : $template;
} );

/*
 * No admin bar inside the frame for signed-in editors. Hooked on `wp`: after
 * the main query, which is_front_page() reads, and before core sets the bar
 * up on template_redirect.
 */
add_action( 'wp', function () {
    if ( flipbook_theme_is_phone_preview() ) {
        add_filter( 'show_admin_bar', '__return_false' );
    }
} );
