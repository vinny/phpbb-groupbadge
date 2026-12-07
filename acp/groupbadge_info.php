<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\acp;

/**
* Group Badge ACP module info.
*/
class groupbadge_info
{
	/**
	* Return ACP module definition.
	*
	* @return array
	*/
	public function module()
	{
		return [
			'filename'	=> '\vinny\groupbadge\acp\groupbadge_module',
			'title'		=> 'ACP_GROUPBADGE_TITLE',
			'modes'		=> [
				'manage'	=> [
					'title'	=> 'ACP_GROUPBADGE_MANAGE',
					'auth'	=> 'ext_vinny/groupbadge && acl_a_group',
					'cat'	=> ['ACP_GROUPBADGE_TITLE'],
				],
			],
		];
	}
}
