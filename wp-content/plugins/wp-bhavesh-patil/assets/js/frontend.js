/**
 * WP Bhavesh Patil - Frontend Form Scripts
 *
 * @package WP_Bhavesh_Patil
 */

(function ($) {
	'use strict';

	function init() {
		if (typeof wbpFrontend === 'undefined') {
			return;
		}

		var $form = $('#wbp-coupon-form-frontend');
		if (!$form.length) {
			return;
		}

		bindFileUpload();
		bindFormSubmit();
	}

	function bindFileUpload() {
		var $fileInput = $('#wbp-frontend-image-file');
		var $removeBtn = $('#wbp-frontend-remove-image');
		var $imagePreview = $('#wbp-frontend-image-preview');

		if (!$fileInput.length) {
			return;
		}

		$fileInput.on('change', function () {
			var file = this.files[0];
			if (file) {
				var reader = new FileReader();
				reader.onload = function (e) {
					$imagePreview.html('<img src="' + e.target.result + '" alt="" />');
					$removeBtn.show();
				};
				reader.readAsDataURL(file);
			} else {
				$imagePreview.html('');
				$removeBtn.hide();
			}
		});

		$removeBtn.on('click', function (e) {
			e.preventDefault();
			$fileInput.val('');
			$imagePreview.html('');
			$removeBtn.hide();
		});
	}

	function bindFormSubmit() {
		var $form = $('#wbp-coupon-form-frontend');
		var $submitBtn = $('#wbp-frontend-submit');
		var $submitText = $submitBtn.find('.wbp-submit-text');
		var $loader = $submitBtn.find('.wbp-loader');
		var $notice = $('#wbp-form-notice');

		$form.on('submit', function (e) {
			e.preventDefault();

			$notice.hide().removeClass('wbp-notice-success wbp-notice-error');
			clearFieldErrors();

			$submitBtn.prop('disabled', true);
			$submitText.text(wbpFrontend.strings.saving);
			$loader.show();

			var formData = new FormData();
			formData.append('action', 'wbp_save_coupon_frontend');
			formData.append('nonce', wbpFrontend.nonce);
			formData.append('title', $('#wbp-frontend-title').val().trim());
			formData.append('description', $('#wbp-frontend-description').val().trim());
			formData.append('coupon_amount', $('#wbp-frontend-coupon-amount').val().trim());
			formData.append('category', $('#wbp-frontend-category').val());

			$('.wbp-availability-checkbox:checked').each(function () {
				formData.append('availability[]', $(this).val());
			});

			var $fileInput = $('#wbp-frontend-image-file')[0];
			if ($fileInput && $fileInput.files && $fileInput.files[0]) {
				formData.append('coupon_image', $fileInput.files[0]);
			}

			$.ajax({
				url: wbpFrontend.ajaxUrl,
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				dataType: 'json',
				success: function (response) {
					if (response && response.success) {
						showNotice('success', response.data && response.data.message ? response.data.message : wbpFrontend.strings.success);
						$form[0].reset();
						$('#wbp-frontend-image-preview').html('');
						$('#wbp-frontend-remove-image').hide();
					} else {
						var msg = (response && response.data && response.data.message) ? response.data.message : wbpFrontend.strings.error;
						showNotice('error', msg);
						if (response && response.data && response.data.errors) {
							$.each(response.data.errors, function (field, msg) {
								showFieldError(field, msg);
								var $field = $('#wbp-frontend-' + field.replace(/_/g, '-'));
								if ($field.length) {
									$field.addClass('wbp-error');
								}
							});
						}
					}
				},
				error: function (xhr, status, error) {
					var msg = wbpFrontend.strings.error;
					if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
						msg = xhr.responseJSON.data.message;
					} else if (xhr.responseText) {
						try {
							var parsed = JSON.parse(xhr.responseText);
							if (parsed.data && parsed.data.message) {
								msg = parsed.data.message;
							}
						} catch (e) {}
					}
					showNotice('error', msg);
				},
				complete: function () {
					$submitBtn.prop('disabled', false);
					$submitText.text(wbpFrontend.strings.submitButton || 'Submit Coupon');
					$loader.hide();
				}
			});
		});
	}

	function showFieldError(field, message) {
		$('#wbp-error-' + field).text(message);
	}

	function clearFieldErrors() {
		$('.wbp-field-error').text('');
		$('.wbp-error').removeClass('wbp-error');
	}

	function showNotice(type, message) {
		var $notice = $('#wbp-form-notice');
		$notice
			.removeClass('wbp-notice-success wbp-notice-error')
			.addClass('wbp-notice-' + type)
			.text(message)
			.show();
	}

	$(document).ready(init);

})(jQuery);
