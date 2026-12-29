<?php
/**
 * SEO のタグの中身を確かめる。使い方: wp eval-file tests/seo.php
 * サイトにある記事・カテゴリーを使う。データは書き換えない。
 */

// wp_head を動かすと、サーバー名を使う処理がある
$_SERVER['SERVER_NAME'] = $_SERVER['HTTP_HOST'] = (string) wp_parse_url( home_url(), PHP_URL_HOST );

$failed = 0;
$check  = function ( string $name, $got, $want ) use ( &$failed ) {
	$ok      = $got === $want;
	$failed += $ok ? 0 : 1;
	echo $ok ? '○ ' : '✗ ', $name, $ok ? '' : "\n    期待 " . wp_json_encode( $want, 320 ) . "\n    実際 " . wp_json_encode( $got, 320 ), "\n";
};
$go     = function ( string $query, string $uri = '/?utm_source=x' ) {
	$_SERVER['REQUEST_URI'] = $uri;
	query_posts( $query );
	wp_parse_str( $query, $vars );
	$GLOBALS['wp']->query_vars = array_intersect_key( $vars, array_flip( $GLOBALS['wp']->public_query_vars ) );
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
$user   = (int) get_users( 'number=1&fields=ID' )[0];

// 正規 URL。確実に分かるときだけ出し、ほかは空（WordPress も一覧には出さない）
$canonical = function ( string $name, string $query, string $uri, string $want ) use ( $check, $go ) {
	$go( $query, $uri );
	// WordPress 標準の分も含めて、wp_head に出た canonical をすべて集める
	add_action( 'wp_head', 'rel_canonical' );
	ob_start();
	do_action( 'wp_head' );
	preg_match_all( '/<link rel="canonical" href="([^"]*)"/', (string) ob_get_clean(), $m );
	$check( $name, implode( ' と ', array_map( 'html_entity_decode', $m[1] ) ), $want );
};
$home      = untrailingslashit( home_url() );
$front     = (int) get_option( 'page_on_front' );
$list      = (int) get_option( 'page_for_posts' );
$cat       = get_term_link( $term );
$tag       = get_tags( 'number=1' )[0];
$x         = '?utm_source=x';

$canonical( '記事', "p={$post->ID}", "/a/$x", $link );
$canonical( '分割した記事の2ページ目', "p={$post->ID}&page=2", "/a/2/$x", $link . '2/' );
$canonical( 'トップ', "page_id=$front", "/$x", "$home/" );
$canonical( 'トップの2ページ目', "page_id=$front&page=2", "/page/2/$x", '' );
$canonical( '記事一覧', "page_id=$list", "/b/$x", get_permalink( $list ) );
$canonical( '記事一覧の2ページ目', "page_id=$list&posts_per_page=1&paged=2", "/b/page/2/$x", '' );
$canonical( 'カテゴリー', "cat={$term->term_id}", "/category/furui-oya/{$term->slug}/$x", $cat );
$canonical( 'カテゴリーの2ページ目', "cat={$term->term_id}&posts_per_page=1&paged=2", "/c/page/2/$x", '' );
$canonical( 'タグ', 'tag=' . rawurlencode( $tag->slug ), "/t/$x", get_term_link( $tag ) );
$canonical( '両方のカテゴリーに入る記事（a+b）', "category_name={$term->slug}%2Buncategorized", '/', '' );
$canonical( 'カテゴリー1つと、別のカテゴリーの ID', "category_name={$term->slug}&cat=1", '/', '' );
$canonical( 'カテゴリーの並び順を変えたとき', "cat={$term->term_id}&orderby=title", '/', '' );
$canonical( 'カテゴリーと投稿タイプ', "cat={$term->term_id}&post_type=post", '/', '' );
$canonical( '記事一覧と検索', "page_id=$list&s=vue", '/b/?s=vue', '' );
$canonical( '記事一覧とカテゴリー', "page_id=$list&cat={$term->term_id}", '/b/?cat=1', '' );
$canonical( '投稿タイプだけ', 'post_type=post', '/?post_type=post', '' );
$canonical( '投稿タイプ2つ', 'post_type[]=post&post_type[]=page', '/?post_type[]=post', '' );
$canonical( 'カテゴリー2つ', "category_name={$term->slug},uncategorized", '/', '' );
$canonical( 'カテゴリーとタグ', "cat={$term->term_id}&tag={$tag->slug}", '/', '' );
$canonical( 'カテゴリーと年', "cat={$term->term_id}&year=$year", '/', '' );
$canonical( 'カテゴリーと検索', "cat={$term->term_id}&s=vue", '/', '' );
$canonical( '年', "year=$year", "/$year/", '' );
$canonical( '著者', "author=$user", '/', '' );
$canonical( '検索結果', 's=vue', '/?s=vue', '' );

add_filter( 'pre_option_page_for_posts', $zero = fn() => 0 );
add_filter( 'pre_option_page_on_front', $zero );
$canonical( 'トップも投稿ページも未選択', '', "/$x", '' );
$canonical( '投稿ページが未選択で page_id=0', 'page_id=0', '/?page_id=0', '' );
add_filter( 'pre_option_show_on_front', $posts = fn() => 'posts' );
$canonical( '最新の投稿をトップにしたサイト', '', "/$x", "$home/" );
$canonical( '最新の投稿をトップにしたサイトで投稿タイプを絞ったとき', 'post_type=post', '/?post_type=post', '' );
$canonical( '最新の投稿をトップにしたサイトの2ページ目', 'paged=2&posts_per_page=1', "/page/2/$x", '' );
remove_filter( 'pre_option_show_on_front', $posts );
remove_filter( 'pre_option_page_for_posts', $zero );
remove_filter( 'pre_option_page_on_front', $zero );

add_filter( 'get_canonical_url', $other = fn() => 'https://example.test/' );
$canonical( 'フィルターで変えたトップ', "page_id=$front", '/', 'https://example.test/' );
remove_filter( 'get_canonical_url', $other );

$go( "year=$year" );
$html = $head();
$check( '正規 URL の無いページ', array( str_contains( $html, 'canonical' ), str_contains( $html, 'og:url' ), str_contains( $html, 'og:title' ) ), array( false, false, true ) );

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

$gone = fn( $value, $id, $key ) => '_thumbnail_id' === $key ? 99999999 : $value;
$go( "p={$post->ID}" );
add_filter( 'get_post_metadata', $gone, 10, 3 );
add_filter( 'pre_option_cielos_companion_share_image', $chosen = fn() => $image->ID );
$check( 'アイキャッチの画像が消えている記事', $meta( 'og:image' ), $src[0] );
remove_filter( 'get_post_metadata', $gone );
remove_filter( 'pre_option_cielos_companion_share_image', $chosen );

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
