<?php
/**
 * IndexNow: tell Bing (and the other IndexNow engines: Yandex, Seznam, Naver,
 * Yep) the moment a page or PDF is published, changed or removed, instead of
 * waiting for their next crawl. ChatGPT's web search leans on Bing's index.
 *
 * - The key is generated once and kept in an option; /{key}.txt serves it so
 *   the engines can check the site owns it (https://www.indexnow.org/documentation).
 * - Only URLs that are in the sitemap are sent: pages (minus the noindexed and
 *   redirecting ones), PDF posts and PDF categories.
 * - Nothing is sent from local/dev hosts or when search engines are discouraged.
 * - Bulk (re)submission: `wp flipbook-indexnow` (all sitemap URLs) or
 *   `wp flipbook-indexnow <url>...`.
 *
 * @package flipbook-theme
 */

defined( 'ABSPATH' ) || exit;

const FLIPBOOK_THEME_INDEXNOW_ENDPOINT = 'https://api.indexnow.org/indexnow';

function flipbook_theme_indexnow_enabled() {
    if ( '1' !== (string) get_option( 'blog_public' ) || ( defined( 'WP_IMPORTING' ) && WP_IMPORTING ) ) {
        return false;
    }
    $host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
    if ( '' === $host || 'localhost' === $host || preg_match( '/\.(local|test|localhost|invalid|example)$/', $host ) || filter_var( $host, FILTER_VALIDATE_IP ) ) {
        return false;
    }
    return (bool) apply_filters( 'flipbook_theme_indexnow_enabled', true );
}

/** The site's IndexNow key, created on first use. */
function flipbook_theme_indexnow_key() {
    $key = (string) get_option( 'flipbook_theme_indexnow_key', '' );
    if ( ! preg_match( '/^[a-z0-9]{32}$/', $key ) ) {
        $key = strtolower( wp_generate_password( 32, false, false ) );
        update_option( 'flipbook_theme_indexnow_key', $key, true );
    }
    return $key;
}

// Serve the key file, e.g. /3f9c…e1.txt → the key itself.
add_action( 'init', function () {
    $path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    if ( ! is_string( $path ) || ! preg_match( '#^/([a-z0-9]{32})\.txt$#', $path, $m ) ) {
        return;
    }
    $key = (string) get_option( 'flipbook_theme_indexnow_key', '' );
    if ( '' === $key || ! hash_equals( $key, $m[1] ) ) {
        return;
    }
    status_header( 200 );
    header( 'Content-Type: text/plain; charset=utf-8' );
    header( 'X-Robots-Tag: noindex' );
    echo $key; // phpcs:ignore WordPress.Security.EscapeOutput -- [a-z0-9] only
    exit;
}, 0 );

/** Would this post be listed in the sitemap? Mirrors the sitemap filters in seo.php. */
function flipbook_theme_indexnow_post_listed( $post ) {
    $post = get_post( $post );
    if ( ! $post || ! in_array( $post->post_type, array( 'page', 'pdfev_embed_viewer' ), true ) || '' !== $post->post_password ) {
        return false;
    }
    if ( 'page' === $post->post_type ) {
        if ( in_array( $post->post_name, flipbook_theme_noindex_slugs(), true ) ) {
            return false;
        }
        if ( 'demo' === $post->post_name && ! $post->post_parent ) {
            return false; // redirects to /demo/flipbook/
        }
    }
    return true;
}

/** Queue URLs; they go out together once the request ends. */
function flipbook_theme_indexnow_queue( $urls ) {
    static $queue = null;
    if ( null === $queue ) {
        $queue = array();
        add_action( 'shutdown', function () use ( &$queue ) {
            if ( $queue ) {
                flipbook_theme_indexnow_submit( array_keys( $queue ) );
            }
        } );
    }
    foreach ( (array) $urls as $url ) {
        if ( is_string( $url ) && '' !== $url ) {
            $queue[ $url ] = true;
        }
    }
}

/**
 * Send URLs to IndexNow. Non-blocking by default; pass $blocking to get the
 * HTTP status back (200 OK, 202 accepted / key being checked, 4xx error).
 *
 * @return int|WP_Error|null Status code when blocking, null when nothing was sent.
 */
