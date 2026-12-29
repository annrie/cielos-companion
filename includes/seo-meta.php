<?php
/**
 * meta description / canonical / OGP / Twitter Card を head に出す
 *
 * もとは cielos テーマの library/seo-meta.php。
 * SEO プラグインが有効なサイトでは何も出さない。
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマの出力を止める。cielos v1.0.48 までは、テーマも同じタグを出すため。
 */
function cielos_companion_stop_theme_seo(): bool {
	return false;
}
add_filter( 'cielos_seo_meta_enabled', 'cielos_companion_stop_theme_seo', PHP_INT_MAX );

/**
 * 出してよいか。SEO プラグインが有効なら、そちらに任せる。
 */
function cielos_companion_seo_enabled(): bool {
	$constants = array(
		'WPSEO_VERSION',     // Yoast SEO.
		'AIOSEO_VERSION',    // All in One SEO.
		'SEOPRESS_VERSION',  // SEOPress.
		'RANK_MATH_VERSION', // Rank Math.
	);
	foreach ( $constants as $constant ) {
		if ( defined( $constant ) ) {
			return false;
		}
	}
	if ( class_exists( 'SEO_SIMPLE_PACK' ) ) {
		return false;
	}

	// テーマのタグを止めていたサイトでは、こちらも出さない。自分が足した分を外して確かめる
	remove_filter( 'cielos_seo_meta_enabled', 'cielos_companion_stop_theme_seo', PHP_INT_MAX );
	$enabled = (bool) apply_filters( 'cielos_seo_meta_enabled', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- テーマのフィルター.
	add_filter( 'cielos_seo_meta_enabled', 'cielos_companion_stop_theme_seo', PHP_INT_MAX );

	/**
	 * SEO のタグを出すかどうか。
	 *
	 * @param bool $enabled 出すなら true。
	 */
	return (bool) apply_filters( 'cielos_companion_seo_enabled', $enabled );
}

/**
 * 今のページの説明文。
 *
 * 記事と固定ページは抜粋、無ければ本文の先頭。アーカイブはタクソノミーの説明。
 * どれも無ければサイトのキャッチフレーズ。
 */
function cielos_companion_seo_description(): string {
	$desc = '';

	if ( is_singular() ) {
		$post = get_queried_object();
		// パスワード付きの記事は、本文も抜粋も head に出さない
		if ( $post instanceof WP_Post && ! post_password_required( $post ) ) {
			$desc = $post->post_excerpt;
			if ( '' === $desc ) {
				// ブロックのコメントとタグを落としてから切り出す
				$content = strip_shortcodes( $post->post_content );
				$content = preg_replace( '/<!--.*?-->/s', '', $content );
				$desc    = wp_strip_all_tags( $content );
			}
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$desc = $term->description;
			if ( '' === $desc ) {
				/* translators: %s: category or tag name. */
				$desc = sprintf( __( 'Posts about %s', 'cielos-companion' ), $term->name );
			}
		}
	} elseif ( is_home() && ! is_front_page() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );
		if ( $page_for_posts ) {
			$desc = get_post_field( 'post_excerpt', $page_for_posts );
		}
	}

	if ( '' === trim( (string) $desc ) ) {
		$desc = get_bloginfo( 'description' );
	}

	// 全角120字で切る。検索結果のスニペットに収まる長さ
	$desc = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( mb_strlen( $desc ) > 120 ) {
		$desc = mb_substr( $desc, 0, 119 ) . '…';
	}

	return $desc;
}

/**
 * 共有されたときの画像。アイキャッチがあればそれ、無ければカスタマイザーで選んだもの。
 *
 * @return array{url: string, width: int, height: int}|null どちらも無ければ null。
 */
