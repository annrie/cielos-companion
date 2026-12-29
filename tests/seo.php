<?php
/**
 * SEO のタグの中身を確かめる。使い方: wp eval-file tests/seo.php
 * サイトにある記事・カテゴリーを使う。データは書き換えない。
 */

$failed = 0;
$check  = function ( string $name, $got, $want ) use ( &$failed ) {
	$ok      = $got === $want;
	$failed += $ok ? 0 : 1;
	echo $ok ? '○ ' : '✗ ', $name, $ok ? '' : "\n    期待 " . wp_json_encode( $want, 320 ) . "\n    実際 " . wp_json_encode( $got, 320 ), "\n";
};
$go     = function ( string $query, string $uri = '/?utm_source=x' ) {
	$_SERVER['REQUEST_URI'] = $uri;
	query_posts( $query );
	$GLOBALS['post'] = $GLOBALS['wp_query']->post ?? null;
};
$head   = function (): string {
	ob_start();
	cielos_companion_seo_output();
	return (string) ob_get_clean();
};
$meta   = function ( string $key ) use ( $head ): ?string {
	return preg_match( '/<meta (?:name|property)="' . preg_quote( $key, '/' ) . '" content="([^"]*)"/', $head(), $m ) ? $m[1] : null;
};

$post   = get_posts( 'numberposts=1' )[0];
$link   = get_permalink( $post );
$term   = get_categories( 'orderby=count&order=DESC&number=1' )[0];
$year   = get_the_date( 'Y', $post );
$month  = get_the_date( 'm', $post );
$day    = get_the_date( 'd', $post );
$user   = (int) get_users( 'number=1&fields=ID' )[0];
$author = get_author_posts_url( $user );

// 正規 URL
$go( "p={$post->ID}" );
$check( '記事', cielos_companion_seo_canonical(), $link );
$go( "p={$post->ID}&page=2" );
$check( '分割した記事の2ページ目', cielos_companion_seo_canonical(), $link . '2/' );
$go( 'page_id=' . get_option( 'page_on_front' ) );
$check( 'トップ', cielos_companion_seo_canonical(), home_url( '/' ) );
$go( "cat={$term->term_id}" );
$check( 'カテゴリー', cielos_companion_seo_canonical(), get_term_link( $term ) );
$go( "cat={$term->term_id}&posts_per_page=1&paged=2" );
$check( 'カテゴリーの2ページ目', cielos_companion_seo_canonical(), get_term_link( $term ) . 'page/2/' );
$go( 'page_id=' . get_option( 'page_for_posts' ) );
$check( '記事一覧', cielos_companion_seo_canonical(), get_permalink( (int) get_option( 'page_for_posts' ) ) );
$go( "year=$year" );
$check( '年', cielos_companion_seo_canonical(), get_year_link( (int) $year ) );
$go( "year=$year&monthnum=$month" );
$check( '月', cielos_companion_seo_canonical(), get_month_link( (int) $year, (int) $month ) );
$go( "year=$year&monthnum=$month&day=$day" );
$check( '日', cielos_companion_seo_canonical(), get_day_link( (int) $year, (int) $month, (int) $day ) );
$go( "author=$user" );
$check( '著者', cielos_companion_seo_canonical(), $author );
$go( "author=$user&posts_per_page=1&paged=2" );
$check( '著者の2ページ目', cielos_companion_seo_canonical(), $author . 'page/2/' );
$go( 's=vue' );
$check( '検索結果', cielos_companion_seo_canonical(), get_search_link( 'vue' ) );

// 説明文
$go( "cat={$term->term_id}" );
$GLOBALS['wp_query']->queried_object              = clone $term;
$GLOBALS['wp_query']->queried_object->description = '';
$check( '説明の無いカテゴリー（日本語）', $meta( 'description' ), "{$term->name}に関する記事の一覧です。" );
switch_to_locale( 'en_US' );
$check( '説明の無いカテゴリー（英語）', $meta( 'description' ), "Posts about {$term->name}" );
restore_previous_locale();
$go( "p={$post->ID}" );
$GLOBALS['wp_query']->queried_object                = clone $post;
$GLOBALS['wp_query']->queried_object->post_password = 'x';
$check( 'パスワード付きの記事', $meta( 'description' ), get_bloginfo( 'description' ) );

// 共有用の画像
$image = get_posts( 'post_type=attachment&post_mime_type=image&numberposts=1' )[0];
$src   = wp_get_attachment_image_src( $image->ID, 'full' );
$thumb = fn( $value, $id, $key ) => '_thumbnail_id' === $key ? $image->ID : $value;
$go( "p={$post->ID}" );
add_filter( 'get_post_metadata', $thumb, 10, 3 );
$check( 'アイキャッチの URL', $meta( 'og:image' ), $src[0] );
$check( 'アイキャッチの実寸', array( $meta( 'og:image:width' ), $meta( 'og:image:height' ) ), array( (string) $src[1], (string) $src[2] ) );
remove_filter( 'get_post_metadata', $thumb );

$go( "cat={$term->term_id}" );
add_filter( 'pre_option_cielos_companion_share_image', $none = fn() => 0 );
$check( '画像を選んでいないとき', array( $meta( 'og:image' ), $meta( 'twitter:image' ), $meta( 'twitter:card' ) ), array( null, null, 'summary' ) );
remove_filter( 'pre_option_cielos_companion_share_image', $none );
add_filter( 'pre_option_cielos_companion_share_image', $chosen = fn() => $image->ID );
$check( '画像を選んだとき', array( $meta( 'og:image' ), $meta( 'og:image:width' ), $meta( 'twitter:card' ) ), array( $src[0], (string) $src[1], 'summary_large_image' ) );
remove_filter( 'pre_option_cielos_companion_share_image', $chosen );

// 出すかどうか
$check( 'テーマの出力は止まる', apply_filters( 'cielos_seo_meta_enabled', true ), false );
$check( 'ふだんは出す', cielos_companion_seo_enabled(), true );
add_filter( 'cielos_seo_meta_enabled', '__return_false' );
$check( 'テーマのタグを止めていたサイトでは出さない', cielos_companion_seo_enabled(), false );
remove_filter( 'cielos_seo_meta_enabled', '__return_false' );

// 絵文字
$check( '埋め込みの絵文字のスクリプト', has_action( 'embed_head', 'print_emoji_detection_script' ), false );

echo $failed ? "不合格 $failed 件\n" : "合格\n";
exit( $failed ? 1 : 0 );
