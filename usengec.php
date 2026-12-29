<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://rdncgr.tr
 * @since             1.0.1
 * @package           Usengec
 *
 * @wordpress-plugin
 * Plugin Name:       Üşengeç
 * Display Name:      Üşengeç
 * Plugin URI:        https://wordpresstr.org
 * Description:       WordPress kurulumunda yapılması gereken tüm temel ayarları otomatik yapan eklenti. Klasik düzenleyici, klasik widgetler, Türkiye saat dilimi, tarih/saat formatları, Hello Dolly silme, avatarların görüntülenmesini devre dışı bırakma ve SEO dostu URL yapısı tek tıkla aktif olur. Ayrıca Hello Elementor teması, Elementor eklentisi, Template Kit Import ve PRO Elements (Elementor Pro) otomatik yükleme özelliği ile adım adım ilerleme göstergesi sunar.
 * Version:           1.0.2
 * Author:            Erdinç Gür
 * Author URI:        https://rdncgr.tr/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       usengec
 * Domain Path:       /languages
 * Requires at least: 5.0
 * Tested up to:      6.4
 * Requires PHP:      7.4
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'USENGEC_VERSION', '1.0.2' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-usengec-activator.php
 */
function activate_usengec() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-usengec-activator.php';
	Usengec_Activator::activate();
}

register_activation_hook( __FILE__, 'activate_usengec' );

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_usengec() {
	require_once plugin_dir_path( __FILE__ ) . 'admin/class-usengec-admin.php';
	$admin = new Usengec_Admin( 'usengec', USENGEC_VERSION );
	$admin->restore_settings();
}

register_deactivation_hook( __FILE__, 'deactivate_usengec' );

/**
 * Eklenti listesinde ayarlar bağlantısı ekle
 */
function usengec_add_settings_link( $links ) {
	$settings_link = '<a href="' . admin_url( 'options-general.php?page=usengec-settings' ) . '">Ayarlar</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'usengec_add_settings_link' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-usengec.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_usengec() {

	$plugin = new Usengec();
	$plugin->run();

}
run_usengec();
