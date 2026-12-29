(function( $ ) {
	'use strict';

	$(document).ready(function() {
		
		// İlerleme modal'ını oluştur
		function createProgressModal() {
			var modal = $('<div id="usengec-progress-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999;">');
			var content = $('<div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:30px; border-radius:8px; min-width:400px; max-width:600px;">');
			
			content.html(`
				<h2 style="margin-top:0;">🚀 Yükleme İşlemi</h2>
				<div id="progress-container">
					<div id="progress-bar-bg" style="width:100%; height:20px; background:#f0f0f0; border-radius:10px; margin:20px 0;">
						<div id="progress-bar" style="width:0%; height:100%; background:#0073aa; border-radius:10px; transition:width 0.3s ease;"></div>
					</div>
					<div id="progress-text" style="text-align:center; margin:10px 0;">Hazırlanıyor...</div>
					<div id="progress-percentage" style="text-align:center; font-weight:bold; color:#0073aa;">0%</div>
				</div>
				<div id="progress-log" style="max-height:200px; overflow-y:auto; background:#f9f9f9; padding:10px; border-radius:4px; margin:20px 0; font-family:monospace; font-size:12px;"></div>
				<div style="text-align:center;">
					<button id="close-progress-modal" class="button button-primary" style="display:none;">Kapat</button>
				</div>
			`);
			
			modal.append(content);
			$('body').append(modal);
			
			return modal;
		}
		
		// İlerleme güncelleme fonksiyonu
		function updateProgress(percentage, message) {
			$('#progress-bar').css('width', percentage + '%');
			$('#progress-percentage').text(Math.round(percentage) + '%');
			$('#progress-text').text(message);
			
			// Log'a ekle
			var timestamp = new Date().toLocaleTimeString();
			$('#progress-log').append('<div>[' + timestamp + '] ' + message + '</div>');
			$('#progress-log').scrollTop($('#progress-log')[0].scrollHeight);
		}
		
		// Tek öğe yükleme
		$('.usengec-install-single').on('click', function(e) {
			e.preventDefault();
			
			var itemType = $(this).data('item-type');
			var itemName = $(this).data('item-name');
			var button = $(this);
			
			// Modal'ı oluştur ve göster
			var modal = createProgressModal();
			modal.show();
			
			// Butonu devre dışı bırak
			button.prop('disabled', true).text('Yükleniyor...');
			
			updateProgress(0, itemName + ' yükleme işlemi başlatılıyor...');
			
			// AJAX isteği
			$.ajax({
				url: usengec_ajax.ajax_url,
				type: 'POST',
				data: {
					action: 'usengec_install_item',
					item_type: itemType,
					nonce: usengec_ajax.nonce
				},
				success: function(response) {
					if (response.steps) {
						// Adımları sırayla göster
						var stepIndex = 0;
						var showNextStep = function() {
							if (stepIndex < response.steps.length) {
								var step = response.steps[stepIndex];
								updateProgress(step.progress, step.message);
								stepIndex++;
								setTimeout(showNextStep, 800); // Her adım arası 800ms bekle
							} else {
								// Son adım
								if (response.success && response.final_step) {
									updateProgress(response.final_step.progress, response.final_step.message);
									$('#close-progress-modal').show();
									// Sayfayı yenile
									setTimeout(function() {
										location.reload();
									}, 2000);
								} else {
									updateProgress(100, 'Hata: ' + response.message);
									$('#close-progress-modal').show();
								}
							}
						};
						showNextStep();
					}
				},
				error: function() {
					updateProgress(100, 'Bağlantı hatası oluştu!');
					$('#close-progress-modal').show();
					button.prop('disabled', false).text(button.data('original-text'));
				}
			});
		});
		
		// Tümünü yükleme
		$('#usengec-install-all').on('click', function(e) {
			e.preventDefault();
			
			var button = $(this);
			
			// Modal'ı oluştur ve göster
			var modal = createProgressModal();
			modal.show();
			
			// Butonu devre dışı bırak
			button.prop('disabled', true).text('Yükleniyor...');
			
			updateProgress(0, 'Toplu yükleme işlemi başlatılıyor...');
			
			// AJAX isteği
			$.ajax({
				url: usengec_ajax.ajax_url,
				type: 'POST',
				data: {
					action: 'usengec_install_all',
					nonce: usengec_ajax.nonce
				},
				success: function(response) {
					if (response.steps) {
						// Adımları sırayla göster
						var stepIndex = 0;
						var showNextStep = function() {
							if (stepIndex < response.steps.length) {
								var step = response.steps[stepIndex];
								updateProgress(step.progress, step.message);
								stepIndex++;
								setTimeout(showNextStep, 600); // Her adım arası 600ms bekle
							} else {
								// Son adım
								if (response.final_step) {
									updateProgress(response.final_step.progress, response.final_step.message);
								}
								$('#close-progress-modal').show();
								// Sayfayı yenile
								setTimeout(function() {
									location.reload();
								}, 2000);
							}
						};
						showNextStep();
					}
				},
				error: function() {
					updateProgress(100, 'Bağlantı hatası oluştu!');
					$('#close-progress-modal').show();
					button.prop('disabled', false).text('🎯 Tümünü Yükle (Hello Elementor + Elementor + Template Kit)');
				}
			});
		});
		
		// Modal kapatma
		$(document).on('click', '#close-progress-modal', function() {
			$('#usengec-progress-modal').remove();
		});
		
		// Orijinal buton metinlerini sakla
		$('.usengec-install-single').each(function() {
			$(this).data('original-text', $(this).val());
		});
		
	});

})( jQuery );