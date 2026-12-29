<?php

/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * This file may be updated more in future version of the Boilerplate; however, this is the
 * general skeleton and outline for how the file should work.
 *
 * For more information, see the following discussion:
 * https://github.com/tommcfarlin/WordPress-Plugin-Boilerplate/pull/123#issuecomment-28541913
 *
 * @link       https://rdncgr.tr
 * @since      1.0.0
 *
 * @package    Usengec
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Eklenti kaldırıldığında korunacak ayarlar
// Bu ayarlar WordPress'te kalıcı olarak saklanacak

// Türkiye saat dilimini ayarla (UTC+3)
update_option( 'timezone_string', 'Europe/Istanbul' );

// Tarih formatını GG/AA/YYYY yap
update_option( 'date_format', 'd/m/Y' );

// Saat formatını 24 saat yap
update_option( 'time_format', 'H:i' );

// SEO dostu URL yapısını aktif et
update_option( 'permalink_structure', '/%postname%/' );

// Permalink yapısını güncelle
flush_rewrite_rules();
