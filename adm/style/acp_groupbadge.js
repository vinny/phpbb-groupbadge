(function() {
	'use strict';

	var stage = document.querySelector('.groupbadge-acp-preview-stage');
	var preview = document.getElementById('groupbadge-live-preview');
	var previewIcon = document.getElementById('groupbadge-preview-icon');
	var previewText = document.getElementById('groupbadge-preview-text');

	if (!stage || !preview) {
		return;
	}

	var groupColor = stage.getAttribute('data-group-color') || '#4a5568';
	var imagesBase = stage.getAttribute('data-images-base') || '';

	var badgeTextInput = document.getElementById('badge_text');
	var iconTypeSelect = document.getElementById('icon_type');
	var faInput = document.getElementById('icon_value_fa');
	var imageSelect = document.getElementById('icon_value_image');
	var useGroupColor = document.getElementById('use_group_color');
	var bgColorPicker = document.getElementById('bg_color_picker');
	var bgColorInput = document.getElementById('bg_color');
	var textColorPicker = document.getElementById('text_color_picker');
	var textColorInput = document.getElementById('text_color');
	var fontFamilyInput = document.getElementById('font_family');
	var borderRadiusInput = document.getElementById('border_radius');

	var faFields = document.querySelectorAll('.groupbadge-acp-field-fa');
	var imageFields = document.querySelectorAll('.groupbadge-acp-field-image');
	var bgColorFields = document.querySelectorAll('.groupbadge-acp-field-bgcolor');

	function toggleElements(nodeList, visible) {
		for (var i = 0; i < nodeList.length; i++) {
			nodeList[i].classList.toggle('groupbadge-acp-hidden', !visible);
		}
	}

	function isHexColor(value) {
		return /^#[0-9a-f]{6}$/i.test(value);
	}

	function updateVisibility() {
		var iconType = iconTypeSelect ? iconTypeSelect.value : 'none';
		toggleElements(faFields, iconType === 'fa');
		toggleElements(imageFields, iconType === 'image');
		toggleElements(bgColorFields, !(useGroupColor && useGroupColor.checked));
	}

	function updatePreview() {
		if (previewText && badgeTextInput) {
			previewText.textContent = badgeTextInput.value.trim() || previewText.textContent;
		}

		if (useGroupColor && useGroupColor.checked) {
			preview.style.backgroundColor = groupColor;
		} else if (bgColorInput && isHexColor(bgColorInput.value.trim())) {
			preview.style.backgroundColor = bgColorInput.value.trim();
		}

		if (textColorInput && isHexColor(textColorInput.value.trim())) {
			preview.style.color = textColorInput.value.trim();
		}

		if (fontFamilyInput) {
			preview.style.fontFamily = fontFamilyInput.value.trim();
		}

		if (borderRadiusInput) {
			preview.style.borderRadius = borderRadiusInput.value.trim() || '20px';
		}

		if (previewIcon && iconTypeSelect) {
			previewIcon.textContent = '';
			var iconType = iconTypeSelect.value;

			if (iconType === 'fa' && faInput && faInput.value.trim() !== '') {
				var iconEl = document.createElement('i');
				iconEl.className = 'icon ' + faInput.value.trim() + ' fa-fw';
				iconEl.setAttribute('aria-hidden', 'true');
				previewIcon.appendChild(iconEl);
			} else if (iconType === 'image' && imageSelect && imageSelect.value !== '') {
				var imgEl = document.createElement('img');
				imgEl.src = imagesBase + imageSelect.value;
				imgEl.alt = '';
				imgEl.className = 'groupbadge-acp-img';
				previewIcon.appendChild(imgEl);
			}
		}
	}

	function bindColorSync(picker, input) {
		if (!picker || !input) {
			return;
		}

		picker.addEventListener('input', function() {
			input.value = picker.value;
			updatePreview();
		});

		input.addEventListener('input', function() {
			var val = input.value.trim();
			if (isHexColor(val)) {
				picker.value = val;
			}
			updatePreview();
		});
	}

	bindColorSync(bgColorPicker, bgColorInput);
	bindColorSync(textColorPicker, textColorInput);

	if (iconTypeSelect) {
		iconTypeSelect.addEventListener('change', function() {
			updateVisibility();
			updatePreview();
		});
	}

	if (useGroupColor) {
		useGroupColor.addEventListener('change', function() {
			updateVisibility();
			updatePreview();
		});
	}

	var liveInputs = [badgeTextInput, faInput, imageSelect, fontFamilyInput, borderRadiusInput];
	for (var i = 0; i < liveInputs.length; i++) {
		if (liveInputs[i]) {
			liveInputs[i].addEventListener('input', updatePreview);
			liveInputs[i].addEventListener('change', updatePreview);
		}
	}

	updateVisibility();
	updatePreview();
})();
