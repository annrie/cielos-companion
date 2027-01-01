<?php
/**
 * ヒーローの見本を並べる固定ページのテンプレート「Hero Showcase」。
 * Cielos 1.0.55 以前はテーマに入っていた。そのころに選んだページがそのまま動くよう、同じ名前で登録する。
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CIELOS_COMPANION_SHOWCASE = 'page-templates/page-hero-showcase.php';

/**
 * このプラグインのテンプレートを使うか。テーマにヒーローの部品が無いときと、
 * テーマが同じテンプレートを持っているとき（Cielos 1.0.55 以前）は使わない。
 */
function cielos_companion_has_hero_showcase(): bool {
	return function_exists( 'cielos_hero_mount' ) && '' === locate_template( CIELOS_COMPANION_SHOWCASE );
}

/**
 * 固定ページの編集画面の「テンプレート」に足す。
 *
 * @param string[] $templates ファイル名 => 名前。
 * @return string[]
 */
function cielos_companion_page_templates( array $templates ): array {
	if ( cielos_companion_has_hero_showcase() ) {
		$templates[ CIELOS_COMPANION_SHOWCASE ] = __( 'Hero Showcase', 'cielos-companion' );
	}
	return $templates;
}
add_filter( 'theme_page_templates', 'cielos_companion_page_templates' );

/**
 * 「Hero Showcase」を選んだページで、このプラグインのテンプレートを使う。
 * template_include は、ほかのサイトに埋め込むカード（/embed/）などでも動くので使わない。
 *
 * @param string $template WordPress が選んだファイル。ほかのプラグインが文字列以外を返すことがある。
 * @return string
 */
function cielos_companion_hero_showcase_template( $template ) {
	if ( ! is_page_template( CIELOS_COMPANION_SHOWCASE ) || post_password_required() || ! cielos_companion_has_hero_showcase() ) {
		return $template;
	}
	// テーマの CSS より後に読む。.site-wrapper の overflow などの指定を上書きするため
	add_action(
		'wp_enqueue_scripts',
		function (): void {
			wp_enqueue_style( 'cielos-companion-hero-showcase', plugins_url( 'assets/hero-showcase.css', CIELOS_COMPANION_FILE ), array(), CIELOS_COMPANION_VERSION );
			wp_enqueue_script( 'cielos-companion-hero-showcase', plugins_url( 'assets/hero-showcase.js', CIELOS_COMPANION_FILE ), array(), CIELOS_COMPANION_VERSION, true );
		},
		100
	);
	return plugin_dir_path( CIELOS_COMPANION_FILE ) . 'templates/hero-showcase.php';
}
add_filter( 'page_template', 'cielos_companion_hero_showcase_template' );

/**
 * 並べる見本。足すときは1行加える。
 * sample に書いたものは、その見本だけ、このサイトの内容の代わりに使う（テーマの cielos_hero_mount() の2つ目の引数）。
 *
 * @return array<int, array{id: string, label: string, description: string, sample?: array}>
 */
function cielos_companion_hero_samples(): array {
	return array(
		array(
			'id'          => 'record',
			'label'       => __( 'Record Sleeve', 'cielos-companion' ),
			'description' => __( 'Record Sleeve — flip it over to switch between the day side and the night side', 'cielos-companion' ),
		),
		array(
			'id'          => 'sand',
			'label'       => __( 'Written in the Sand', 'cielos-companion' ),
			'description' => __( 'Written in the Sand — a wave washes the title away and switches between noon and dusk', 'cielos-companion' ),
		),
		array(
			'id'          => 'weather',
			'label'       => __( 'Summer Weather Map', 'cielos-companion' ),
			'description' => __( 'Summer Weather Map — a passing front switches between noon and dusk', 'cielos-companion' ),
		),
		array(
			'id'          => 'building',
			'label'       => __( 'Office Windows', 'cielos-companion' ),
			'description' => __( 'Office Windows (for companies) — a window-cleaning gondola switches between day and night. The company name is fictional', 'cielos-companion' ),
			'sample'      => array( 'site_name' => __( 'Sorano Industries', 'cielos-companion' ) ),
		),
		array(
			'id'          => 'airport',
			'label'       => __( 'Departure Board', 'cielos-companion' ),
			'description' => __( 'Departure Board (for companies) — a plane takes off and switches between day and night. The company name and the news are fictional', 'cielos-companion' ),
			'sample'      => array(
				'site_name' => __( 'Sorano Industries', 'cielos-companion' ),
				'news'      => array(
					array( 'title' => __( 'Closed for the New Year holidays', 'cielos-companion' ), 'url' => '#hero-airport', 'date' => '2026-12-24', 'day' => '12/24', 'kind' => __( 'Notice', 'cielos-companion' ) ),
					array( 'title' => __( 'Our new seaside factory is complete', 'cielos-companion' ), 'url' => '#hero-airport', 'date' => '2026-12-18', 'day' => '12/18', 'kind' => __( 'News', 'cielos-companion' ) ),
					array( 'title' => __( 'Meet us at the career fair', 'cielos-companion' ), 'url' => '#hero-airport', 'date' => '2026-12-11', 'day' => '12/11', 'kind' => __( 'Careers', 'cielos-companion' ) ),
				),
			),
		),
		array(
			'id'          => 'shop',
			'label'       => __( 'Shop Sign', 'cielos-companion' ),
			'description' => __( 'Shop Sign (for shops) — turn on the lights to switch between day and night. The sign on the door follows the opening hours. The shop name and the hours are fictional', 'cielos-companion' ),
			'sample'      => array(
				'site_name' => __( 'Aozora Bakery', 'cielos-companion' ),
				'tagline'   => __( 'Fresh bread in a town by the sea', 'cielos-companion' ),
				'shop'      => array( 'trade' => 'bread', 'open' => '10:00', 'close' => '19:00', 'closed' => array( 3 ) ),
			),
		),
		array(
			'id'          => 'window',
			'label'       => __( 'Window Light', 'cielos-companion' ),
			'description' => __( 'Window Light (photo) — press the wall switch and the sun goes down. One photo is enough; the theme makes the night colors', 'cielos-companion' ),
			'sample'      => array( 'photo' => array() ),
		),
		array(
			'id'          => 'cloth',
			'label'       => __( 'Linen in the Wind', 'cielos-companion' ),
			'description' => __( 'Linen in the Wind (photo) — pull the rope to bring in the night cloth. One photo is enough; the theme makes the night colors. The shop name is fictional', 'cielos-companion' ),
			'sample'      => array( 'site_name' => __( 'Sora Flowers', 'cielos-companion' ), 'tagline' => __( 'Seasonal flowers, gathered under the sky', 'cielos-companion' ), 'photo' => array() ),
		),
		array(
			'id'          => 'mist',
			'label'       => __( 'Misted Glass', 'cielos-companion' ),
			'description' => __( 'Misted Glass (photo) — the photo shows through the name written on a misted window. Breathe on it to turn it to night. One photo is enough; the theme makes the night colors. The shop name is fictional', 'cielos-companion' ),
			'sample'      => array( 'site_name' => __( 'Cafe Amayadori', 'cielos-companion' ), 'tagline' => __( 'Window seats and dark roast coffee', 'cielos-companion' ), 'photo' => array() ),
		),
	);
}
