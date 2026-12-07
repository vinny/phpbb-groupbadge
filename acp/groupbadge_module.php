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
* Group Badge ACP module.
*/
class groupbadge_module
{
	/** @var string */
	public $page_title;

	/** @var string */
	public $tpl_name;

	/** @var string */
	public $u_action;

	/**
	* Main ACP module entry point.
	*
	* @param int    $id   The module ID
	* @param string $mode The module mode
	* @return void
	*/
	public function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbb\language\language $language */
		$language = $phpbb_container->get('language');
		$language->add_lang('acp_groupbadge', 'vinny/groupbadge');

		/** @var \vinny\groupbadge\controller\acp_controller $acp_controller */
		$acp_controller = $phpbb_container->get('vinny.groupbadge.acp.controller');

		$this->tpl_name = 'acp_groupbadge';
		$this->page_title = $language->lang('ACP_GROUPBADGE_TITLE');

		$acp_controller->set_page_url($this->u_action);
		$acp_controller->handle($id, $mode);
	}
}
