<?php
/**
 * プラグインを削除したとき、保存した設定を消す
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'cielos_companion_share_image' );
