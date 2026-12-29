<?php
/**
 * ブロックの登録の検査。
 * 使い方: wp eval-file tests/blocks.php [plugin|theme]
 *   plugin（既定）は、このプラグインが2つとも登録しているとき
 *   theme は、Cielos 1.0.49 以前が先に登録しているとき。二重に登録しない
 *
 * @package Cielos_Companion
 */

$by     = $args[0] ?? 'plugin';
$failed = 0;
$check  = function ( string $name, bool $ok ) use ( &$failed ): void {
	$failed += $ok ? 0 : 1;
	echo $ok ? '○ ' : '✗ ', $name, "\n";
};
$registry = WP_Block_Type_Registry::get_instance();
$prefix   = 'plugin' === $by ? 'cielos-companion-' : 'cielos-block-';

foreach ( array( 'uno/my-block', 'uno/theme-heading' ) as $name ) {
	$type = $registry->get_registered( $name );
	$check( "$name が登録されている", null !== $type );
	if ( ! $type ) {
		continue;
	}
	foreach ( array( $type->editor_script_handles, $type->editor_style_handles, $type->style_handles ) as $handles ) {
		$check( "$name の " . implode( ',', $handles ) . " は $by のもの", 1 === count( $handles ) && str_starts_with( $handles[0], $prefix ) );
	}
}

if ( 'plugin' === $by ) {
	$scripts = wp_scripts()->registered;
	$styles  = wp_styles()->registered;
	$deps    = $scripts['cielos-companion-blocks']->deps ?? array();
	$check( '依存は WordPress の4つ', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ) === $deps );
	foreach ( array( $scripts['cielos-companion-blocks'] ?? null, $styles['cielos-companion-blocks-editor'] ?? null, $styles['cielos-companion-blocks'] ?? null ) as $asset ) {
		$file = $asset ? str_replace( plugins_url( '/', CIELOS_COMPANION_FILE ), plugin_dir_path( CIELOS_COMPANION_FILE ), $asset->src ) : '';
		$check( basename( $file ) . ' がある', '' !== $file && is_file( $file ) );
	}
	ob_start();
	wp_scripts()->do_item( 'cielos-companion-blocks' );
	$tag = (string) ob_get_clean();
	$check( 'スクリプトは type="module"', 1 === preg_match( '/<script type="module"[^>]* src="[^"]*cielos-companion/', $tag ) );
	$check( '名前の無い入口は null', null === cielos_companion_get_block_assets( 'src/nai.ts' ) );

	// もう一度動かしても、二重登録の警告を出さない
	$wrong = 0;
	add_action( 'doing_it_wrong_run', function () use ( &$wrong ): void { $wrong++; } );
	cielos_companion_register_blocks();
	$check( '二重に登録しない', 0 === $wrong );
}

echo $failed ? "不合格 $failed 件\n" : "合格\n";
exit( $failed ? 1 : 0 );
