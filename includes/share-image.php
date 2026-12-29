<?php
/**
 * アイキャッチの無いページを共有したときの画像を、カスタマイザーの「サイト基本情報」で選べるようにする
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 画像を選ぶ欄を足す。添付ファイルの ID を cielos_companion_share_image に保存する。
 *
 * @param WP_Customize_Manager $wp_customize カスタマイザー。
 */
function cielos_companion_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_setting(
		'cielos_companion_share_image',
		array(
			'type'              => 'option',
			'capability'        => 'manage_options',
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'cielos_companion_share_image',
			array(
				'label'       => __( 'Share image', 'cielos-companion' ),
				'description' => __( 'Shown when a page without a featured image is shared. 1200 x 630 pixels works best.', 'cielos-companion' ),
				'section'     => 'title_tagline',
				'mime_type'   => 'image',
				'priority'    => 70,
			)
		)
	);
}
add_action( 'customize_register', 'cielos_companion_customize_register' );
