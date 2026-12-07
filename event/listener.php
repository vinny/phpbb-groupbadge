<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use vinny\groupbadge\service\badge_manager;
use vinny\groupbadge\service\badge_renderer;

/**
* Event listener for replacing phpBB ranks with configured group badges.
*/
class listener implements EventSubscriberInterface
{
	/** @var badge_manager */
	protected $badge_manager;

	/** @var badge_renderer */
	protected $badge_renderer;

	/**
	* Constructor.
	*
	* @param badge_manager  $badge_manager  Badge manager service
	* @param badge_renderer $badge_renderer Badge renderer service
	*/
	public function __construct(badge_manager $badge_manager, badge_renderer $badge_renderer)
	{
		$this->badge_manager = $badge_manager;
		$this->badge_renderer = $badge_renderer;
	}

	/**
	* {@inheritdoc}
	*/
	public static function getSubscribedEvents()
	{
		return [
			'core.get_user_rank_after'				=> 'replace_user_rank',
			'core.get_group_rank_after'				=> 'replace_group_rank',
			'core.delete_group_after'				=> 'cleanup_deleted_group',
			'core.acp_manage_group_request_data'	=> 'clear_cache_on_group_update',
		];
	}

	/**
	* Replace the user's standard rank with their default group's active badge.
	*
	* Falls back to the standard phpBB rank when the default group has no active badge.
	*
	* @param \phpbb\event\data $event
	* @return void
	*/
	public function replace_user_rank(\phpbb\event\data $event)
	{
		$user_data = $event['user_data'];

		if (empty($user_data['group_id']))
		{
			return;
		}

		$badge_html = $this->badge_renderer->render_for_group((int) $user_data['group_id']);

		if ($badge_html === '')
		{
			return;
		}

		$user_rank_data = $event['user_rank_data'];
		$user_rank_data['title'] = '';
		$user_rank_data['img'] = $badge_html;
		$user_rank_data['img_src'] = '';
		$event['user_rank_data'] = $user_rank_data;
	}

	/**
	* Replace the group's standard rank on group overview pages with its active badge.
	*
	* @param \phpbb\event\data $event
	* @return void
	*/
	public function replace_group_rank(\phpbb\event\data $event)
	{
		$group_data = $event['group_data'];

		if (empty($group_data['group_id']))
		{
			return;
		}

		$badge_html = $this->badge_renderer->render_for_group((int) $group_data['group_id']);

		if ($badge_html === '')
		{
			return;
		}

		$group_rank_data = $event['group_rank_data'];
		$group_rank_data['title'] = '';
		$group_rank_data['img'] = $badge_html;
		$group_rank_data['img_src'] = '';
		$event['group_rank_data'] = $group_rank_data;
	}

	/**
	* Remove orphan badge records when a group is deleted from the board.
	*
	* @param \phpbb\event\data $event
	* @return void
	*/
	public function cleanup_deleted_group(\phpbb\event\data $event)
	{
		if (!empty($event['group_id']))
		{
			$this->badge_manager->delete_badge((int) $event['group_id']);
		}
	}

	/**
	* Invalidate cached badge data when group settings (such as group color) are updated.
	*
	* @param \phpbb\event\data $event
	* @return void
	*/
	public function clear_cache_on_group_update(\phpbb\event\data $event)
	{
		if (!empty($event['update']))
		{
			$this->badge_manager->clear_cache();
		}
	}
}
