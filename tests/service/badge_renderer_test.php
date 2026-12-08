<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\tests\service;

use vinny\groupbadge\service\badge_manager;
use vinny\groupbadge\service\badge_renderer;
use vinny\groupbadge\service\image_manager;

class badge_renderer_test extends \phpbb_test_case
{
	/** @var \PHPUnit\Framework\MockObject\MockObject */
	protected $badge_manager;

	/** @var \PHPUnit\Framework\MockObject\MockObject */
	protected $image_manager;

	/** @var \PHPUnit\Framework\MockObject\MockObject */
	protected $path_helper;

	/** @var badge_renderer */
	protected $renderer;

	public function setUp(): void
	{
		parent::setUp();

		$this->badge_manager = $this->getMockBuilder(badge_manager::class)
			->disableOriginalConstructor()
			->getMock();

		$this->image_manager = $this->getMockBuilder(image_manager::class)
			->disableOriginalConstructor()
			->getMock();

		$this->path_helper = $this->getMockBuilder(\phpbb\path_helper::class)
			->disableOriginalConstructor()
			->getMock();

		$this->path_helper->method('update_web_root_path')
			->willReturnArgument(0);

		$this->renderer = new badge_renderer(
			$this->badge_manager,
			$this->image_manager,
			$this->path_helper,
			'./'
		);
	}

	public function test_render_for_group_returns_empty_when_unconfigured()
	{
		$this->badge_manager->expects($this->once())
			->method('get_badge')
			->with(5)
			->willReturn(null);

		$this->assertSame('', $this->renderer->render_for_group(5));
	}

	public function test_render_for_group_returns_empty_when_disabled()
	{
		$this->badge_manager->expects($this->once())
			->method('get_badge')
			->with(5)
			->willReturn([
				'group_id'		=> 5,
				'badge_text'	=> 'Admin',
				'icon_type'		=> 'fa',
				'icon_value'	=> 'fa-shield',
				'icon_position'	=> 'left',
				'bg_color'		=> '#aa0000',
				'text_color'	=> '#ffffff',
				'font_family'	=> '',
				'font_size'		=> 12,
				'border_radius'	=> '20px',
				'enabled'		=> false,
				'group_colour'	=> 'AA0000',
			]);

		$this->assertSame('', $this->renderer->render_for_group(5));
	}

	public function test_render_with_fa_icon_left_and_group_colour_fallback()
	{
		$html = $this->renderer->render([
			'group_id'		=> 5,
			'badge_text'	=> 'Admin',
			'icon_type'		=> 'fa',
			'icon_value'	=> 'fa-shield',
			'icon_position'	=> 'left',
			'bg_color'		=> '',
			'text_color'	=> '#ffffff',
			'font_family'	=> '',
			'font_size'		=> 12,
			'border_radius'	=> '20px',
			'enabled'		=> true,
			'group_colour'	=> 'AA0000',
		]);

		$this->assertStringContainsString('class="groupbadge groupbadge-group-5"', $html);
		$this->assertStringContainsString('background-color: #aa0000;', $html);
		$this->assertStringContainsString('font-size: 12px;', $html);
		$this->assertStringContainsString('<i class="icon fa-shield groupbadge-icon" aria-hidden="true"></i><span class="groupbadge-text">Admin</span>', $html);
	}

	public function test_render_with_fa_icon_right()
	{
		$html = $this->renderer->render([
			'group_id'		=> 4,
			'badge_text'	=> 'Moderator',
			'icon_type'		=> 'fa',
			'icon_value'	=> 'fa-star',
			'icon_position'	=> 'right',
			'bg_color'		=> '#00aa00',
			'text_color'	=> '#ffffff',
			'font_family'	=> 'Verdana, Geneva, sans-serif',
			'font_size'		=> 14,
			'border_radius'	=> '8px',
			'enabled'		=> true,
			'group_colour'	=> '',
		]);

		$this->assertStringContainsString('<span class="groupbadge-text">Moderator</span><i class="icon fa-star groupbadge-icon" aria-hidden="true"></i>', $html);
		$this->assertStringContainsString('font-size: 14px;', $html);
		$this->assertStringContainsString('font-family: Verdana, Geneva, sans-serif;', $html);
	}

	public function test_render_with_outside_image_right()
	{
		$this->image_manager->expects($this->once())
			->method('is_valid_filename')
			->with('rank_icon.png')
			->willReturn(true);

		$html = $this->renderer->render([
			'group_id'		=> 8,
			'badge_text'	=> 'Confrade',
			'icon_type'		=> 'image',
			'icon_value'	=> 'rank_icon.png',
			'icon_position'	=> 'outside_right',
			'bg_color'		=> '#f95d2b',
			'text_color'	=> '#ffffff',
			'font_family'	=> '',
			'font_size'		=> 13,
			'border_radius'	=> '20px',
			'enabled'		=> true,
			'group_colour'	=> '',
		]);

		$this->assertStringContainsString('<span class="groupbadge-wrap" style="font-size: 13px;">', $html);
		$this->assertStringContainsString('</span><img src="./images/vinny_groupbadge/rank_icon.png" alt="" class="groupbadge-img groupbadge-img-outside" /></span>', $html);
	}

	public function test_render_escapes_xss_and_sanitizes_invalid_css()
	{
		$html = $this->renderer->render([
			'group_id'		=> 2,
			'badge_text'	=> '<script>alert(1)</script>',
			'icon_type'		=> 'none',
			'icon_value'	=> '',
			'icon_position'	=> 'invalid_pos',
			'bg_color'		=> 'javascript:alert(1)',
			'text_color'	=> 'red;expression(1)',
			'font_family'	=> 'Arial; background: url(x)',
			'font_size'		=> 999,
			'border_radius'	=> '10px; color: red',
			'enabled'		=> true,
			'group_colour'	=> '',
		]);

		$this->assertStringNotContainsString('<script>', $html);
		$this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
		$this->assertStringContainsString('background-color: #4a5568;', $html);
		$this->assertStringContainsString('color: #ffffff;', $html);
		$this->assertStringContainsString('font-size: 12px;', $html);
		$this->assertStringContainsString('border-radius: 20px;', $html);
		$this->assertStringNotContainsString('font-family:', $html);
	}
}
