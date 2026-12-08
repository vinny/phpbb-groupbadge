<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\tests\event;

use vinny\groupbadge\event\listener;
use vinny\groupbadge\service\badge_manager;
use vinny\groupbadge\service\badge_renderer;

class listener_test extends \phpbb_test_case
{
	/** @var \PHPUnit\Framework\MockObject\MockObject */
	protected $badge_manager;

	/** @var \PHPUnit\Framework\MockObject\MockObject */
	protected $badge_renderer;

	/** @var listener */
	protected $listener;

	public function setUp(): void
	{
		parent::setUp();

		$this->badge_manager = $this->getMockBuilder(badge_manager::class)
			->disableOriginalConstructor()
			->getMock();

		$this->badge_renderer = $this->getMockBuilder(badge_renderer::class)
			->disableOriginalConstructor()
			->getMock();

		$this->listener = new listener($this->badge_manager, $this->badge_renderer);
	}

	public function test_get_subscribed_events()
	{
		$events = listener::getSubscribedEvents();

		$this->assertArrayHasKey('core.get_user_rank_after', $events);
		$this->assertArrayHasKey('core.get_group_rank_after', $events);
		$this->assertArrayHasKey('core.delete_group_after', $events);
		$this->assertArrayHasKey('core.acp_manage_group_request_data', $events);
	}

	public function test_replace_user_rank_replaces_title_and_image_when_badge_active()
	{
		$badge_html = '<span class="groupbadge groupbadge-group-5">Admin</span>';

		$this->badge_renderer->expects($this->once())
			->method('render_for_group')
			->with(5)
			->willReturn($badge_html);

		$event = new \phpbb\event\data([
			'user_data'			=> ['group_id' => 5],
			'user_rank_data'	=> [
				'title'		=> 'Site Admin',
				'img'		=> '<img src="rank.png" />',
				'img_src'	=> 'rank.png',
			],
		]);

		$this->listener->replace_user_rank($event);

		$this->assertSame('', $event['user_rank_data']['title']);
		$this->assertSame($badge_html, $event['user_rank_data']['img']);
		$this->assertSame('', $event['user_rank_data']['img_src']);
	}

	public function test_replace_user_rank_falls_back_to_standard_rank_when_no_badge()
	{
		$this->badge_renderer->expects($this->once())
			->method('render_for_group')
			->with(2)
			->willReturn('');

		$original = [
			'title'		=> 'Regular Member',
			'img'		=> '<img src="member.png" />',
			'img_src'	=> 'member.png',
		];

		$event = new \phpbb\event\data([
			'user_data'			=> ['group_id' => 2],
			'user_rank_data'	=> $original,
		]);

		$this->listener->replace_user_rank($event);

		$this->assertSame($original, $event['user_rank_data']);
	}

	public function test_replace_group_rank_replaces_when_badge_active()
	{
		$badge_html = '<span class="groupbadge groupbadge-group-4">Mod</span>';

		$this->badge_renderer->expects($this->once())
			->method('render_for_group')
			->with(4)
			->willReturn($badge_html);

		$event = new \phpbb\event\data([
			'group_data'		=> ['group_id' => 4],
			'group_rank_data'	=> [
				'title'		=> 'Moderator',
				'img'		=> '<img src="mod.png" />',
				'img_src'	=> 'mod.png',
			],
		]);

		$this->listener->replace_group_rank($event);

		$this->assertSame('', $event['group_rank_data']['title']);
		$this->assertSame($badge_html, $event['group_rank_data']['img']);
		$this->assertSame('', $event['group_rank_data']['img_src']);
	}

	public function test_cleanup_deleted_group_removes_badge()
	{
		$this->badge_manager->expects($this->once())
			->method('delete_badge')
			->with(9);

		$event = new \phpbb\event\data([
			'group_id'	=> 9,
		]);

		$this->listener->cleanup_deleted_group($event);
	}

	public function test_clear_cache_on_group_update()
	{
		$this->badge_manager->expects($this->once())
			->method('clear_cache');

		$event = new \phpbb\event\data([
			'update'	=> true,
		]);

		$this->listener->clear_cache_on_group_update($event);
	}
}
