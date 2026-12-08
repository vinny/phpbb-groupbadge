<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\tests\functional;

/**
* @group functional
*/
class acp_groupbadge_test extends \phpbb_functional_test_case
{
	protected static function setup_extensions()
	{
		return ['vinny/groupbadge'];
	}

	public function test_acp_module_lists_groups_and_saves_badge()
	{
		$this->login();
		$this->admin_login();
		$this->add_lang_ext('vinny/groupbadge', ['info_acp_groupbadge', 'acp_groupbadge']);

		$crawler = self::request('GET', 'adm/index.php?i=-vinny-groupbadge-acp-groupbadge_module&mode=manage&sid=' . $this->sid);
		$this->assertStringContainsString($this->lang('ACP_GROUPBADGE_TITLE'), $crawler->filter('#main h1')->text());
		$this->assertGreaterThan(0, $crawler->filter('table.groupbadge-acp-table tbody tr')->count());

		// Open edit form for Administrators group (group_id = 5)
		$crawler = self::request('GET', 'adm/index.php?i=-vinny-groupbadge-acp-groupbadge_module&mode=manage&action=edit&group_id=5&sid=' . $this->sid);
		$form = $crawler->selectButton($this->lang('SUBMIT'))->form([
			'badge_text'		=> 'Admin Badge',
			'enabled'			=> 1,
			'icon_type'			=> 'fa',
			'icon_value_fa'		=> 'fa-shield',
			'icon_position'		=> 'left',
			'use_group_color'	=> 1,
			'text_color'		=> '#ffffff',
			'font_family'		=> '',
			'font_size'			=> 12,
			'border_radius'		=> 20,
		]);

		$crawler = self::submit($form);
		$this->assertStringContainsString($this->lang('ACP_GROUPBADGE_SAVED'), $crawler->filter('.successbox')->text());

		// Verify badge renders on the default welcome topic instead of standard rank
		$crawler = self::request('GET', 'viewtopic.php?t=1');
		$this->assertStringContainsString('groupbadge-group-5', $this->get_content());
		$this->assertStringContainsString('Admin Badge', $crawler->filter('.groupbadge-group-5 .groupbadge-text')->text());
	}
}
