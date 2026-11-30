<?php
/**
 * Plugin Name: Tachibana Bay Hardening
 * Description: ユーザー名の列挙防止、バージョン情報の非表示など、最低限のセキュリティ強化を行います。
 * Version:     1.0.0
 *
 * 設置方法: wp-content/mu-plugins/ フォルダ（無ければ作成）にこのファイルを置くだけで自動有効化されます。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* 1) REST API の /wp/v2/users をログインしていない人には非公開にする
 *    （現状、ログインIDに使われるユーザー名4件が誰でも取得できる状態） */
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

/* 2) ?author=N によるユーザー名の列挙を防ぐ */
add_action( 'template_redirect', function () {
	if ( ! is_admin() && isset( $_GET['author'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

/* 3) サイトマップからユーザー一覧を除外 */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return ( 'users' === $name ) ? false : $provider;
}, 10, 2 );

/* 4) oEmbed のレスポンスから投稿者名を除去 */
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

/* 5) WordPress のバージョン情報を HTML・RSS から除去 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* 6) 不要な head 出力（RSD / Windows Live Writer / shortlink）を削除 */
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/* 7) XML-RPC を無効化（現状サーバ側で 403 だが、二重に防御） */
add_filter( 'xmlrpc_enabled', '__return_false' );

/* 8) ログイン失敗時のメッセージを統一（ユーザー名の存在を推測させない） */
add_filter( 'login_errors', function () {
	return 'ログイン情報が正しくありません。';
} );

/* 9) 管理画面からのテーマ・プラグイン編集を禁止
 *    （wp-config.php に define('DISALLOW_FILE_EDIT', true); を書くのがより確実） */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
