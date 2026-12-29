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
	$ids = array( (int) get_option( 'cielos_companion_share_image' ) );
	if ( is_singular() ) {
		array_unshift( $ids, (int) get_post_thumbnail_id() );
	}
	foreach ( array_filter( $ids ) as $id ) {
		$src = wp_get_attachment_image_src( $id, 'full' );
		if ( $src ) {
			return array(
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			);
		}
	}
	return null;
}

/**
 * 今のページの正規 URL。決められないページでは空。
 */
function cielos_companion_seo_canonical(): string {
	if ( is_singular() ) {
		// 分割した記事とコメントの2ページ目以降も、WordPress が組み立てる
		$url = wp_get_canonical_url();
		return $url ? $url : (string) get_permalink();
	}

	$url = '';
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() ) {
		$url = get_permalink( (int) get_option( 'page_for_posts' ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_search() ) {
		$url = get_search_link();
	} elseif ( is_author() ) {
		$url = get_author_posts_url( get_queried_object_id() );
	} elseif ( is_post_type_archive() ) {
		$post_types = (array) get_query_var( 'post_type' );
		$url        = get_post_type_archive_link( (string) reset( $post_types ) );
	} elseif ( is_day() ) {
		$url = get_day_link( (int) get_the_date( 'Y' ), (int) get_the_date( 'm' ), (int) get_the_date( 'd' ) );
	} elseif ( is_month() ) {
		$url = get_month_link( (int) get_the_date( 'Y' ), (int) get_the_date( 'm' ) );
	} elseif ( is_year() ) {
		$url = get_year_link( (int) get_the_date( 'Y' ) );
	}
	if ( ! is_string( $url ) || '' === $url ) {
		return '';
	}

	$paged = (int) get_query_var( 'paged' );
	if ( $paged < 2 ) {
		return $url;
	}
	global $wp_rewrite;
	if ( ! $wp_rewrite->using_permalinks() || str_contains( $url, '?' ) ) {
		return add_query_arg( 'paged', $paged, $url );
	}
	return trailingslashit( $url ) . user_trailingslashit( $wp_rewrite->pagination_base . '/' . $paged, 'paged' );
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
	if ( '' !== $canonical ) {
		// WordPress 標準の canonical（優先度 10）と二重にしない
		remove_action( 'wp_head', 'rel_canonical' );
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}

	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	if ( '' !== $canonical ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	}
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
