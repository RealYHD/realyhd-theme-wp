<?php
/**
 * RealYHD child theme of Twenty Twenty-Five.
 *
 * Loads self-hosted fonts and the theme stylesheet on the frontend AND in
 * the block editor, so theme.json font families resolve everywhere.
 *
 * @package realyhd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function realyhd_enqueue_assets() {
	wp_enqueue_style(
		'realyhd-fonts',
		get_stylesheet_directory_uri() . '/fonts.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_style(
		'realyhd-style',
		get_stylesheet_uri(),
		array( 'realyhd-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_assets', 'realyhd_enqueue_assets' );

/**
 * Editor-canvas-only tweaks (appender size). Guarded by is_admin() so the
 * frontend never loads editor.css; the block editor canvas is an admin
 * context, so it does.
 */
function realyhd_enqueue_editor_assets() {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style(
		'realyhd-editor',
		get_stylesheet_directory_uri() . '/editor.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_assets', 'realyhd_enqueue_editor_assets' );

/**
 * GitHub project cards, fetched server-side and cached.
 *
 * [gh_cards user="RealYHD" repos="Pergamum,SangerBlaster" cols="3"]
 *repos may be omitted to auto-list all non-fork public repos, newest push first.
 *
 * @package realyhd
 */
function realyhd_gh_cards_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'user'  => 'RealYHD',
			'repos' => '',
			'cols'  => '3',
		),
		$atts,
		'gh_cards'
	);

	$user = sanitize_user( $atts['user'], true );
	$cols = max( 1, min( 4, absint( $atts['cols'] ) ) );

	$repos = array_filter( array_map( 'trim', explode( ',', $atts['repos'] ) ) );

	if ( empty( $repos ) ) {
		$cached = get_transient( 'realyhd_gh_all_' . $user );
		if ( false === $cached ) {
			$resp = wp_remote_get(
				'https://api.github.com/users/' . $user . '/repos?per_page=100&sort=pushed',
				array( 'headers' => array( 'User-Agent' => 'RealYHD-Blog', 'Accept' => 'application/vnd.github+json' ), 'timeout' => 15 )
			);
			$cached = is_wp_error( $resp ) ? array() : json_decode( wp_remote_retrieve_body( $resp ), true );
			if ( ! is_array( $cached ) ) {
				$cached = array();
			}
			set_transient( 'realyhd_gh_all_' . $user, $cached, 12 * HOUR_IN_SECONDS );
		}
		$repos = array();
		foreach ( $cached as $r ) {
			if ( ! empty( $r['fork'] ) || ! empty( $r['archived'] ) ) {
				continue;
			}
			$repos[] = $r['name'];
		}
	}

	$out = '<div class="realyhd-gh-grid" style="--realyhd-gh-cols:' . $cols . '">';
	foreach ( $repos as $repo ) {
		$repo = preg_replace( '/[^A-Za-z0-9._-]/', '', $repo );
		if ( '' === $repo ) {
			continue;
		}
		$data = get_transient( 'realyhd_gh_' . $user . '_' . $repo );
		if ( false === $data ) {
			$resp = wp_remote_get(
				'https://api.github.com/repos/' . $user . '/' . $repo,
				array( 'headers' => array( 'User-Agent' => 'RealYHD-Blog', 'Accept' => 'application/vnd.github+json' ), 'timeout' => 15 )
			);
			$data = is_wp_error( $resp ) ? null : json_decode( wp_remote_retrieve_body( $resp ), true );
			set_transient( 'realyhd_gh_' . $user . '_' . $repo, $data, 12 * HOUR_IN_SECONDS );
		}
		$name = is_array( $data ) && ! empty( $data['name'] ) ? $data['name'] : $repo;
		$desc = is_array( $data ) && ! empty( $data['description'] ) ? $data['description'] : '';
		if ( mb_strlen( $desc ) > 200 ) {
			$desc = rtrim( mb_substr( $desc, 0, 200 ) ) . '…';
		}
		if ( '' === $desc ) {
			$desc = 'No description on GitHub yet.';
		}
		$lang = is_array( $data ) && ! empty( $data['language'] ) ? $data['language'] : '';
		$stars = is_array( $data ) && isset( $data['stargazers_count'] ) ? (int) $data['stargazers_count'] : 0;
		$pushed = is_array( $data ) && ! empty( $data['pushed_at'] ) ? substr( $data['pushed_at'], 0, 10 ) : '';
		$url = 'https://github.com/' . $user . '/' . $repo;

		$out .= '<a class="realyhd-gh-card" href="' . esc_url( $url ) . '">';
		$out .= '<span class="realyhd-gh-name" title="' . esc_attr( $name ) . '">' . esc_html( $name ) . '</span>';
		if ( $desc ) {
			$out .= '<span class="realyhd-gh-desc">' . esc_html( $desc ) . '</span>';
		}
		$meta = array();
		if ( $lang ) {
			$meta[] = esc_html( $lang );
		}
		if ( $stars ) {
			$meta[] = '&#9733; ' . $stars;
		}
		if ( $pushed ) {
			$meta[] = esc_html( $pushed );
		}
		if ( $meta ) {
			$out .= '<span class="realyhd-gh-meta">' . implode( ' · ', $meta ) . '</span>';
		}
		$out .= '</a>';
	}
	$out .= '</div>';

	return $out;
}
add_shortcode( 'gh_cards', 'realyhd_gh_cards_shortcode' );

