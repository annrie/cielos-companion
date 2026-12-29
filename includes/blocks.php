<?php
/**
 * 独自ブロック2つ（uno/my-block と uno/theme-heading）の登録。
 * 画面の部品は src/blocks/ にあり、pnpm build で build/ に出力する。
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ビルドの一覧（manifest.json）から、入口に対応するファイルの URL を返す。
 *
 * @param string $entry 入口のファイル名。例: src/blocks/my-block-editor.ts
 * @return array{file: string, css: string[]}|null 見つからなければ null
 */
function cielos_companion_get_block_assets( string $entry ): ?array {
	static $manifest = null;
	if ( null === $manifest ) {
		$path     = plugin_dir_path( CIELOS_COMPANION_FILE ) . 'build/manifest.json';
		$manifest = is_readable( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : array();
	}
	if ( empty( $manifest[ $entry ]['file'] ) ) {
		return null;
	}
	$base = plugins_url( 'build/', CIELOS_COMPANION_FILE );
	return array(
		'file' => $base . $manifest[ $entry ]['file'],
		'css'  => array_map( fn( string $css ): string => $base . $css, $manifest[ $entry ]['css'] ?? array() ),
	);
}

/**
 * ブロックを登録する。Cielos 1.0.49 以前は同じ名前のブロックをテーマが登録するので、
 * 登録済みのものは飛ばす。テーマの登録（優先度 10）より後に動かすこと。
 */
function cielos_companion_register_blocks(): void {
	$names = array_filter(
		array( 'uno/my-block', 'uno/theme-heading' ),
		fn( string $name ): bool => ! WP_Block_Type_Registry::get_instance()->is_registered( $name )
	);
	$editor = cielos_companion_get_block_assets( 'src/blocks/my-block-editor.ts' );
	$style  = cielos_companion_get_block_assets( 'src/blocks/my-block-styles.css' );
	if ( ! $names || ! $editor || ! $style ) {
		return;
	}

	// ファイル名に中身のハッシュが入っているので、版は付けない
	wp_register_script( 'cielos-companion-blocks', $editor['file'], array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_register_style( 'cielos-companion-blocks-editor', $editor['css'][0] ?? false, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_register_style( 'cielos-companion-blocks', $style['file'], array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion

	foreach ( $names as $name ) {
		register_block_type(
			$name,
			array(
				'editor_script' => 'cielos-companion-blocks',
				'editor_style'  => 'cielos-companion-blocks-editor',
				'style'         => 'cielos-companion-blocks',
			)
		);
	}
}
add_action( 'init', 'cielos_companion_register_blocks', 20 );

/**
 * ブロックのスクリプトを ES モジュールとして読む。中の変数がほかのスクリプトとぶつからない。
 *
 * @param string $tag    script タグ。
 * @param string $handle スクリプトの名前。
 */
function cielos_companion_script_module_type( string $tag, string $handle ): string {
	return 'cielos-companion-blocks' === $handle ? str_replace( '<script ', '<script type="module" ', $tag ) : $tag;
}
add_filter( 'script_loader_tag', 'cielos_companion_script_module_type', 10, 2 );
