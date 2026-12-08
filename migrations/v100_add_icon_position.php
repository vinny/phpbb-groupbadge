<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\migrations;

/**
* Add icon_position column to phpbb_groupbadge table.
*/
class v100_add_icon_position extends \phpbb\db\migration\migration
{
	/**
	* {@inheritdoc}
	*/
	public static function depends_on()
	{
		return [
			'\vinny\groupbadge\migrations\install_acp_module',
		];
	}

	/**
	* {@inheritdoc}
	*/
	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'groupbadge', 'icon_position');
	}

	/**
	* {@inheritdoc}
	*/
	public function update_schema()
	{
		return [
			'add_columns' => [
				$this->table_prefix . 'groupbadge' => [
					'icon_position'	=> ['VCHAR:20', 'left'],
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
			'drop_columns' => [
				$this->table_prefix . 'groupbadge' => [
					'icon_position',
				],
			],
		];
	}
}
