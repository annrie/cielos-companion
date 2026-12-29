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

// cielos v1.0.48 までは、テーマも同じタグを出す。二重にならないように止める
add_filter( 'cielos_seo_meta_enabled', '__return_false' );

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

	/**
	 * SEO のタグを出すかどうか。
	 *
	 * @param bool $enabled 出すなら true。
	 */
	return (bool) apply_filters( 'cielos_companion_seo_enabled', true );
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
				/* translators: %s: タクソノミーの名前 */
				$desc = sprintf( __( '%sに関する記事の一覧です。', 'cielos-companion' ), $term->name );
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
 * 共有されたときの画像の URL。アイキャッチがあればそれ、無ければ既定の画像。
 */
function cielos_companion_seo_image(): string {
	if ( is_singular() && has_post_thumbnail() ) {
		$url = get_the_post_thumbnail_url( null, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return plugins_url( 'assets/og-default.png', CIELOS_COMPANION_FILE );
}

/**
 * 今のページの正規 URL。
 */
function cielos_companion_seo_canonical(): string {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) get_permalink();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? home_url( '/' ) : (string) $link;
	}
	if ( is_home() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );
		if ( $page_for_posts ) {
			return (string) get_permalink( $page_for_posts );
		}
	}
	if ( is_search() ) {
		return (string) get_search_link();
	}

	// 日付や著者の一覧など。サブディレクトリに置いたサイトで、パスが二重にならないようにする
	$path = add_query_arg( array() );
	$home = untrailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) );
	if ( '' !== $home && str_starts_with( $path, $home . '/' ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	return home_url( $path );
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

	// 下で canonical を出すので、WordPress 標準のもの（優先度 10）は外す
	remove_action( 'wp_head', 'rel_canonical' );

	$title     = cielos_companion_seo_title();
	$desc      = cielos_companion_seo_description();
	$canonical = cielos_companion_seo_canonical();
	$image     = cielos_companion_seo_image();
	$type      = is_singular( 'post' ) ? 'article' : 'website';

	echo "\n<!-- Cielos Companion -->\n";
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );

	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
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

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );
	echo "<!-- /Cielos Companion -->\n\n";
}
add_action( 'wp_head', 'cielos_companion_seo_output', 2 );
