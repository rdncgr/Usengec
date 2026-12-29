<?php

/**
 * Fired during plugin activation
 *
 * @link       https://rdncgr.tr
 * @since      1.0.0
 *
 * @package    Usengec
 * @subpackage Usengec/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Usengec
 * @subpackage Usengec/includes
 * @author     Erdinç Gür <erdinc.gur@rdncgr.tr>
 */
class Usengec_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		
		// Sistem gereksinimlerini kontrol et
		self::check_system_requirements();

		// Klasik düzenleyici ve widget ayarlarını aktif et
		update_option( 'usengec_disable_block_editor', true );
		update_option( 'usengec_disable_block_widgets', true );
		
		// Avatarların görüntülenmesini devre dışı bırak
		update_option( 'show_avatars', 0 );
		
		// WordPress zaman yapısını GG/AA/YYYY olarak ayarla
		update_option( 'date_format', 'd/m/Y' );
		
		// WordPress saat yapısını 24:00 formatında ayarla
		update_option( 'time_format', 'H:i' );
		
		// WordPress kalıcı bağlantılarını "Yazı adı" olarak güncelle
		update_option( 'permalink_structure', '/%postname%/' );
		
		// Saat dilimini UTC+3 olarak ayarla
		update_option( 'timezone_string', 'Europe/Istanbul' );
		
		// WordPress tartışma ayarlarını devre dışı bırak
		update_option( 'default_pingback_flag', 0 ); // Geri bağlantıları devre dışı bırak
		update_option( 'default_comment_status', 'closed' ); // Yorumları devre dışı bırak
		update_option( 'comment_registration', 1 ); // Yorum için kayıt zorunluluğu
		
		// Hello Dolly eklentisini sil
		self::delete_hello_dolly();
		
		// 1 ID'li yazı ve yorumunu sil
		self::delete_default_post();
		
		// Permalink yapısını flush et
		flush_rewrite_rules();

	}


	
	/**
	 * Sistem gereksinimlerini kontrol et
	 *
	 * @since    1.0.0
	 */
	private static function check_system_requirements() {
		global $wp_version;
		
		// WordPress sürüm kontrolü
		$required_wp_version = '5.0';
		if ( version_compare( $wp_version, $required_wp_version, '<' ) ) {
			deactivate_plugins( plugin_basename( __FILE__ ) );
			wp_die(
				'<h1>Eklenti Aktivasyon Hatası</h1>' .
				'<p><strong>Üşengeç</strong> eklentisi WordPress ' . esc_html( $required_wp_version ) . ' veya daha yeni bir sürüm gerektirir.</p>' .
				'<p>Mevcut WordPress sürümünüz: <strong>' . esc_html( $wp_version ) . '</strong></p>' .
				'<p>Lütfen WordPress\'inizi güncelleyin ve tekrar deneyin.</p>' .
				'<p><a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">Eklentiler sayfasına dön</a></p>',
				'Eklenti Aktivasyon Hatası',
				array( 'back_link' => true )
			);
		}
		
		// PHP sürüm kontrolü
		$required_php_version = '7.4';
		if ( version_compare( phpversion(), $required_php_version, '<' ) ) {
			deactivate_plugins( plugin_basename( __FILE__ ) );
			wp_die(
				'<h1>Eklenti Aktivasyon Hatası</h1>' .
				'<p><strong>Üşengeç</strong> eklentisi PHP ' . esc_html( $required_php_version ) . ' veya daha yeni bir sürüm gerektirir.</p>' .
				'<p>Mevcut PHP sürümünüz: <strong>' . esc_html( phpversion() ) . '</strong></p>' .
				'<p>Lütfen hosting sağlayıcınızla iletişime geçerek PHP sürümünüzü güncelleyin.</p>' .
				'<p><a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">Eklentiler sayfasına dön</a></p>',
				'Eklenti Aktivasyon Hatası',
				array( 'back_link' => true )
			);
		}
	}
	
	/**
	 * Hello Dolly eklentisini sil
	 *
	 * @since    1.0.0
	 */
	private static function delete_hello_dolly() {
		$hello_dolly_path = WP_PLUGIN_DIR . '/hello.php';
		
		// Eklenti aktifse deaktif et
		if ( is_plugin_active( 'hello.php' ) ) {
			deactivate_plugins( 'hello.php' );
		}
		
		// Dosyayı sil
		if ( file_exists( $hello_dolly_path ) ) {
			wp_delete_file( $hello_dolly_path );
		}
	}
	
	/**
	 * 1 ID'li varsayılan yazıyı ve 2 ID'li varsayılan sayfayı sil
	 *
	 * @since    1.0.0
	 */
	private static function delete_default_post() {
		// 1 ID'li "Merhaba Dünya" yazısını kontrol et
		$post = get_post( 1 );
		
		if ( $post ) {
			// Yazıya ait yorumları sil
			$comments = get_comments( array(
				'post_id' => 1,
				'status' => 'all'
			) );
			
			foreach ( $comments as $comment ) {
				wp_delete_comment( $comment->comment_ID, true );
			}
			
			// Yazıyı kalıcı olarak sil
			wp_delete_post( 1, true );
		}
		
		// 2 ID'li "Örnek Sayfa" sayfasını kontrol et
		$page = get_post( 2 );
		
		if ( $page && $page->post_type === 'page' ) {
			// Sayfayı kalıcı olarak sil
			wp_delete_post( 2, true );
		}
	}

}
