/**
 * WBrandedUSA Admin Settings Script.
 *
 * Syncs 1-click preset tiles (Liquid Glass, Studio Lookbook, Editorial Flat Box,
 * Midnight Gold Glass) with range sliders, checkboxes, wpColorPicker controls,
 * and Media Library uploaders.
 */
(function ($) {
	'use strict';

	var data = window.wbrandedusaAdminData || {};
	var presets = data.presets || {};

	function updateRangeOutput($input) {
		var unit = $input.data('unit') || '';
		$input.closest('.wbu-range-wrap').find('output').text($input.val() + unit);
	}

	function applyPreset(slug) {
		var p = presets[slug];
		if (!p) {
			return;
		}

		$('.wbu-preset-tile').removeClass('is-selected');
		$('.wbu-preset-tile[data-preset="' + slug + '"]').addClass('is-selected');

		$('#wbu-borderless').prop('checked', Boolean(p.borderless));
		$('#wbu-ambient-glow').prop('checked', Boolean(p.ambient_glow));

		var ranges = {
			'#wbu-box-radius': p.box_radius,
			'#wbu-glass-opacity': p.glass_opacity,
			'#wbu-glass-blur': p.glass_blur
		};
		$.each(ranges, function (sel, val) {
			var $el = $(sel);
			if ($el.length && typeof val !== 'undefined') {
				$el.val(val);
				updateRangeOutput($el);
			}
		});

		$('.wbu-color-picker').each(function () {
			var $picker = $(this);
			var key = $picker.data('color-key');
			if (key && p[key]) {
				$picker.wpColorPicker('color', p[key]);
			}
		});
	}

	$(function () {
		$('.wbu-color-picker').wpColorPicker();

		$('.wbu-range-wrap input[type="range"]').on('input change', function () {
			updateRangeOutput($(this));
		});

		$('.wbu-preset-radio').on('change', function () {
			if (this.checked) {
				applyPreset($(this).val());
			}
		});

		$('.wbu-media-upload').on('click', function (e) {
			e.preventDefault();
			var targetSel = $(this).data('target');
			var frame = wp.media({
				title: data.mediaTitle || 'Select Showcase Image',
				button: { text: data.mediaButton || 'Use Image' },
				multiple: false
			});

			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();
				if (attachment && attachment.url) {
					$(targetSel).val(attachment.url).trigger('change');
				}
			});

			frame.open();
		});

		$('.wbu-media-clear').on('click', function (e) {
			e.preventDefault();
			var targetSel = $(this).data('target');
			$(targetSel).val('').trigger('change');
		});
	});
})(jQuery);
