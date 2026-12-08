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

/**
* Manages CRUD operations and caching for group badges.
*/
class badge_manager
{
	const CACHE_KEY = '_vinny_groupbadge_badges';

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var \phpbb\group\helper */
	protected $group_helper;

	/** @var string */
	protected $groupbadge_table;

	/**
	* Constructor.
	*
	* @param \phpbb\db\driver\driver_interface    $db               Database driver
	* @param \phpbb\cache\driver\driver_interface $cache            Cache driver
	* @param \phpbb\group\helper                  $group_helper     Group helper
	* @param string                               $groupbadge_table Group badge table name
	*/
	public function __construct(
		\phpbb\db\driver\driver_interface $db,
		\phpbb\cache\driver\driver_interface $cache,
		\phpbb\group\helper $group_helper,
		$groupbadge_table
	)
	{
		$this->db = $db;
		$this->cache = $cache;
		$this->group_helper = $group_helper;
		$this->groupbadge_table = $groupbadge_table;
	}

	/**
	* Get all configured badges indexed by group_id (cached).
	*
	* @return array
	*/
	public function get_all_badges()
	{
		$badges = $this->cache->get(self::CACHE_KEY);

		if ($badges === false)
		{
			$badges = [];

			$sql = 'SELECT gb.group_id, gb.badge_text, gb.icon_type, gb.icon_value, gb.icon_position,
					gb.bg_color, gb.text_color, gb.font_family, gb.font_size, gb.border_radius, gb.enabled,
					g.group_colour
				FROM ' . $this->groupbadge_table . ' gb
				INNER JOIN ' . GROUPS_TABLE . ' g
					ON g.group_id = gb.group_id';
			$result = $this->db->sql_query($sql);

			while ($row = $this->db->sql_fetchrow($result))
			{
				$group_id = (int) $row['group_id'];
				$badges[$group_id] = [
					'group_id'		=> $group_id,
					'badge_text'	=> (string) $row['badge_text'],
					'icon_type'		=> (string) $row['icon_type'],
					'icon_value'	=> (string) $row['icon_value'],
					'icon_position'	=> !empty($row['icon_position']) ? (string) $row['icon_position'] : 'left',
					'bg_color'		=> (string) $row['bg_color'],
					'text_color'	=> (string) $row['text_color'],
					'font_family'	=> (string) $row['font_family'],
					'font_size'		=> !empty($row['font_size']) ? (int) $row['font_size'] : 12,
					'border_radius'	=> (string) $row['border_radius'],
					'enabled'		=> (bool) $row['enabled'],
					'group_colour'	=> (string) $row['group_colour'],
				];
			}
			$this->db->sql_freeresult($result);

			$this->cache->put(self::CACHE_KEY, $badges);
		}

		return $badges;
	}

	/**
	* Get a single badge configuration by group ID.
	*
	* @param int $group_id
	* @return array|null
	*/
	public function get_badge($group_id)
	{
		$badges = $this->get_all_badges();
		$group_id = (int) $group_id;

		return isset($badges[$group_id]) ? $badges[$group_id] : null;
	}

	/**
	* Get a single group row from phpbb_groups.
	*
	* @param int $group_id
	* @return array|null
	*/
	public function get_group($group_id)
	{
		$sql = 'SELECT group_id, group_name, group_type, group_colour
			FROM ' . GROUPS_TABLE . '
			WHERE group_id = ' . (int) $group_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row)
		{
			return null;
		}

		$row['group_id'] = (int) $row['group_id'];
		$row['group_display_name'] = $this->group_helper->get_name($row['group_name']);

		return $row;
	}

