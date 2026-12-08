<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\service;

use vinny\groupbadge\ext;

/**
* Renders safe HTML markup for active group badges.
*/
class badge_renderer
{
	const DEFAULT_BG_COLOR = '#4a5568';
	const DEFAULT_TEXT_COLOR = '#ffffff';
	const DEFAULT_FONT_SIZE = 12;
	const DEFAULT_BORDER_RADIUS = '20px';

	/** @var badge_manager */
	protected $badge_manager;

	/** @var image_manager */
	protected $image_manager;

	/** @var \phpbb\path_helper */
	protected $path_helper;

	/** @var string */
	protected $root_path;

	/** @var array Per-request rendered HTML cache indexed by group_id */
	protected $rendered_cache = [];

	/**
	* Constructor.
	*
	* @param badge_manager      $badge_manager Badge manager service
	* @param image_manager      $image_manager Image manager service
	* @param \phpbb\path_helper $path_helper   Path helper service
	* @param string             $root_path     phpBB root path
	*/
	public function __construct(
		badge_manager $badge_manager,
		image_manager $image_manager,
		\phpbb\path_helper $path_helper,
		$root_path
	)
	{
		$this->badge_manager = $badge_manager;
		$this->image_manager = $image_manager;
		$this->path_helper = $path_helper;
		$this->root_path = $root_path;
	}

	/**
	* Get the active badge configuration for a group, or null if inactive/unconfigured.
	*
	* @param int $group_id
	* @return array|null
	*/
	public function get_active_badge($group_id)
	{
		$badge = $this->badge_manager->get_badge((int) $group_id);

		if ($badge === null || empty($badge['enabled']) || trim($badge['badge_text']) === '')
		{
			return null;
		}

		return $badge;
	}

	/**
	* Render the badge HTML for a given group ID, or empty string if fallback to standard rank.
	*
	* @param int $group_id
	* @return string
	*/
	public function render_for_group($group_id)
	{
		$group_id = (int) $group_id;

		if ($group_id <= 0)
		{
			return '';
		}

		if (array_key_exists($group_id, $this->rendered_cache))
		{
			return $this->rendered_cache[$group_id];
		}

		$badge = $this->get_active_badge($group_id);

		if ($badge === null)
		{
			$this->rendered_cache[$group_id] = '';
			return '';
		}

		$this->rendered_cache[$group_id] = $this->render($badge);

		return $this->rendered_cache[$group_id];
	}

	/**
	* Render safe HTML markup from a badge data array.
	*
	* @param array $badge
	* @return string
	*/
	public function render(array $badge)
	{
		$group_id = (int) $badge['group_id'];
		$bg_color = $this->resolve_bg_color($badge);
		$text_color = $this->sanitize_hex_color($badge['text_color'], self::DEFAULT_TEXT_COLOR);
		$border_radius = $this->sanitize_border_radius($badge['border_radius']);
		$font_family = $this->sanitize_font_family($badge['font_family']);
		$font_size = $this->sanitize_font_size(isset($badge['font_size']) ? $badge['font_size'] : self::DEFAULT_FONT_SIZE);

		$styles = [
			'background-color: ' . $bg_color,
			'color: ' . $text_color,
			'font-size: ' . $font_size . 'px',
			'border-radius: ' . $border_radius,
		];

		if ($font_family !== '')
		{
			$styles[] = 'font-family: ' . $font_family;
		}

		$icon_position = $this->sanitize_icon_position(isset($badge['icon_position']) ? $badge['icon_position'] : 'left');
		$is_outside = ($icon_position === 'outside_left' || $icon_position === 'outside_right');
		$icon_html = $this->render_icon($badge, $is_outside, $bg_color);
		$text_html = '<span class="groupbadge-text">' . htmlspecialchars($badge['badge_text'], ENT_QUOTES, 'UTF-8') . '</span>';
		$style_attr = htmlspecialchars(implode('; ', $styles) . ';', ENT_QUOTES, 'UTF-8');

		if ($is_outside && $icon_html !== '')
		{
			$badge_html = '<span class="groupbadge groupbadge-group-' . $group_id . '" style="' . $style_attr . '">'
				. $text_html
				. '</span>';
			$wrap_style = ' style="font-size: ' . $font_size . 'px;"';

			if ($icon_position === 'outside_right')
			{
				return '<span class="groupbadge-wrap"' . $wrap_style . '>' . $badge_html . $icon_html . '</span>';
			}

			return '<span class="groupbadge-wrap"' . $wrap_style . '>' . $icon_html . $badge_html . '</span>';
		}

		$inner_html = ($icon_position === 'right') ? ($text_html . $icon_html) : ($icon_html . $text_html);

		return '<span class="groupbadge groupbadge-group-' . $group_id . '" style="' . $style_attr . '">'
			. $inner_html
			. '</span>';
	}

