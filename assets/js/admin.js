(function ($) {
	'use strict';

	function selectImage($field) {
		const frame = wp.media({
			title: 'Select room background',
			button: { text: 'Use this image' },
			multiple: false
		});

		frame.on('select', function () {
			const attachment = frame.state().get('selection').first().toJSON();
			const previewUrl = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
			$field.find('input[type="hidden"]').val(attachment.id).trigger('change');
			$field.find('.wcvir-media-preview').html('<img src="' + previewUrl + '" alt="" style="display:block;margin-bottom:8px;max-width:120px;height:auto;">');
		});

		frame.open();
	}

	$(document).on('click', '.wcvir-select-media', function (event) {
		event.preventDefault();
		selectImage($(this).closest('.wcvir-media-field, .wcvir-product-media-field'));
	});

	$(document).on('click', '.wcvir-clear-media', function (event) {
		event.preventDefault();
		const $field = $(this).closest('.wcvir-media-field, .wcvir-product-media-field');
		$field.find('input[type="hidden"]').val('').trigger('change');
		$field.find('.wcvir-media-preview').empty();
	});

	$(function () {
		$('.wcvir-color-field').wpColorPicker();
	});
}(jQuery));