function cielos_companion_seo_image(): ?array {
	$id  = (int) get_option( 'cielos_companion_share_image' );
	$url = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$id  = (int) get_post_thumbnail_id();
		$url = (string) get_the_post_thumbnail_url( null, 'full' );
	}

	$src = $id ? wp_get_attachment_image_src( $id, 'full' ) : false;
	if ( '' === $url ) {
		$url = $src ? $src[0] : '';
	}
	if ( '' === $url ) {
		return null;
	}

	// URL をフィルターで差し替えているサイトでは、寸法が分からない
	$known = $src && $src[0] === $url;
	return array(
		'url'    => $url,
		'width'  => $known ? (int) $src[1] : 0,
		'height' => $known ? (int) $src[2] : 0,
	);
}

/**
 * 今のページの正規 URL。
 */
function cielos_companion_seo_canonical(): string {
	// 記事と固定ページは WordPress が組み立てる。固定ページをトップにしたときの2ページ目だけは、
	// WordPress も正しい URL（/page/2/）を返せないので、下の処理に回す
	if ( is_singular() && ! is_front_page() ) {
		$url = wp_get_canonical_url();
		return $url ? $url : (string) get_permalink();
	}

	// ほかは、開かれた URL から、WordPress が知らないパラメータ（計測用など）を落として使う。
	// 種類ごとに組み立てると、ページ送りや絞り込みの組み合わせで別のページを指してしまう
	$uri = add_query_arg( array() );
	wp_parse_str( (string) wp_parse_url( $uri, PHP_URL_QUERY ), $args );
	$unknown = array_diff( array_keys( $args ), $GLOBALS['wp']->public_query_vars );
	$uri     = remove_query_arg( $unknown, $uri );

	// WordPress の URL にそろえて、%E8 のような表記は小文字にする
	$uri = preg_replace_callback( '/%[0-9A-F]{2}/i', fn( $m ) => strtolower( $m[0] ), $uri );

	// home_url() にパスが付いていても二重にならないよう、ホストまでを使う
	return preg_replace( '#^(https?://[^/]+).*$#', '$1', home_url() ) . $uri;
}

/**
 * 今のページの見出し。サイト名は og:site_name で別に出す。
 */
function cielos_companion_seo_title(): string {
	if ( is_front_page() ) {
		return get_bloginfo( 'name' );
	}
	if ( is_singular() ) {
		return get_the_title();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return (string) single_term_title( '', false );
	}
	if ( is_home() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );
		return $page_for_posts ? get_the_title( $page_for_posts ) : get_bloginfo( 'name' );
	}
	return wp_get_document_title();
}

/**
 * head に出す。
 */
function cielos_companion_seo_output(): void {
	// 404 には正規 URL が無い
	if ( is_404() || ! cielos_companion_seo_enabled() ) {
		return;
	}

	$title     = cielos_companion_seo_title();
	$desc      = cielos_companion_seo_description();
	$canonical = cielos_companion_seo_canonical();
	$image     = cielos_companion_seo_image();
	$type      = is_singular( 'post' ) ? 'article' : 'website';

	echo "\n<!-- Cielos Companion -->\n";
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	// WordPress 標準の canonical（優先度 10）と二重にしない
	remove_action( 'wp_head', 'rel_canonical' );
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );

	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image['url'] ) );
		if ( $image['width'] > 0 && $image['height'] > 0 ) {
			printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $image['width'] );
			printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $image['height'] );
		}
	}
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );

	if ( 'article' === $type ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( 'c' ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( 'c' ) ) );
		foreach ( get_the_category() as $category ) {
			printf( '<meta property="article:section" content="%s">' . "\n", esc_attr( $category->name ) );
		}
		$tags = get_the_tags();
		if ( is_array( $tags ) ) {
			foreach ( $tags as $tag ) {
				printf( '<meta property="article:tag" content="%s">' . "\n", esc_attr( $tag->name ) );
			}
		}
	}

	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
	if ( $image ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image['url'] ) );
	}
	echo "<!-- /Cielos Companion -->\n\n";
}
add_action( 'wp_head', 'cielos_companion_seo_output', 2 );