function flipbook_theme_indexnow_submit( array $urls, $blocking = false ) {
    if ( ! flipbook_theme_indexnow_enabled() ) {
        return null;
    }
    $home_host = wp_parse_url( home_url(), PHP_URL_HOST );
    $list      = array();
    foreach ( array_unique( $urls ) as $url ) {
        if ( wp_parse_url( $url, PHP_URL_HOST ) !== $home_host ) {
            continue;
        }
        // A save can fire several hooks; don't resend the same URL within 5 minutes.
        $lock = 'fb_indexnow_' . md5( $url );
        if ( ! $blocking && get_transient( $lock ) ) {
            continue;
        }
        set_transient( $lock, 1, 5 * MINUTE_IN_SECONDS );
        $list[] = $url;
    }
    if ( ! $list ) {
        return null;
    }
    $key      = flipbook_theme_indexnow_key();
    $response = wp_remote_post( FLIPBOOK_THEME_INDEXNOW_ENDPOINT, array(
        'blocking' => (bool) $blocking,
        'timeout'  => $blocking ? 20 : 3,
        'headers'  => array( 'Content-Type' => 'application/json; charset=utf-8' ),
        'body'     => wp_json_encode( array(
            'host'        => $home_host,
            'key'         => $key,
            'keyLocation' => home_url( '/' . $key . '.txt' ),
            'urlList'     => array_slice( $list, 0, 10000 ),
        ) ),
    ) );
    if ( ! $blocking ) {
        return null;
    }
    return is_wp_error( $response ) ? $response : (int) wp_remote_retrieve_response_code( $response );
}

// Published or updated.
add_action( 'transition_post_status', function ( $new_status, $old_status, $post ) {
    if ( 'publish' === $new_status && flipbook_theme_indexnow_post_listed( $post ) ) {
        flipbook_theme_indexnow_queue( get_permalink( $post ) );
    }
}, 10, 3 );

// Trashing/deleting: send the URL while it is still the public one, so the
// engines recrawl it and drop it.
foreach ( array( 'wp_trash_post', 'before_delete_post' ) as $flipbook_theme_hook ) {
    add_action( $flipbook_theme_hook, function ( $post_id ) {
        if ( 'publish' === get_post_status( $post_id ) && flipbook_theme_indexnow_post_listed( $post_id ) ) {
            flipbook_theme_indexnow_queue( get_permalink( $post_id ) );
        }
    } );
}
unset( $flipbook_theme_hook );

// PDF categories (in the sitemap too).
add_action( 'saved_pdfev_category', function ( $term_id ) {
    $link = get_term_link( (int) $term_id, 'pdfev_category' );
    if ( ! is_wp_error( $link ) ) {
        flipbook_theme_indexnow_queue( $link );
    }
} );

/** Every URL the sitemap lists. */
function flipbook_theme_indexnow_all_urls() {
    $urls = array( home_url( '/' ) );
    $ids  = get_posts( array(
        'post_type'      => array( 'page', 'pdfev_embed_viewer' ),
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'has_password'   => false,
    ) );
    foreach ( $ids as $id ) {
        if ( flipbook_theme_indexnow_post_listed( $id ) ) {
            $urls[] = get_permalink( $id );
        }
    }
    $terms = get_terms( array( 'taxonomy' => 'pdfev_category', 'hide_empty' => true ) );
    if ( ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            $urls[] = get_term_link( $term );
        }
    }
    return array_values( array_unique( $urls ) );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command( 'flipbook-indexnow', function ( $args ) {
        if ( ! flipbook_theme_indexnow_enabled() ) {
            WP_CLI::error( 'IndexNow is off on this site (local host or search engines discouraged).' );
        }
        $urls   = $args ? $args : flipbook_theme_indexnow_all_urls();
        $status = flipbook_theme_indexnow_submit( $urls, true );
        if ( is_wp_error( $status ) ) {
            WP_CLI::error( $status->get_error_message() );
        }
        WP_CLI::log( 'Key file: ' . home_url( '/' . flipbook_theme_indexnow_key() . '.txt' ) );
        WP_CLI::log( sprintf( 'Sent %d URL(s), HTTP %s', count( $urls ), (string) $status ) );
        if ( in_array( $status, array( 200, 202 ), true ) ) {
            WP_CLI::success( 200 === $status ? 'Accepted.' : 'Accepted; the key is being checked.' );
        } else {
            WP_CLI::warning( 'IndexNow did not accept the request.' );
        }
    } );
}