	/**
	* Get all board groups merged with their badge configuration (if any).
	*
	* @return array
	*/
	public function get_groups_with_badges()
	{
		$badges = $this->get_all_badges();
		$groups = [];

		$sql = 'SELECT group_id, group_name, group_type, group_colour
			FROM ' . GROUPS_TABLE . '
			ORDER BY group_type DESC, group_name ASC';
		$result = $this->db->sql_query($sql);

		while ($row = $this->db->sql_fetchrow($result))
		{
			$group_id = (int) $row['group_id'];
			$groups[] = [
				'group_id'				=> $group_id,
				'group_name'			=> (string) $row['group_name'],
				'group_display_name'	=> $this->group_helper->get_name($row['group_name']),
				'group_type'			=> (int) $row['group_type'],
				'group_colour'			=> (string) $row['group_colour'],
				'badge'					=> isset($badges[$group_id]) ? $badges[$group_id] : null,
			];
		}
		$this->db->sql_freeresult($result);

		return $groups;
	}

	/**
	* Save (insert or update) a group badge configuration.
	*
	* @param int   $group_id Group ID
	* @param array $data     Validated badge fields
	* @return void
	*/
	public function save_badge($group_id, array $data)
	{
		$group_id = (int) $group_id;

		$sql_ary = [
			'badge_text'	=> (string) $data['badge_text'],
			'icon_type'		=> (string) $data['icon_type'],
			'icon_value'	=> (string) $data['icon_value'],
			'icon_position'	=> isset($data['icon_position']) ? (string) $data['icon_position'] : 'left',
			'bg_color'		=> (string) $data['bg_color'],
			'text_color'	=> (string) $data['text_color'],
			'font_family'	=> (string) $data['font_family'],
			'font_size'		=> isset($data['font_size']) ? (int) $data['font_size'] : 12,
			'border_radius'	=> (string) $data['border_radius'],
			'enabled'		=> (int) !empty($data['enabled']),
		];

		$existing = $this->get_badge($group_id);

		if ($existing !== null)
		{
			$sql = 'UPDATE ' . $this->groupbadge_table . '
				SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
				WHERE group_id = ' . (int) $group_id;
			$this->db->sql_query($sql);
		}
		else
		{
			$sql_ary['group_id'] = $group_id;
			$sql = 'INSERT INTO ' . $this->groupbadge_table . ' ' . $this->db->sql_build_array('INSERT', $sql_ary);
			$this->db->sql_query($sql);
		}

		$this->clear_cache();
	}

	/**
	* Delete a group badge configuration.
	*
	* @param int $group_id
	* @return void
	*/
	public function delete_badge($group_id)
	{
		$sql = 'DELETE FROM ' . $this->groupbadge_table . '
			WHERE group_id = ' . (int) $group_id;
		$this->db->sql_query($sql);

		$this->clear_cache();
	}

	/**
	* Toggle a configured badge's enabled state.
	*
	* @param int $group_id
	* @return bool|null New enabled state, or null if badge does not exist
	*/
	public function toggle_badge($group_id)
	{
		$badge = $this->get_badge($group_id);

		if ($badge === null)
		{
			return null;
		}

		$new_state = !$badge['enabled'];

		$sql = 'UPDATE ' . $this->groupbadge_table . '
			SET enabled = ' . (int) $new_state . '
			WHERE group_id = ' . (int) $group_id;
		$this->db->sql_query($sql);

		$this->clear_cache();

		return $new_state;
	}

	/**
	* Check whether an uploaded image filename is still referenced by any badge.
	*
	* @param string $filename
	* @param int    $exclude_group_id Optional group ID to exclude from the check
	* @return bool
	*/
	public function is_image_in_use($filename, $exclude_group_id = 0)
	{
		$sql = 'SELECT COUNT(group_id) AS ref_count
			FROM ' . $this->groupbadge_table . "
			WHERE icon_type = 'image'
				AND icon_value = '" . $this->db->sql_escape($filename) . "'
				AND group_id <> " . (int) $exclude_group_id;
		$result = $this->db->sql_query($sql);
		$count = (int) $this->db->sql_fetchfield('ref_count');
		$this->db->sql_freeresult($result);

		return $count > 0;
	}

	/**
	* Destroy the cached group badges map.
	*
	* @return void
	*/
	public function clear_cache()
	{
		$this->cache->destroy(self::CACHE_KEY);
	}
}
