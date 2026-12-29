<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://rdncgr.tr
 * @since      1.0.0
 *
 * @package    Usengec
 * @subpackage Usengec/admin/partials
 */

// Form işlemleri
if ( isset( $_POST['apply_settings'] ) && isset( $_POST['usengec_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['usengec_nonce'] ) ), 'usengec_action' ) ) {
	$admin = new Usengec_Admin( 'usengec', '1.0.0' );
	$admin->apply_settings();
	echo '<div class="notice notice-success is-dismissible"><p>Ayarlar başarıyla uygulandı!</p></div>';
}

if ( isset( $_POST['restore_settings'] ) && isset( $_POST['usengec_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['usengec_nonce'] ) ), 'usengec_action' ) ) {
	$admin = new Usengec_Admin( 'usengec', '1.0.0' );
	$admin->restore_settings();
	echo '<div class="notice notice-success is-dismissible"><p>Ayarlar varsayılan değerlere geri alındı!</p></div>';
}


?>

<div class="wrap usengec-admin">
	<h1>🇹🇷 Üşengeç - WordPress Hızlı Ayarlar</h1>
	
	<div class="usengec-container">
		<div class="usengec-main-content">
	
			<form method="post" action="">
				<?php wp_nonce_field( 'usengec_action', 'usengec_nonce' ); ?>
				
				<div class="card">
					<h2>Ayar Yönetimi</h2>
					<p>Aşağıdaki ayarları seçerek Türkiye'ye özel WordPress ayarlarını uygulayabilirsiniz:</p>
					
					<table class="form-table">
						<tr>
							<th scope="row">Temel Ayarlar</th>
							<td>
								<p>✅ Klasik düzenleyiciyi aktif eder</p>
						<p>✅ Klasik widget'ları aktif eder</p>
						<p>✅ Türkiye saat dilimini ayarlar (UTC+3)</p>
						<p>✅ Tarih formatını GG/AA/YYYY yapar</p>
						<p>✅ Saat formatını 24 saat yapar</p>
						<p>✅ Avatarların görüntülenmesini devre dışı bırakır</p>
						<p>✅ Hello Dolly eklentisini siler</p>
						<p>✅ SEO dostu URL yapısını aktif eder</p>
						<p>✅ Varsayılan "Merhaba Dünya" yazısını ve "Örnek Sayfa" sayfasını siler</p>
						<p>✅ WordPress tartışma ayarlarını devre dışı bırakır (geri bağlantılar ve yorumlar)</p>
						<p>✅ Yorum yapabilmek için kullanıcı kaydı zorunluluğu getirir</p>
							</td>
						</tr>

						<tr>
							<th scope="row">İşlemler</th>
							<td>
								<input type="submit" name="apply_settings" class="button button-primary" value="Ayarları Uygula" />
								<input type="submit" name="restore_settings" class="button button-secondary" value="Ayarları Geri Al" onclick="return confirm('Tüm ayarlar WordPress varsayılan değerlerine geri alınacak. Emin misiniz?')" style="margin-left: 10px;" />
								<p class="description">Ayarları uygula veya WordPress varsayılan değerlerine geri al.</p>
							</td>
						</tr>
					</table>
				</div>
			</form>
			
			<!-- Tema ve Eklenti Yükleyici Bölümü -->
			<div class="card" style="margin-top: 20px;">
				<h2>🚀 Tema & Eklenti Yükleyici</h2>
				<p>Popüler tema ve eklentileri hızlıca yükleyebilirsiniz:</p>
				
				<div style="margin-bottom: 20px;">
					
					<h3>Grup Olarak Yükleme</h3>
					<p>
						<button type="button" id="usengec-install-all" class="button button-primary">🎯 Tümünü Yükle (Hello Elementor + Elementor + Template Kit)</button>
					</p>
					<p class="description">Tüm önerilen tema ve eklentileri tek seferde yükler.</p>
					
					<hr style="margin: 20px 0;">
					
					<h3>Ayrı Ayrı Yükleme</h3>
					<table class="form-table">
						<tr>
							<th scope="row">Hello Elementor Teması</th>
							<td>
								<?php if ( wp_get_theme('hello-elementor')->exists() ): ?>
								<span style="color: green;">✅ Yüklü</span>
							<?php else: ?>
								<button type="button" class="button usengec-install-single" data-item-type="hello_elementor" data-item-name="Hello Elementor Teması">🎨 Hello Elementor Yükle</button>
							<?php endif; ?>
								<p class="description">Elementor ile mükemmel uyum sağlayan hafif tema.</p>
							</td>
						</tr>
						<tr>
							<th scope="row">Elementor Eklentisi</th>
							<td>
								<?php if ( is_plugin_active('elementor/elementor.php') ): ?>
								<span style="color: green;">✅ Yüklü ve Aktif</span>
							<?php elseif ( file_exists(WP_PLUGIN_DIR . '/elementor/elementor.php') ): ?>
								<span style="color: orange;">📦 Yüklü ama Pasif</span>
								<a href="<?php echo esc_url(wp_nonce_url(admin_url('plugins.php?action=activate&plugin=elementor/elementor.php'), 'activate-plugin_elementor/elementor.php')); ?>" class="button button-secondary">Aktif Et</a>
							<?php else: ?>
								<button type="button" class="button usengec-install-single" data-item-type="elementor" data-item-name="Elementor Eklentisi">🔧 Elementor Yükle</button>
							<?php endif; ?>
								<p class="description">Dünya'nın #1 sayfa oluşturucusu.</p>
							</td>
						</tr>
						<tr>
							<th scope="row">Template Kit Import</th>
							<td>
								<?php if ( is_plugin_active('template-kit-import/template-kit-import.php') ): ?>
								<span style="color: green;">✅ Yüklü ve Aktif</span>
							<?php elseif ( file_exists(WP_PLUGIN_DIR . '/template-kit-import/template-kit-import.php') ): ?>
								<span style="color: orange;">📦 Yüklü ama Pasif</span>
								<a href="<?php echo esc_url(wp_nonce_url(admin_url('plugins.php?action=activate&plugin=template-kit-import/template-kit-import.php'), 'activate-plugin_template-kit-import/template-kit-import.php')); ?>" class="button button-secondary">Aktif Et</a>
							<?php else: ?>
								<button type="button" class="button usengec-install-single" data-item-type="template_kit" data-item-name="Template Kit Import Eklentisi">📋 Template Kit Yükle</button>
							<?php endif; ?>
								<p class="description">Hazır şablon kitleri için gerekli eklenti.</p>
							</td>
						</tr>
						<tr>
							<th scope="row">PRO Elements (Elementor Pro)</th>
							<td>
								<?php if ( is_plugin_active('pro-elements/pro-elements.php') ): ?>
								<span style="color: green;">✅ Yüklü ve Aktif</span>
							<?php elseif ( file_exists(WP_PLUGIN_DIR . '/pro-elements/pro-elements.php') ): ?>
								<span style="color: orange;">📦 Yüklü ama Pasif</span>
								<a href="<?php echo esc_url(wp_nonce_url(admin_url('plugins.php?action=activate&plugin=pro-elements/pro-elements.php'), 'activate-plugin_pro-elements/pro-elements.php')); ?>" class="button button-secondary">Aktif Et</a>
							<?php else: ?>
								<button type="button" class="button button-primary usengec-install-single" data-item-type="pro_elements" data-item-name="PRO Elements Eklentisi">⭐ Elementor Pro'yu Aktive Et</button>
							<?php endif; ?>
								<p class="description">Elementor'un profesyonel sürümü - gelişmiş widget'lar ve özellikler.</p>
							</td>
						</tr>
					</table>
				</div>
			</div>
			

			<div class="card" style="margin-top: 20px;">
				<h2>Mevcut Ayarlar</h2>
				<table class="widefat">
					<thead>
						<tr>
							<th>Ayar</th>
							<th>Mevcut Değer</th>
							<th>Türkiye Değeri</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Tarih Formatı</td>
							<td><?php echo esc_html( get_option( 'date_format' ) ); ?></td>
							<td>d/m/Y</td>
						</tr>
						<tr>
							<td>Saat Formatı</td>
							<td><?php echo esc_html( get_option( 'time_format' ) ); ?></td>
							<td>H:i</td>
						</tr>
						<tr>
							<td>Saat Dilimi</td>
							<td><?php echo esc_html( get_option( 'timezone_string' ) ?: 'Ayarlanmamış' ); ?></td>
							<td>Europe/Istanbul</td>
						</tr>
						<tr>
							<td>Permalink Yapısı</td>
							<td><?php echo esc_html( get_option( 'permalink_structure' ) ?: 'Varsayılan' ); ?></td>
							<td>/%postname%/</td>
						</tr>

					</tbody>
				</table>
			</div>
		</div>
		
		<div class="usengec-sidebar">
			<div class="card">
				<h2>Plugin Hakkında</h2>
				<p>Bu eklenti WordPress sitenizi hızlı bir şekilde kurmak için gerekli olan tema ve eklentileri otomatik olarak yükler ve temel Türkiye ayarlarını yapar.</p>
				
				<h3>🎯 Temel Ayarlar</h3>
				<ul>
					<li>✅ Klasik düzenleyiciyi aktif eder</li>
					<li>✅ Klasik widget'ları aktif eder</li>
					<li>✅ Türkiye saat dilimini ayarlar (UTC+3)</li>
					<li>✅ Tarih formatını GG/AA/YYYY yapar</li>
					<li>✅ Saat formatını 24 saat yapar</li>
					<li>✅ Hello Dolly eklentisini siler</li>
					<li>✅ SEO dostu URL yapısını aktif eder</li>
					<li>✅ Varsayılan "Merhaba Dünya" yazısını ve "Örnek Sayfa" sayfasını siler</li>
					<li>✅ WordPress tartışma ayarlarını devre dışı bırakır (geri bağlantılar ve yorumlar)</li>
					<li>✅ Yorum yapabilmek için kullanıcı kaydı zorunluluğu getirir</li>
				</ul>
				
				<h3>🚀 Otomatik Yükleme</h3>
				<ul>
					<li>🎨 Hello Elementor teması</li>
					<li>🔧 Elementor eklentisi</li>
					<li>📋 Template Kit Import eklentisi</li>
					<li>⭐ PRO Elements (Elementor Pro)</li>
					<li>🔄 Dinamik sürüm kontrolü</li>
					<li>📊 AJAX tabanlı ilerleme göstergesi</li>
				</ul>
				
				<h3>Geliştirici</h3>
				<p><strong>Erdinç Gür</strong><br>
				<a href="https://rdncgr.tr" target="_blank">rdncgr.tr</a></p>
				
				<h3>Destek</h3>
				<p>Bu eklenti ile ilgili sorularınız için <a href="https://wordpresstr.org" target="_blank">WordPress Türkiye</a> topluluğuna katılabilirsiniz.</p>
			</div>
		</div>
	</div>
</div>
