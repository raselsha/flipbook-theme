<?php
/**
 * /dearflip-alternative/ — an honest Flipbook PDF vs DearFlip comparison.
 *
 * WordPress picks this template for the page with the slug
 * "dearflip-alternative" (page-{slug}.php). DearFlip facts come from
 * DearFlip Lite's own WordPress.org listing; anything that listing doesn't
 * mention is shown as "Not listed", never as missing, since it may exist in
 * DearFlip Pro. Update the "checked" date when re-checking.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$flipbook_alt_download = 'https://downloads.wordpress.org/plugin/pdf-embed-viewer.zip';
$flipbook_alt_wporg    = 'https://wordpress.org/plugins/pdf-embed-viewer/';
$flipbook_alt_dearflip = 'https://wordpress.org/plugins/3d-flipbook-dflip-lite/';
$flipbook_alt_demo     = get_page_by_path( 'demo/flipbook' );
$flipbook_alt_demo     = $flipbook_alt_demo ? get_permalink( $flipbook_alt_demo ) : home_url( '/#formats' );
$flipbook_alt_checked  = 'December 2026';

// Table rows: [ label, note, ours, theirs ]. A cell is 'yes', 'no', or text.
$flipbook_alt_rows = array(
    'Viewer' => array(
        array( '3D page-turning flipbook', '', 'yes', 'yes' ),
        array( 'Second way to read', '', 'Scroll reader, one click away', '2D flipbook, PDF embed, slider' ),
        array( 'Table of contents &amp; thumbnails', '', 'yes', 'yes' ),
        array( 'Right-to-left books', 'Arabic, Urdu, Hebrew', 'Set per document', 'RTL mode' ),
        array( 'Large PDFs load only the pages in view', '', 'yes', 'yes' ),
        array( 'Flipbooks made from images', 'albums, portfolios', 'no', 'yes' ),
        array( 'Open in a lightbox popup', '', 'no', 'yes' ),
    ),
    'PDF library' => array(
        array( 'Categories', '', 'yes', 'yes' ),
        array( 'Library layouts', '', 'Grid, List, E-Book shelf, Newsletter', 'Several books per shortcode' ),
        array( 'Book details', 'author, publisher, year, edition, pages, size', 'yes', 'Not listed' ),
        array( 'Read &amp; download counters', '', 'yes', 'Not listed' ),
        array( 'Drag-and-drop ordering', '', 'yes', 'Not listed' ),
        array( 'Download button', '', 'yes', 'yes' ),
    ),
    'Building pages' => array(
        array( 'Shortcodes', '', 'yes', 'yes' ),
        array( 'Shortcode generator', '', 'yes', 'Not listed' ),
        array( 'Elementor widgets', 'incl. Theme Builder single pages', 'yes', 'Not listed' ),
    ),
    'Protection' => array(
        array( 'Hide the file URL, block downloads', '', 'Pro add-on', 'Not listed' ),
    ),
    'Track record' => array(
        array( 'Active installs on WordPress.org', '', '300+', '200,000+' ),
        array( 'On WordPress.org since', '', '2024', '2017' ),
    ),
);

$flipbook_alt_cell = function ( $value ) {
    if ( 'yes' === $value ) {
        return '<td class="is-yes"><span aria-hidden="true">✓</span><span class="screen-reader-text">Yes</span></td>';
    }
    if ( 'no' === $value ) {
        return '<td class="is-no"><span aria-hidden="true">—</span><span class="screen-reader-text">No</span></td>';
    }
    return '<td class="is-text">' . esc_html( $value ) . '</td>';
};

$flipbook_alt_faqs = array(
    array( 'Is Flipbook PDF really free?', 'Yes. The 3D flipbook, the scroll reader, all four library layouts, book details, read and download counters, right-to-left books and the Elementor widgets are all in the free plugin on WordPress.org. The Pro add-on is optional and adds download protection and a premium reader skin.' ),
    array( 'Can I keep using the PDFs I already have?', 'Yes. Upload them to a new PDF entry, or paste the URL of a PDF that is already on your site or elsewhere. Remote files can also be copied into your Media Library with one click.' ),
    array( 'Does it work with Arabic, Urdu and Hebrew books?', 'Yes. Reading direction is set per document, so a right-to-left book turns its pages the right way even on a site where most books read left to right.' ),
    array( 'How large can a PDF be?', 'Large scans are fine. The viewer downloads only the pages being read, so in our test a 160 MB scanned book appeared in about 10 seconds on a normal connection. On hosts that mishandle partial downloads it falls back to a full download by itself.' ),
    array( 'Does it work with Elementor?', 'Yes. There are Archive View and Single View widgets, plus six Theme Builder widgets (title, cover, description, details, download button, navigation) for designing single PDF pages.' ),
    array( 'Is this page affiliated with DearFlip?', 'No. DearFlip is a trademark of its owner. This comparison is based on DearFlip Lite\'s public WordPress.org page, checked ' . $flipbook_alt_checked . '.' ),
);

get_header();
?>
<main class="frame alt-page">
  <section class="section alt-hero">
    <div class="section-head">
      <div class="eyebrow">[ DearFlip alternative ]</div>
      <h1>A free DearFlip alternative, <span class="serif-i">built for PDF libraries.</span></h1>
      <p class="lede">Both plugins turn a PDF into a 3D page-turning flipbook. Flipbook PDF is made for sites that publish many PDFs: a whole library with Grid, List, E-Book shelf and Newsletter layouts, book details, read and download counters, and Elementor widgets, all in the free plugin.</p>
      <div class="alt-actions">
        <a class="btn btn--primary" href="<?php echo esc_url( $flipbook_alt_download ); ?>">Download free</a>
        <a class="btn btn--outline" href="<?php echo esc_url( $flipbook_alt_demo ); ?>">See the live demo</a>
      </div>
    </div>
  </section>

  <section class="section" id="at-a-glance">
    <div class="eyebrow eyebrow--center">[ At a glance ]</div>
    <h2 class="centered-title">Flipbook PDF vs <span class="serif-i">DearFlip Lite.</span></h2>
    <div class="cmp-wrap alt-cmp">
      <table class="cmp-table">
        <thead>
          <tr><th scope="col">Feature</th><th scope="col" class="cmp-pro">Flipbook PDF <small>free</small></th><th scope="col">DearFlip Lite</th></tr>
        </thead>
        <tbody>
          <?php foreach ( $flipbook_alt_rows as $flipbook_alt_group => $flipbook_alt_items ) : ?>
            <tr class="cmp-group"><th colspan="3" scope="colgroup"><?php echo esc_html( $flipbook_alt_group ); ?></th></tr>
            <?php foreach ( $flipbook_alt_items as $flipbook_alt_row ) : ?>
              <tr>
                <th scope="row"><?php echo wp_kses( $flipbook_alt_row[0], array() ); ?><?php if ( $flipbook_alt_row[1] ) : ?> <small><?php echo esc_html( $flipbook_alt_row[1] ); ?></small><?php endif; ?></th>
                <?php echo $flipbook_alt_cell( $flipbook_alt_row[2] ) . $flipbook_alt_cell( $flipbook_alt_row[3] ); // phpcs:ignore WordPress.Security.EscapeOutput -- built with esc_html() above ?>
              </tr>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="alt-source">Based on each plugin's WordPress.org page, checked <?php echo esc_html( $flipbook_alt_checked ); ?>. "Not listed" means the feature isn't in <a href="<?php echo esc_url( $flipbook_alt_dearflip ); ?>">DearFlip Lite's published feature list</a>; it may be part of DearFlip Pro.</p>
  </section>

  <section class="section" id="differences">
    <div class="section-head">
      <div class="eyebrow">[ Where it's different ]</div>
      <h2>What Flipbook PDF <span class="serif-i">adds.</span></h2>
    </div>
    <div class="alt-cards">
      <article class="alt-card">
        <h3>A library, not just a viewer</h3>
        <p>Show a collection as a Grid of cards, a List, an E-Book shelf whose covers open on hover to preview the next page, or a Newsletter archive grouped by year and month. Filter each one by category.</p>
      </article>
      <article class="alt-card">
        <h3>Book details and counters</h3>
        <p>Author, publisher, year, edition, page count and file size, plus how many times each PDF was read and downloaded. Show or hide each one site-wide or per shortcode.</p>
      </article>
      <article class="alt-card">
        <h3>Flipbook or classic reader</h3>
        <p>Every book has a one-click switch to a scrolling page reader with zoom and full screen. It looks the same in every browser, phones included.</p>
      </article>
      <article class="alt-card">
        <h3>Right-to-left, per book</h3>
        <p>Set the reading direction on each document, so Arabic, Urdu and Hebrew books turn the right way next to English ones in the same library.</p>
      </article>
      <article class="alt-card">
        <h3>Elementor, Theme Builder included</h3>
        <p>Archive View and Single View widgets with full style controls, plus six widgets to design your own single PDF page layout.</p>
      </article>
      <article class="alt-card">
        <h3>Protection when you need it</h3>
        <p>The optional Pro add-on hides the file URL or locks downloads down completely, and adds a premium reader skin. From $29 a year.</p>
      </article>
    </div>
  </section>

  <section class="section" id="when-dearflip">
    <div class="section-head">
      <div class="eyebrow">[ Fair to say ]</div>
      <h2>When DearFlip is <span class="serif-i">the better pick.</span></h2>
      <p class="lede">DearFlip is a mature, widely used plugin. It may suit you better if:</p>
    </div>
    <ul class="alt-list">
      <li>You want flipbooks made from images, such as albums or portfolios, rather than from PDFs.</li>
      <li>You need a 2D flipbook or a SlideShare-style slider mode.</li>
      <li>You prefer books that open in a lightbox popup.</li>
      <li>You want the most widely used option: 200,000+ active installs since 2017.</li>
    </ul>
  </section>

  <section class="section" id="switching">
    <div class="section-head">
      <div class="eyebrow">[ Switching ]</div>
      <h2>Moving your books <span class="serif-i">over.</span></h2>
    </div>
    <ol class="alt-steps">
      <li><strong>Install Flipbook PDF</strong> from WordPress.org (Plugins → Add New, search "Flipbook PDF Viewer").</li>
      <li><strong>Add your PDFs</strong> under PDF Embed → Add New. Upload the file, or paste the URL of a PDF you already have.</li>
      <li><strong>Swap the shortcodes.</strong> Use <code>[pdfev_embed_viewer id="123"]</code> for one book, or <code>[pdfev_viewer template="grid" category="your-category"]</code> for a library.</li>
      <li><strong>Check your pages</strong>, then deactivate DearFlip when everything has moved.</li>
    </ol>
  </section>

  <section class="section" id="faq">
    <div class="eyebrow eyebrow--center">[ FAQ ]</div>
    <h2 class="centered-title">Questions, <span class="serif-i">answered.</span></h2>
    <div class="faq-list">
      <?php foreach ( $flipbook_alt_faqs as $flipbook_alt_faq ) : ?>
      <details class="faq-item">
        <summary><?php echo esc_html( $flipbook_alt_faq[0] ); ?></summary>
        <p><?php echo esc_html( $flipbook_alt_faq[1] ); ?></p>
      </details>
      <?php endforeach; ?>
    </div>
    <div class="alt-actions alt-actions--center">
      <a class="btn btn--primary" href="<?php echo esc_url( $flipbook_alt_download ); ?>">Download Flipbook PDF free</a>
      <a class="btn btn--outline" href="<?php echo esc_url( $flipbook_alt_wporg ); ?>">View on WordPress.org</a>
    </div>
  </section>
</main>
<script type="application/ld+json"><?php
echo wp_json_encode( array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map( function ( $faq ) {
        return array( '@type' => 'Question', 'name' => $faq[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $faq[1] ) );
    }, $flipbook_alt_faqs ),
), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
?></script>
<?php
get_footer();
