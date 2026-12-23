<?php
/**
 * The page inside the home page's phone preview frame (see
 * flipbook_theme_is_phone_preview() in functions.php): one live flipbook
 * under its title, at phone width, and nothing else.
 *
 * The plugin brings its scripts and styles through its own wp_footer
 * fallback for shortcodes run outside a post's content, as it does for the
 * home page's live demo. Its phone layout (one page at a time in a tall
 * stage, the compact toolbar) comes from the plugin and Pro themselves,
 * because this page's viewport is the frame's phone-sized one.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

// A different book from the desktop demo above it (Northline), so the two
// windows show more of the library.
$flipbook_theme_phone_book = get_page_by_path( 'field-and-fern-autumn', OBJECT, 'pdfev_embed_viewer' );
$flipbook_theme_phone_id   = $flipbook_theme_phone_book ? (int) $flipbook_theme_phone_book->ID : 212;
// What Field & Fern is. Not read from its categories: on the live demo
// the first one is its language ("English").
$flipbook_theme_phone_kick = 'Magazine';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<style>
/* The theme's own reset (main.css isn't loaded here): the plugin's
   .pdfev-embed-viewer is width:100% plus padding and relies on it. */
:where(*,*::before,*::after){box-sizing:border-box;}
html,body{margin:0;background:#fff;}
body{color:#16151a;font-family:'Instrument Sans',system-ui,sans-serif;-webkit-font-smoothing:antialiased;}
.fbp{padding:10px 4px 12px;} /* the embed adds its own 10px */
.fbp-head{padding:2px 10px 4px;}
.fbp-kicker{display:block;margin-bottom:5px;font:500 10px/1.2 'JetBrains Mono',ui-monospace,monospace;letter-spacing:.12em;text-transform:uppercase;color:#5b21d6;}
.fbp-title{margin:0;font-size:19px;font-weight:600;line-height:1.25;letter-spacing:-.01em;}
/* The plugin's phone stage is 155% of the width, capped at 80% of the
   height, under the fixed-height title and view switcher. In a smaller
   frame (the home page on a phone) all three don't fit: drop the title
   rather than let this page scroll inside the frame. */
@media (max-height:600px){.fbp-head{display:none;}}
</style>
</head>
<body <?php body_class( 'fb-phone-preview' ); ?>>
<main class="fbp">
  <header class="fbp-head">
    <?php if ( $flipbook_theme_phone_kick ) : ?>
      <span class="fbp-kicker"><?php echo esc_html( $flipbook_theme_phone_kick ); ?></span>
    <?php endif; ?>
    <h1 class="fbp-title"><?php echo esc_html( get_the_title( $flipbook_theme_phone_id ) ); ?></h1>
  </header>
  <?php echo do_shortcode( '[pdfev_embed_viewer id="' . $flipbook_theme_phone_id . '" show_author="no" show_year="no" show_download="no"]' ); // phpcs:ignore WordPress.Security.EscapeOutput -- the plugin's own escaped markup ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
