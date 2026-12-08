(function() {
	'use strict';

	var stage = document.querySelector('.groupbadge-acp-preview-stage');
	var previewWrap = document.getElementById('groupbadge-preview-wrap');
	var preview = document.getElementById('groupbadge-live-preview');
	var previewText = document.getElementById('groupbadge-preview-text');

	if (!stage || !previewWrap || !preview) {
		return;
	}

	var groupColor = stage.getAttribute('data-group-color') || '#4a5568';
	var imagesBase = stage.getAttribute('data-images-base') || '';

	var badgeTextInput = document.getElementById('badge_text');
	var iconTypeSelect = document.getElementById('icon_type');
	var iconPositionSelect = document.getElementById('icon_position');
	var faInput = document.getElementById('icon_value_fa');
	var imageSelect = document.getElementById('icon_value_image');
	var useGroupColor = document.getElementById('use_group_color');
	var bgColorInput = document.getElementById('bg_color');
	var textColorInput = document.getElementById('text_color');
	var fontFamilyInput = document.getElementById('font_family');
	var borderRadiusInput = document.getElementById('border_radius');

	var positionFields = document.querySelectorAll('.groupbadge-acp-field-position');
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

	function getResolvedBgColor() {
		if (useGroupColor && useGroupColor.checked) {
			return groupColor;
		}
		if (bgColorInput && isHexColor(bgColorInput.value.trim())) {
			return bgColorInput.value.trim();
		}
		return groupColor;
	}

	function updateVisibility() {
		var iconType = iconTypeSelect ? iconTypeSelect.value : 'none';
		toggleElements(positionFields, iconType !== 'none');
		toggleElements(faFields, iconType === 'fa');
		toggleElements(imageFields, iconType === 'image');
		toggleElements(bgColorFields, !(useGroupColor && useGroupColor.checked));
	}

	function removeExistingPreviewIcons() {
		var existing = previewWrap.querySelectorAll('[data-preview-icon="1"]');
		for (var i = 0; i < existing.length; i++) {
			existing[i].parentNode.removeChild(existing[i]);
		}
	}

	function createIconElement(isOutside, bgColor) {
		if (!iconTypeSelect) {
			return null;
		}

		var iconType = iconTypeSelect.value;

		if (iconType === 'fa' && faInput && faInput.value.trim() !== '') {
			var iconEl = document.createElement('i');
			iconEl.className = 'icon ' + faInput.value.trim() + (isOutside ? ' groupbadge-acp-icon-outside' : '');
			iconEl.setAttribute('aria-hidden', 'true');
			iconEl.setAttribute('data-preview-icon', '1');
			if (isOutside) {
				iconEl.style.color = bgColor;
			}
			return iconEl;
		}

		if (iconType === 'image' && imageSelect && imageSelect.value !== '') {
			var imgEl = document.createElement('img');
			imgEl.src = imagesBase + imageSelect.value;
			imgEl.alt = '';
			imgEl.className = 'groupbadge-acp-img';
			imgEl.setAttribute('data-preview-icon', '1');
			return imgEl;
		}

		return null;
	}

	function updatePreview() {
		var resolvedBg = getResolvedBgColor();

		if (previewText && badgeTextInput) {
			previewText.textContent = badgeTextInput.value.trim() || previewText.textContent;
		}

		preview.style.backgroundColor = resolvedBg;

		if (textColorInput && isHexColor(textColorInput.value.trim())) {
			preview.style.color = textColorInput.value.trim();
		}

		if (fontFamilyInput) {
			preview.style.fontFamily = fontFamilyInput.value.trim();
		}

		if (borderRadiusInput) {
			var radius = parseInt(borderRadiusInput.value, 10);
			if (isNaN(radius) || radius < 0) {
				radius = 0;
			}
			preview.style.borderRadius = radius + 'px';
		}

		removeExistingPreviewIcons();

		var position = iconPositionSelect ? iconPositionSelect.value : 'left';
		var isOutside = (position === 'outside_left' || position === 'outside_right');
		var iconNode = createIconElement(isOutside, resolvedBg);

		if (iconNode) {
			if (position === 'outside_left') {
				previewWrap.insertBefore(iconNode, preview);
			} else if (position === 'outside_right') {
				previewWrap.appendChild(iconNode);
			} else if (position === 'right') {
				preview.appendChild(iconNode);
			} else {
				preview.insertBefore(iconNode, previewText);
			}
		}
	}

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

	var liveInputs = [badgeTextInput, iconPositionSelect, faInput, imageSelect, bgColorInput, textColorInput, fontFamilyInput, borderRadiusInput];
	for (var i = 0; i < liveInputs.length; i++) {
		if (liveInputs[i]) {
			liveInputs[i].addEventListener('input', updatePreview);
			liveInputs[i].addEventListener('change', updatePreview);
		}
	}

	var form = document.getElementById('acp_groupbadge_edit');
	if (form) {
		form.addEventListener('reset', function() {
			setTimeout(function() {
				updateVisibility();
				updatePreview();
			}, 0);
		});
	}

	updateVisibility();
	updatePreview();
})();
