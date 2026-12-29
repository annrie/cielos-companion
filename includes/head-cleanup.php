<?php
/**
 * head に出る、ふだん使わないタグを外す
 *
 * もとは cielos テーマの library/cleanup.php（FoundationPress 由来）。
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WordPress が wp_head に付ける処理のうち、使わないものを外す。
 */
function cielos_companion_head_cleanup(): void {
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'wp_generator' );

	// 絵文字。wp_print_styles から外すと、WordPress は埋め込み用の画面でも絵文字の CSS を出さない。
	// スクリプトだけ残ると絵文字が大きく出るので、embed_head からも外す
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'embed_head', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );

	// RSS に出る WordPress の版
	add_filter( 'the_generator', '__return_empty_string' );
}
add_action( 'init', 'cielos_companion_head_cleanup' );
