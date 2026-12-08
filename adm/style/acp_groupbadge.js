(function($) {
	'use strict';

	if (typeof phpbb !== 'undefined' && typeof phpbb.add_ajax_callback === 'function') {
		phpbb.add_ajax_callback('groupbadge_toggle', function(res) {
			if (!res || !res.success) {
				return;
			}

			var $link = $(this);
			var $row = $link.closest('tr');
			var $icon = $link.find('i.icon');
			var $statusCell = $row.find('.groupbadge-acp-status-cell');

			if (res.href) {
				$link.attr('href', res.href);
			}
			if (res.toggle_title) {
				$link.attr('title', res.toggle_title);
			}

			$icon
				.toggleClass('fa-toggle-on groupbadge-acp-icon-enabled', !!res.enabled)
				.toggleClass('fa-toggle-off groupbadge-acp-icon-disabled', !res.enabled);

			if ($statusCell.length) {
				var $statusSpan = $('<span>')
					.addClass(res.enabled ? 'groupbadge-acp-status-active' : 'groupbadge-acp-status-inactive')
					.text(res.status_text || '');
				$statusCell.empty().append($statusSpan);
			}
		});

		phpbb.add_ajax_callback('groupbadge_delete', function(res) {
			if (!res || !res.SUCCESS) {
				return;
			}

			var $row = $(this).closest('tr');
			var $previewCell = $row.find('.groupbadge-acp-preview-cell');
			var $statusCell = $row.find('.groupbadge-acp-status-cell');
			var $editLink = $row.find('.groupbadge-acp-edit-link');

			if ($previewCell.length) {
				$previewCell.empty().append(
					$('<span>').addClass('groupbadge-acp-muted').text(res.NOT_SET_TEXT || '')
				);
			}

			if ($statusCell.length) {
				$statusCell.empty().append(
					$('<span>').addClass('groupbadge-acp-muted').text('\u2014')
				);
			}

			if ($editLink.length && res.CONFIGURE_TEXT) {
				$editLink.attr('title', res.CONFIGURE_TEXT);
			}

			$row.find('.groupbadge-acp-toggle-link, .groupbadge-acp-delete-link').remove();
		});
	}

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
	var badgeImageInput = document.getElementById('badge_image');
	var uploadButton = document.getElementById('upload_image');
	var uploadStatus = document.getElementById('groupbadge-upload-status');
	var useGroupColor = document.getElementById('use_group_color');
	var bgColorInput = document.getElementById('bg_color');
	var textColorInput = document.getElementById('text_color');
	var fontFamilyInput = document.getElementById('font_family');
	var fontPicker = document.getElementById('groupbadge-font-picker');
	var fontTrigger = document.getElementById('groupbadge-font-trigger');
	var fontCurrent = document.getElementById('groupbadge-font-current');
	var fontList = document.getElementById('groupbadge-font-list');
	var fontOptions = fontList ? fontList.querySelectorAll('.groupbadge-acp-font-option') : [];
	var fontSizeInput = document.getElementById('font_size');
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
			imgEl.className = isOutside ? 'groupbadge-acp-img-outside' : 'groupbadge-acp-img';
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

		if (fontSizeInput) {
			var size = parseInt(fontSizeInput.value, 10);
			if (isNaN(size) || size < 9) {
				size = 9;
			} else if (size > 20) {
				size = 20;
			}
			preview.style.fontSize = size + 'px';
			previewWrap.style.fontSize = size + 'px';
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

	var liveInputs = [badgeTextInput, iconPositionSelect, faInput, imageSelect, bgColorInput, textColorInput, fontFamilyInput, fontSizeInput, borderRadiusInput];
	for (var i = 0; i < liveInputs.length; i++) {
		if (liveInputs[i]) {
			liveInputs[i].addEventListener('input', updatePreview);
			liveInputs[i].addEventListener('change', updatePreview);
		}
	}

	function setFontSelection(value, label) {
		if (!fontFamilyInput) {
			return;
		}

		fontFamilyInput.value = value;

		if (fontCurrent) {
			fontCurrent.textContent = label;
			fontCurrent.style.fontFamily = value;
		}

		for (var i = 0; i < fontOptions.length; i++) {
			var isSelected = (fontOptions[i].getAttribute('data-font-value') === value);
			fontOptions[i].classList.toggle('is-selected', isSelected);
			fontOptions[i].setAttribute('aria-selected', isSelected ? 'true' : 'false');
		}

		updatePreview();
	}

	function closeFontList() {
		if (fontList && fontTrigger) {
			fontList.classList.add('groupbadge-acp-hidden');
			fontTrigger.setAttribute('aria-expanded', 'false');
		}
	}

	if (fontTrigger && fontList) {
		fontTrigger.addEventListener('click', function() {
			var isHidden = fontList.classList.contains('groupbadge-acp-hidden');
			fontList.classList.toggle('groupbadge-acp-hidden', !isHidden);
			fontTrigger.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
		});

		for (var j = 0; j < fontOptions.length; j++) {
			(function(option) {
				function chooseOption() {
					setFontSelection(
						option.getAttribute('data-font-value') || '',
						option.getAttribute('data-font-label') || ''
					);
					closeFontList();
					fontTrigger.focus();
				}

				option.addEventListener('click', chooseOption);
				option.addEventListener('keydown', function(e) {
					if (e.key === 'Enter' || e.key === ' ') {
						e.preventDefault();
						chooseOption();
					} else if (e.key === 'Escape') {
						closeFontList();
						fontTrigger.focus();
					}
				});
			})(fontOptions[j]);
		}

		document.addEventListener('click', function(e) {
			if (fontPicker && !fontPicker.contains(e.target)) {
				closeFontList();
			}
		});

		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape') {
				closeFontList();
			}
		});
	}

	var form = document.getElementById('acp_groupbadge_edit');

	function setUploadStatus(message, type) {
		if (!uploadStatus) {
			return;
		}

		uploadStatus.textContent = message || '';
		uploadStatus.classList.remove('is-success', 'is-error');
		if (type === 'success') {
			uploadStatus.classList.add('is-success');
		} else if (type === 'error') {
			uploadStatus.classList.add('is-error');
		}
	}

	if (uploadButton && badgeImageInput && form && window.fetch && window.FormData) {
		uploadButton.addEventListener('click', function(e) {
			e.preventDefault();

			if (!badgeImageInput.files || !badgeImageInput.files.length) {
				setUploadStatus(uploadButton.getAttribute('data-lang-no-file') || '', 'error');
				return;
			}

			var formData = new FormData(form);
			formData.append('upload_image', '1');

			uploadButton.disabled = true;
			setUploadStatus(uploadButton.getAttribute('data-lang-uploading') || '', '');

			fetch(form.action, {
				method: 'POST',
				headers: {
					'X-Requested-With': 'XMLHttpRequest'
				},
				body: formData
			})
				.then(function(response) {
					return response.json();
				})
				.then(function(data) {
					if (data && data.success && data.filename) {
						if (imageSelect) {
							var exists = false;
							for (var i = 0; i < imageSelect.options.length; i++) {
								if (imageSelect.options[i].value === data.filename) {
									exists = true;
									break;
								}
							}
							if (!exists) {
								var opt = document.createElement('option');
								opt.value = data.filename;
								opt.textContent = data.filename;
								imageSelect.appendChild(opt);
							}
							imageSelect.value = data.filename;
						}
						badgeImageInput.value = '';
						setUploadStatus(data.message || '', 'success');
						updatePreview();
					} else {
						setUploadStatus((data && data.message) ? data.message : (uploadButton.getAttribute('data-lang-error') || ''), 'error');
					}
				})
				.catch(function() {
					setUploadStatus(uploadButton.getAttribute('data-lang-error') || '', 'error');
				})
				.finally(function() {
					uploadButton.disabled = false;
				});
		});
	}

	if (form) {
		form.addEventListener('reset', function() {
			setTimeout(function() {
				if (fontFamilyInput) {
					setFontSelection(
						fontFamilyInput.getAttribute('data-default-value') || '',
						fontFamilyInput.getAttribute('data-default-label') || ''
					);
				}
				updateVisibility();
				updatePreview();
			}, 0);
		});
	}

	updateVisibility();
	updatePreview();
})(jQuery);
