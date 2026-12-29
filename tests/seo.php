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

// 正規 URL。記事と固定ページは WordPress が組み立て、ほかは開かれた URL から計測用のパラメータを落とす
$canonical = function ( string $name, string $query, string $uri, string $want ) use ( $check, $go ) {
	$go( $query, $uri );
	$check( $name, cielos_companion_seo_canonical(), $want );
};
$path      = fn( string $url ): string => (string) wp_parse_url( $url, PHP_URL_PATH );
$home      = untrailingslashit( home_url() );
$front     = (int) get_option( 'page_on_front' );
$list      = get_permalink( (int) get_option( 'page_for_posts' ) );
$cat       = get_term_link( $term );
$x         = '?utm_source=x&fbclid=y';

$canonical( '記事', "p={$post->ID}", $path( $link ) . $x, $link );
$canonical( '分割した記事の2ページ目', "p={$post->ID}&page=2", $path( $link ) . "2/$x", $link . '2/' );
$canonical( 'トップ', "page_id=$front", "/$x", "$home/" );
$canonical( 'トップの2ページ目', "page_id=$front&page=2", "/page/2/$x", "$home/page/2/" );
$canonical( 'カテゴリー', "cat={$term->term_id}", $path( $cat ) . $x, $cat );
$canonical( 'カテゴリーの2ページ目', "cat={$term->term_id}&posts_per_page=1&paged=2", $path( $cat ) . "page/2/$x", $cat . 'page/2/' );
$canonical( '記事一覧', 'page_id=' . get_option( 'page_for_posts' ), $path( $list ) . $x, $list );
$canonical( '記事一覧（大文字の %E8 で開いたとき）', 'page_id=' . get_option( 'page_for_posts' ), strtoupper( $path( $list ) ), $list );
$canonical( '年', "year=$year", "/$year/$x", get_year_link( (int) $year ) );
$canonical( '日', "year=$year&monthnum=$month&day=$day", "/$year/$month/$day/$x", get_day_link( (int) $year, (int) $month, (int) $day ) );
$canonical( '著者', "author=$user", $path( $author ) . $x, $author );
$canonical( '検索結果', 's=vue', '/?s=vue&utm_source=x', "$home/?s=vue" );
$canonical( '投稿タイプと年の絞り込み', "post_type=post&year=$year", "/?post_type=post&year=$year&utm_source=x", "$home/?post_type=post&year=$year" );
$canonical( 'index.php 入りのパーマリンク', 'paged=2&posts_per_page=1', "/index.php/page/2/$x", "$home/index.php/page/2/" );

add_filter( 'pre_option_page_for_posts', $zero = fn() => 0 );
add_filter( 'pre_option_page_on_front', $zero );
$canonical( 'トップも投稿ページも未選択', '', "/$x", "$home/" );
remove_filter( 'pre_option_page_for_posts', $zero );
remove_filter( 'pre_option_page_on_front', $zero );

add_filter( 'get_the_date', $wareki = fn() => '令和8年' );
$canonical( '日付の表示を変えているサイトの年', "year=$year", "/$year/", get_year_link( (int) $year ) );
remove_filter( 'get_the_date', $wareki );

add_filter( 'home_url', $sub = fn( $url, $path ) => 'https://example.test/blog' . ( $path ? '/' . ltrim( $path, '/' ) : '' ), 10, 2 );
$canonical( 'サブディレクトリの年', "year=$year", "/blog/$year/$x", "https://example.test/blog/$year/" );
remove_filter( 'home_url', $sub );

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
add_filter( 'post_thumbnail_url', $cdn = fn() => 'https://cdn.example.test/a.png' );
$check( 'アイキャッチの URL を差し替えているサイト', array( $meta( 'og:image' ), $meta( 'og:image:width' ) ), array( 'https://cdn.example.test/a.png', null ) );
remove_filter( 'post_thumbnail_url', $cdn );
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