	/**
	* Render the icon HTML (Font Awesome or local image) if configured.
	*
	* @param array  $badge
	* @param bool   $is_outside Whether the icon is rendered outside the badge pill
	* @param string $bg_color   Resolved badge background color (used to tint outside FA icons)
	* @return string
	*/
	protected function render_icon(array $badge, $is_outside = false, $bg_color = self::DEFAULT_BG_COLOR)
	{
		$icon_type = isset($badge['icon_type']) ? (string) $badge['icon_type'] : 'none';
		$icon_value = isset($badge['icon_value']) ? trim((string) $badge['icon_value']) : '';

		if ($icon_type === 'fa' && $icon_value !== '')
		{
			$fa_classes = trim(preg_replace('/[^a-z0-9\-\s]/i', '', $icon_value));

			if ($fa_classes !== '')
			{
				$extra_class = $is_outside ? ' groupbadge-icon groupbadge-icon-outside' : ' groupbadge-icon';
				$style = $is_outside ? ' style="color: ' . htmlspecialchars($bg_color, ENT_QUOTES, 'UTF-8') . ';"' : '';

				return '<i class="icon ' . htmlspecialchars($fa_classes, ENT_QUOTES, 'UTF-8') . $extra_class . '"' . $style . ' aria-hidden="true"></i>';
			}
		}
		else if ($icon_type === 'image' && $icon_value !== '' && $this->image_manager->is_valid_filename($icon_value))
		{
			$src = $this->path_helper->update_web_root_path($this->root_path . ext::IMAGES_DIR . '/' . $icon_value);
			$img_class = $is_outside ? 'groupbadge-img groupbadge-img-outside' : 'groupbadge-img';

			return '<img src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" alt="" class="' . $img_class . '" />';
		}

		return '';
	}

	/**
	* Sanitize the icon position value.
	*
	* @param string $position
	* @return string
	*/
	protected function sanitize_icon_position($position)
	{
		$allowed = ['left', 'right', 'outside_left', 'outside_right'];

		return in_array($position, $allowed, true) ? $position : 'left';
	}

	/**
	* Resolve the badge background color (custom bg_color or fallback to group_colour).
	*
	* @param array $badge
	* @return string
	*/
	protected function resolve_bg_color(array $badge)
	{
		if (!empty($badge['bg_color']) && preg_match('/^#[0-9a-f]{6}$/i', $badge['bg_color']))
		{
			return strtolower($badge['bg_color']);
		}

		$group_colour = isset($badge['group_colour']) ? ltrim(trim((string) $badge['group_colour']), '#') : '';
		if (preg_match('/^[0-9a-f]{6}$/i', $group_colour))
		{
			return '#' . strtolower($group_colour);
		}

		return self::DEFAULT_BG_COLOR;
	}

	/**
	* Sanitize a hex color string.
	*
	* @param string $color
	* @param string $default
	* @return string
	*/
	protected function sanitize_hex_color($color, $default)
	{
		$color = trim((string) $color);

		return preg_match('/^#[0-9a-f]{6}$/i', $color) ? strtolower($color) : $default;
	}

	/**
	* Sanitize a CSS border-radius value.
	*
	* @param string $value
	* @return string
	*/
	protected function sanitize_border_radius($value)
	{
		$value = trim((string) $value);

		if ($value !== '' && preg_match('/^\d+(?:\.\d+)?(?:px|em|rem|%)(?:\s+\d+(?:\.\d+)?(?:px|em|rem|%)){0,3}$/', $value))
		{
			return $value;
		}

		return self::DEFAULT_BORDER_RADIUS;
	}

	/**
	* Sanitize a font size value in pixels (9 to 20).
	*
	* @param int|string $value
	* @return int
	*/
	protected function sanitize_font_size($value)
	{
		$size = (int) $value;

		if ($size >= 9 && $size <= 20)
		{
			return $size;
		}

		return self::DEFAULT_FONT_SIZE;
	}

	/**
	* Sanitize a CSS font-family value.
	*
	* @param string $value
	* @return string
	*/
	protected function sanitize_font_family($value)
	{
		$value = trim((string) $value);

		if ($value !== '' && strlen($value) <= 100 && preg_match('/^[a-zA-Z0-9\s,\-\'"]+$/', $value))
		{
			return $value;
		}

		return '';
	}
}
