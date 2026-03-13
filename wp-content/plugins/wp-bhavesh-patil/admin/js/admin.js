/**
 * WP Bhavesh Patil - Admin Scripts
 *
 * @package WP_Bhavesh_Patil
 */

(function ($) {
	'use strict';

	var mediaUploader;
	var $form, $imageId, $imagePreview, $uploadBtn, $removeBtn;

	function init() {
		$form = $('#wbp-coupon-form');
		$imageId = $('#wbp-image-id');
		$imagePreview = $('#wbp-image-preview');
		$uploadBtn = $('#wbp-upload-image');
		$removeBtn = $('#wbp-remove-image');

		if ($form.length) {
			bindFormSubmit();
		}

		if ($uploadBtn.length) {
			bindMediaUploader();
		}
	}

	function bindMediaUploader() {
		$uploadBtn.on('click', function (e) {
			e.preventDefault();

			if (mediaUploader) {
				mediaUploader.open();
				return;
			}

			mediaUploader = wp.media({
				title: wbpAdmin.strings.selectImage,
				button: {
					text: wbpAdmin.strings.useImage
				},
				multiple: false,
				library: {
					type: 'image'
				}
			});

			mediaUploader.on('select', function () {
				var attachment = mediaUploader.state().get('selection').first().toJSON();
				$imageId.val(attachment.id);
				$imagePreview.html('<img src="' + (attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url) + '" alt="" />');
				$removeBtn.show();
			});

			mediaUploader.open();
		});

		$removeBtn.on('click', function (e) {
			e.preventDefault();
			$imageId.val('');
			$imagePreview.html('');
			$removeBtn.hide();
		});
	}

	function bindFormSubmit() {
		$form.on('submit', function (e) {
			e.preventDefault();

			var $submitBtn = $('#wbp-save-coupon');
			var originalText = $submitBtn.text();
			var $notice = $form.find('.wbp-notice');
			$notice.remove();

			$submitBtn.prop('disabled', true).text(wbpAdmin.strings.saving);

			var formData = {
				action: 'wbp_save_coupon',
				nonce: wbpAdmin.nonce,
				title: $('#wbp-title').val(),
				description: $('#wbp-description').val(),
				coupon_amount: $('#wbp-coupon-amount').val(),
				image_id: $('#wbp-image-id').val() || 0,
				category: $('#wbp-category').val(),
				availability: []
			};

			$form.find('input[name="availability[]"]:checked').each(function () {
				formData.availability.push($(this).val());
			});

			if ($form.find('input[name="coupon_id"]').length) {
				formData.coupon_id = $form.find('input[name="coupon_id"]').val();
			}

			$.ajax({
				url: wbpAdmin.ajaxUrl,
				type: 'POST',
				data: formData,
				success: function (response) {
					if (response.success && response.data && response.data.redirect) {
						window.location.href = response.data.redirect;
					} else {
						showNotice('error', response.data && response.data.message ? response.data.message : wbpAdmin.strings.error);
						$submitBtn.prop('disabled', false).text(originalText);
					}
				},
				error: function (xhr, status, error) {
					showNotice('error', wbpAdmin.strings.error);
					$submitBtn.prop('disabled', false).text(originalText);
				}
			});
		});
	}

	function showNotice(type, message) {
		var $notice = $('<div class="wbp-notice wbp-notice-' + type + '"><p>' + message + '</p></div>');
		$form.find('.form-table').first().before($notice);
	}

	$(document).ready(init);

})(jQuery);
