<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\migrations\v100;

/**
* Database schema migration for Group Badge.
*/
class install_schema extends \phpbb\db\migration\migration
{
	/**
	* {@inheritdoc}
	*/
	public static function depends_on()
	{
		return [
			'\phpbb\db\migration\data\v330\v330',
		];
	}

	/**
	* {@inheritdoc}
	*/
	public function effectively_installed()
	{
		return $this->db_tools->sql_table_exists($this->table_prefix . 'groupbadge');
	}

	/**
	* {@inheritdoc}
	*/
	public function update_schema()
	{
		return [
			'add_tables' => [
				$this->table_prefix . 'groupbadge' => [
					'COLUMNS' => [
						'group_id'		=> ['UINT', 0],
						'badge_text'	=> ['VCHAR_UNI:100', ''],
						'icon_type'		=> ['VCHAR:10', 'fa'],
						'icon_value'	=> ['VCHAR:255', ''],
						'icon_position'	=> ['VCHAR:20', 'left'],
						'bg_color'		=> ['VCHAR:7', ''],
						'text_color'	=> ['VCHAR:7', '#ffffff'],
						'font_family'	=> ['VCHAR:100', ''],
						'font_size'		=> ['USINT', 12],
						'border_radius'	=> ['VCHAR:20', '20px'],
						'enabled'		=> ['BOOL', 1],
					],
					'PRIMARY_KEY' => 'group_id',
				],
			],
		];
	}

	/**
	* {@inheritdoc}
	*/
	public function revert_schema()
	{
		return [
			'drop_tables' => [
				$this->table_prefix . 'groupbadge',
			],
		];
	}
}
