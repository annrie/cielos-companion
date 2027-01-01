<?php
/**
 * 見本ページのテンプレートの検査。
 * 使い方: wp eval-file tests/hero-showcase.php [plugin|theme]
 *   plugin（既定）は、テーマが同じテンプレートを持っていないとき（Cielos 1.1.0 以降）
 *   theme は、テーマが持っているとき（Cielos 1.0.55 以前）。テーマのものを使う
 *
 * @package Cielos_Companion
 */

$by     = $args[0] ?? 'plugin';
$failed = 0;
$check  = function ( string $name, bool $ok ) use ( &$failed ): void {
	$failed += $ok ? 0 : 1;
	echo $ok ? '○ ' : '✗ ', $name, "\n";
};
$file = plugin_dir_path( CIELOS_COMPANION_FILE ) . 'templates/hero-showcase.php';
$page = get_posts(
	array(
		'post_type'   => 'page',
		'numberposts' => 1,
		'meta_key'    => '_wp_page_template',
		'meta_value'  => CIELOS_COMPANION_SHOWCASE,
	)
)[0] ?? null;
$other = get_posts(
	array(
		'post_type'   => 'page',
		'numberposts' => 1,
		'exclude'     => $page ? array( $page->ID ) : array(),
	)
)[0] ?? null;

// template_include に渡ってくる場面を、ページごとに作る
$included = function ( ?WP_Post $target ): string {
	query_posts( array( 'page_id' => $target->ID ?? 0 ) );
	$result = apply_filters( 'template_include', '/もとのファイル.php' );
	wp_reset_query();
	return $result;
};

$check( '「テンプレート」の一覧に1つだけ出る', 1 === count( array_filter( array_keys( wp_get_theme()->get_page_templates() ), fn( string $key ): bool => CIELOS_COMPANION_SHOWCASE === $key ) ) );
if ( $page && $other ) {
	$check( "見本ページは $by のテンプレートを使う", ( 'plugin' === $by ? $file : '/もとのファイル.php' ) === $included( $page ) );
	$check( 'ほかの固定ページには手を出さない', '/もとのファイル.php' === $included( $other ) );
} else {
	echo "－ 「Hero Showcase」を選んだ固定ページが無いので、読み込みは確かめていません\n";
}

$samples = cielos_companion_hero_samples();
$ids     = array_column( $samples, 'id' );
$check( '見本の種類が重ならない', count( $ids ) === count( array_unique( $ids ) ) );
if ( function_exists( 'cielos_hero_types' ) ) {
	$check( 'テーマにある種類を、過不足なく並べている', array_diff( $ids, array_keys( cielos_hero_types() ) ) === array() && array_diff( array_keys( cielos_hero_types() ), $ids ) === array() );
}
foreach ( array( $file, plugin_dir_path( CIELOS_COMPANION_FILE ) . 'assets/hero-showcase.css', plugin_dir_path( CIELOS_COMPANION_FILE ) . 'assets/hero-showcase.js' ) as $path ) {
	$check( basename( $path ) . ' がある', is_file( $path ) );
}

echo $failed ? "不合格 {$failed} 件\n" : "合格\n";
exit( $failed ? 1 : 0 );
