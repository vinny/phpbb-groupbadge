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

		$styles = [
			'background-color: ' . $bg_color,
			'color: ' . $text_color,
			'border-radius: ' . $border_radius,
		];

		if ($font_family !== '')
		{
			$styles[] = 'font-family: ' . $font_family;
		}

		$icon_html = $this->render_icon($badge);
		$text_html = '<span class="groupbadge-text">' . htmlspecialchars($badge['badge_text'], ENT_QUOTES, 'UTF-8') . '</span>';

		return '<span class="groupbadge groupbadge-group-' . $group_id . '" style="' . htmlspecialchars(implode('; ', $styles) . ';', ENT_QUOTES, 'UTF-8') . '">'
			. $icon_html
			. $text_html
			. '</span>';
	}

	/**
	* Render the icon HTML (Font Awesome or local image) if configured.
	*
	* @param array $badge
	* @return string
	*/
	protected function render_icon(array $badge)
	{
		$icon_type = isset($badge['icon_type']) ? (string) $badge['icon_type'] : 'none';
		$icon_value = isset($badge['icon_value']) ? trim((string) $badge['icon_value']) : '';

		if ($icon_type === 'fa' && $icon_value !== '')
		{
			$fa_classes = trim(preg_replace('/[^a-z0-9\-\s]/i', '', $icon_value));

			if ($fa_classes !== '')
			{
				return '<i class="icon ' . htmlspecialchars($fa_classes, ENT_QUOTES, 'UTF-8') . ' fa-fw groupbadge-icon" aria-hidden="true"></i>';
			}
		}
		else if ($icon_type === 'image' && $icon_value !== '' && $this->image_manager->is_valid_filename($icon_value))
		{
			$src = $this->path_helper->update_web_root_path($this->root_path . ext::IMAGES_DIR . '/' . $icon_value);

			return '<img src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" alt="" class="groupbadge-img" />';
		}

		return '';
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
