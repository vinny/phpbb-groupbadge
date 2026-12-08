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
* ACP module installation migration for Group Badge.
*/
class install_acp_module extends \phpbb\db\migration\migration
{
	/**
	* {@inheritdoc}
	*/
	public static function depends_on()
	{
		return [
			'\vinny\groupbadge\migrations\v100\install_schema',
		];
	}

	/**
	* {@inheritdoc}
	*/
	public function effectively_installed()
	{
		$sql = 'SELECT module_id
			FROM ' . $this->table_prefix . "modules
			WHERE module_class = 'acp'
				AND module_langname = 'ACP_GROUPBADGE_TITLE'";
		$result = $this->db->sql_query($sql);
		$module_id = (int) $this->db->sql_fetchfield('module_id');
		$this->db->sql_freeresult($result);

		return $module_id > 0;
	}

	/**
	* {@inheritdoc}
	*/
	public function update_data()
	{
		return [
			['module.add', [
				'acp',
				'ACP_CAT_DOT_MODS',
				'ACP_GROUPBADGE_TITLE',
			]],
			['module.add', [
				'acp',
				'ACP_GROUPBADGE_TITLE',
				[
					'module_basename'	=> '\vinny\groupbadge\acp\groupbadge_module',
					'modes'				=> ['manage'],
				],
			]],
		];
	}

	/**
	* {@inheritdoc}
	*/
	public function revert_data()
	{
		return [
			['module.remove', [
				'acp',
				'ACP_GROUPBADGE_TITLE',
				[
					'module_basename'	=> '\vinny\groupbadge\acp\groupbadge_module',
					'modes'				=> ['manage'],
				],
			]],
			['module.remove', [
				'acp',
				'ACP_CAT_DOT_MODS',
				'ACP_GROUPBADGE_TITLE',
			]],
		];
	}
}
