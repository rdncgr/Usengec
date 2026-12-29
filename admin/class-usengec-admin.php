<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://rdncgr.tr
 * @since      1.0.0
 *
 * @package    Usengec
 * @subpackage Usengec/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Usengec
 * @subpackage Usengec/admin
 * @author     Erdinç Gür <erdinc.gur@rdncgr.tr>
 */
class Usengec_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

		// Admin menüsünü ekle
add_action('admin_menu', array($this, 'add_admin_menu'));
		add_action( 'admin_init', array( $this, 'register_settings' ) );

		
		// AJAX hooks
		add_action( 'wp_ajax_usengec_install_item', array( $this, 'ajax_install_item' ) );
		add_action( 'wp_ajax_usengec_install_all', array( $this, 'ajax_install_all' ) );

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Usengec_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Usengec_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		// CSS'i sadece eklenti sayfasında yükle
		$screen = get_current_screen();
		if ( $screen && strpos( $screen->id, 'usengec' ) !== false ) {
			wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/usengec-admin.css', array(), $this->version, 'all' );
		}

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Usengec_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Usengec_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		// JavaScript'i sadece eklenti sayfasında yükle
		$screen = get_current_screen();
		if ( $screen && strpos( $screen->id, 'usengec' ) !== false ) {
			wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/usengec-admin.js', array( 'jquery' ), $this->version, false );
			
			// AJAX için localize script
			wp_localize_script( $this->plugin_name, 'usengec_ajax', array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'usengec_installer_nonce' )
			));
		}

	}

	/**
	 * Admin menüsünü ekle
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu() {
		add_options_page(
			'Üşengeç Ayarları',
			'Üşengeç',
			'manage_options',
			'usengec-settings',
			array( $this, 'admin_page' )
		);
	}

	/**
	 * Ayarları kaydet
	 *
	 * @since    1.0.0
	 */
	public function register_settings() {
		register_setting( 'usengec_settings', 'usengec_options', array(
			'sanitize_callback' => array( $this, 'sanitize_options' )
		) );
	}

	/**
	 * Ayarları sanitize et
	 *
	 * @since    1.0.0
	 * @param    array    $input    Sanitize edilecek ayarlar
	 * @return   array             Sanitize edilmiş ayarlar
	 */
	public function sanitize_options( $input ) {
		$sanitized = array();
		
		if ( isset( $input ) && is_array( $input ) ) {
			foreach ( $input as $key => $value ) {
				if ( is_string( $value ) ) {
					$sanitized[ sanitize_key( $key ) ] = sanitize_text_field( $value );
				} elseif ( is_array( $value ) ) {
					$sanitized[ sanitize_key( $key ) ] = array_map( 'sanitize_text_field', $value );
				} else {
					$sanitized[ sanitize_key( $key ) ] = $value;
				}
			}
		}
		
		return $sanitized;
	}

	/**
	 * Admin sayfasını göster
	 *
	 * @since    1.0.0
	 */
	public function admin_page() {
		include_once 'partials/usengec-admin-display.php';
	}
	


	/**
	 * Ayarları geri al
	 *
	 * @since    1.0.0
	 */
	public function restore_settings() {
		// WordPress varsayılan ayarlarına geri dön
		update_option( 'date_format', 'F j, Y' );
		update_option( 'time_format', 'g:i a' );
		// Permalink yapısına müdahale etme - kullanıcı talebi
		update_option( 'timezone_string', '' );
		
		update_option( 'default_ping_status', 'open' );
		
		// WordPress tartışma ayarlarını varsayılan değerlere geri al
		update_option( 'default_pingback_flag', 1 ); // Geri bağlantıları aktif et
		update_option( 'default_comment_status', 'open' ); // Yorumları aktif et
		
		// Yorum için kayıt zorunluluğunu kaldır - WordPress varsayılan değeri
		update_option( 'comment_registration', '0' );
		update_option( 'require_name_email', '1' ); // Ad ve e-posta zorunluluğunu aktif et
		// Avatar ayarını değiştirme - kullanıcı talebi
		
		// Klasik düzenleyici ve widget ayarlarını geri al
		update_option( 'usengec_disable_block_editor', false );
		update_option( 'usengec_disable_block_widgets', false );
		
		// Mevcut hook'ları dinamik olarak kaldır
		remove_filter( 'use_block_editor_for_post', array( $this, 'disable_block_editor' ), 10 );
		remove_filter( 'use_block_editor_for_post_type', array( $this, 'disable_block_editor' ), 10 );
		remove_action( 'after_setup_theme', array( $this, 'disable_block_widgets' ) );
		
		// Block widget desteğini geri ekle
		add_theme_support( 'widgets-block-editor' );
		
		flush_rewrite_rules();
	}
	


	/**
	 * Ayarları uygula
	 *
	 * @since    1.0.0
	 */
	public function apply_settings() {
		// Klasik düzenleyici ve widget ayarlarını aktif et
		update_option( 'usengec_disable_block_editor', true );
		update_option( 'usengec_disable_block_widgets', true );
		
		// Hook'ları dinamik olarak ekle
		add_filter( 'use_block_editor_for_post', array( $this, 'disable_block_editor' ), 10 );
		add_filter( 'use_block_editor_for_post_type', array( $this, 'disable_block_editor' ), 10 );
		add_action( 'after_setup_theme', array( $this, 'disable_block_widgets' ) );
		
		// Block widget desteğini kaldır
		remove_theme_support( 'widgets-block-editor' );
		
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
		update_option( 'require_name_email', 1 ); // Ad ve e-posta zorunluluğu
		update_option( 'show_avatars', 0 ); // Avatarların görüntülenmesini devre dışı bırak
		
		flush_rewrite_rules();
	}


	
	/**
	 * Hello Elementor temasını yükle ve otomatik etkinleştir
	 *
	 * @since    1.0.0
	 */
	public function install_hello_elementor_theme() {
		if ( ! current_user_can( 'install_themes' ) ) {
			return false;
		}
		
		include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		include_once ABSPATH . 'wp-admin/includes/theme-install.php';
		
		$theme_slug = 'hello-elementor';
		$api = themes_api( 'theme_information', array( 'slug' => $theme_slug ) );
		
		if ( is_wp_error( $api ) ) {
			return $api;
		}
		
		$upgrader = new Theme_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$result = $upgrader->install( $api->download_link );
		
		// Tema başarıyla yüklendiyse otomatik etkinleştir
		if ( $result === true && current_user_can( 'switch_themes' ) ) {
			$activation_result = switch_theme( $theme_slug );
			if ( is_wp_error( $activation_result ) ) {
				return $activation_result;
			}
		}
		
		return $result;
	}
	
	/**
	 * Elementor eklentisini yükle ve otomatik etkinleştir
	 *
	 * @since    1.0.0
	 */
	public function install_elementor_plugin() {
		if ( ! current_user_can( 'install_plugins' ) ) {
			return false;
		}
		
		include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		include_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		
		$plugin_slug = 'elementor';
		$plugin_file = 'elementor/elementor.php';
		$api = plugins_api( 'plugin_information', array( 'slug' => $plugin_slug ) );
		
		if ( is_wp_error( $api ) ) {
			return $api;
		}
		
		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$result = $upgrader->install( $api->download_link );
		
		// Eklenti başarıyla yüklendiyse otomatik etkinleştir
		if ( $result === true && current_user_can( 'activate_plugins' ) ) {
			$activation_result = activate_plugin( $plugin_file );
			if ( is_wp_error( $activation_result ) ) {
				return $activation_result;
			}
		}
		
		return $result;
	}
	
	/**
	 * Template Kit Import eklentisini yükle ve otomatik etkinleştir
	 *
	 * @since    1.0.0
	 */
	public function install_template_kit_plugin() {
		if ( ! current_user_can( 'install_plugins' ) ) {
			return false;
		}
		
		include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		include_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		
		$plugin_slug = 'template-kit-import';
		$plugin_file = 'template-kit-import/template-kit-import.php';
		$api = plugins_api( 'plugin_information', array( 'slug' => $plugin_slug ) );
		
		if ( is_wp_error( $api ) ) {
			return $api;
		}
		
		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$result = $upgrader->install( $api->download_link );
		
		// Eklenti başarıyla yüklendiyse otomatik etkinleştir
		if ( $result === true && current_user_can( 'activate_plugins' ) ) {
			$activation_result = activate_plugin( $plugin_file );
			if ( is_wp_error( $activation_result ) ) {
				return $activation_result;
			}
		}
		
		return $result;
	}
	

	

	

    /**
     * GitHub'dan en son sürüm bilgisini al
     *
     * @since    1.0.0
     */
    private function get_latest_pro_elements_version() {
		$api_url = 'https://api.github.com/repos/proelements/proelements/releases/latest';
		
		$response = wp_remote_get( $api_url, array(
			'timeout' => 30,
			'headers' => array(
				'User-Agent' => 'WordPress/Usengec-Plugin'
			)
		) );
		
		if ( is_wp_error( $response ) ) {
			return false;
		}
		
		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );
		
		if ( ! isset( $data['tag_name'] ) ) {
			return false;
		}
		
		return $data['tag_name'];
	}
	
	/**
	 * PRO Elements (Elementor Pro) eklentisini yükle ve otomatik etkinleştir
	 *
	 * @since    1.0.0
	 */
	public function install_pro_elements_plugin() {
		if ( ! current_user_can( 'install_plugins' ) ) {
			return false;
		}
		
		include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		include_once ABSPATH . 'wp-admin/includes/file.php';
		
		// En son sürümü al
		$latest_version = $this->get_latest_pro_elements_version();
		
		if ( ! $latest_version ) {
			// Fallback: Bilinen son sürüm
			$latest_version = 'v3.30.0';
		}
		
		// PRO Elements indirme URL'si (dinamik)
		$download_url = 'https://github.com/proelements/proelements/releases/download/' . $latest_version . '/pro-elements.zip';
		
		// Geçici dosya oluştur
		$temp_file = download_url( $download_url );
		
		if ( is_wp_error( $temp_file ) ) {
			return $temp_file;
		}
		
		// Plugin yükleyiciyi başlat
		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$result = $upgrader->install( $temp_file );
		
		// Eklenti başarıyla yüklendiyse otomatik etkinleştir
		if ( $result === true && current_user_can( 'activate_plugins' ) ) {
			$plugin_file = 'pro-elements/pro-elements.php';
			$activation_result = activate_plugin( $plugin_file );
			if ( is_wp_error( $activation_result ) ) {
				return $activation_result;
			}
		}
		
		// Geçici dosyayı temizle
		if ( ! is_wp_error( $temp_file ) && is_file( $temp_file ) ) {
			wp_delete_file( $temp_file );
		}
		
		return $result;
	}
	
	/**
	 * Tümünü yükle
	 *
	 * @since    1.0.0
	 */
	public function install_all_items() {
		$results = array();
		
		// Hello Elementor temasını yükle
		$results['theme'] = $this->install_hello_elementor_theme();
		
		// Elementor eklentisini yükle
		$results['elementor'] = $this->install_elementor_plugin();
		
		// Template Kit Import eklentisini yükle
		$results['template_kit'] = $this->install_template_kit_plugin();
		
		// PRO Elements eklentisini yükle
		$results['pro_elements'] = $this->install_pro_elements_plugin();
		
		return $results;
	}
	
	/**
	 * AJAX handler for single item installation
	 *
	 * @since    1.0.0
	 */
	public function ajax_install_item() {
		// Nonce kontrolü
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'usengec_installer_nonce' ) ) {
			wp_die( 'Güvenlik kontrolü başarısız!' );
		}

		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_die( 'Yetkiniz yok!' );
		}

		if ( ! isset( $_POST['item_type'] ) ) {
			wp_die( 'Geçersiz istek!' );
		}

		$item_type = sanitize_text_field( wp_unslash( $_POST['item_type'] ) );
		$response = array();
		
		// İlerleme durumlarını simüle et
		$steps = array(
			array( 'step' => 1, 'message' => 'Paket bilgileri alınıyor...', 'progress' => 20 ),
			array( 'step' => 2, 'message' => 'Paket indiriliyor...', 'progress' => 40 ),
			array( 'step' => 3, 'message' => 'Paket açılıyor...', 'progress' => 60 ),
			array( 'step' => 4, 'message' => 'Dosyalar ayrıştırılıyor...', 'progress' => 80 ),
			array( 'step' => 5, 'message' => 'Yükleme tamamlanıyor...', 'progress' => 90 )
		);
		
		// Her adım için kısa bir gecikme
		foreach ( $steps as $step ) {
			$response['steps'][] = $step;
		}
		
		// Gerçek yükleme işlemi
		switch ( $item_type ) {
			case 'hello_elementor':
				$result = $this->install_hello_elementor_theme();
				$response['item_name'] = esc_html( 'Hello Elementor Teması' );
				break;
			case 'elementor':
				$result = $this->install_elementor_plugin();
				$response['item_name'] = esc_html( 'Elementor Eklentisi' );
				break;
			case 'template_kit':
				$result = $this->install_template_kit_plugin();
				$response['item_name'] = esc_html( 'Template Kit Import Eklentisi' );
				break;
			case 'pro_elements':
				$result = $this->install_pro_elements_plugin();
				$response['item_name'] = esc_html( 'PRO Elements Eklentisi' );
				break;
			default:
				wp_die( 'Geçersiz öğe türü!' );
		}
		
		if ( is_wp_error( $result ) ) {
			$response['success'] = false;
			$response['message'] = esc_html( $result->get_error_message() );
		} else {
			$response['success'] = true;
			$response['message'] = esc_html( $response['item_name'] . ' başarıyla yüklendi!' );
			$response['final_step'] = array( 'step' => 6, 'message' => esc_html( 'Yükleme tamamlandı! ✅' ), 'progress' => 100 );
		}
		
		wp_send_json( $response );
	}
	
	/**
	 * AJAX handler for installing all items
	 *
	 * @since    1.0.0
	 */
	public function ajax_install_all() {
		// Nonce kontrolü
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'usengec_installer_nonce' ) ) {
			wp_die( 'Güvenlik kontrolü başarısız!' );
		}
		
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_die( 'Yetkiniz yok!' );
		}
		
		$response = array();
		$items = array(
			array( 'type' => 'hello_elementor', 'name' => 'Hello Elementor Teması' ),
			array( 'type' => 'elementor', 'name' => 'Elementor Eklentisi' ),
			array( 'type' => 'template_kit', 'name' => 'Template Kit Import Eklentisi' ),
			array( 'type' => 'pro_elements', 'name' => 'PRO Elements Eklentisi' )
		);
		
		$total_items = count( $items );
		$current_item = 0;
		
		foreach ( $items as $item ) {
			$current_item++;
			$base_progress = ( ( $current_item - 1 ) / $total_items ) * 100;
			$item_progress_step = 100 / $total_items / 5; // Her öğe için 5 adım
			
			// Her öğe için adımlar
			$steps = array(
				array( 'message' => $item['name'] . ' - Paket bilgileri alınıyor...', 'progress' => $base_progress + ( $item_progress_step * 1 ) ),
				array( 'message' => $item['name'] . ' - Paket indiriliyor...', 'progress' => $base_progress + ( $item_progress_step * 2 ) ),
				array( 'message' => $item['name'] . ' - Paket açılıyor...', 'progress' => $base_progress + ( $item_progress_step * 3 ) ),
				array( 'message' => $item['name'] . ' - Dosyalar ayrıştırılıyor...', 'progress' => $base_progress + ( $item_progress_step * 4 ) ),
				array( 'message' => $item['name'] . ' - Yükleme tamamlanıyor...', 'progress' => $base_progress + ( $item_progress_step * 5 ) )
			);
			
			foreach ( $steps as $step ) {
				$response['steps'][] = $step;
			}
			
			// Gerçek yükleme
			switch ( $item['type'] ) {
				case 'hello_elementor':
					$result = $this->install_hello_elementor_theme();
					break;
				case 'elementor':
					$result = $this->install_elementor_plugin();
					break;
				case 'template_kit':
					$result = $this->install_template_kit_plugin();
					break;
				case 'pro_elements':
					$result = $this->install_pro_elements_plugin();
					break;
			}
			
			if ( is_wp_error( $result ) ) {
				$response['errors'][] = esc_html( $item['name'] . ': ' . $result->get_error_message() );
			} else {
				$response['success_items'][] = esc_html( $item['name'] );
			}
		}
		
		$response['final_step'] = array( 'message' => 'Tüm yüklemeler tamamlandı! ✅', 'progress' => 100 );
		$response['success'] = true;
		
		wp_send_json( $response );
	}

}
