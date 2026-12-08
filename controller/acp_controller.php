<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\controller;

use vinny\groupbadge\ext;
use vinny\groupbadge\service\badge_manager;
use vinny\groupbadge\service\image_manager;

/**
* Group Badge ACP controller.
*/
class acp_controller
{
	const FORM_KEY = 'vinny_groupbadge_acp';

	/** @var array Supported web-safe font families */
	const FONT_OPTIONS = [
		''														=> 'ACP_GROUPBADGE_FONT_DEFAULT',
		'Arial, Helvetica, sans-serif'							=> 'Arial',
		'Verdana, Geneva, sans-serif'							=> 'Verdana',
		'Tahoma, Geneva, sans-serif'							=> 'Tahoma',
		"'Trebuchet MS', Helvetica, sans-serif"					=> 'Trebuchet MS',
		"'Segoe UI', Tahoma, sans-serif"						=> 'Segoe UI',
		'Georgia, serif'										=> 'Georgia',
		"'Times New Roman', Times, serif"						=> 'Times New Roman',
		"'Palatino Linotype', 'Book Antiqua', Palatino, serif"	=> 'Palatino',
		"'Courier New', Courier, monospace"						=> 'Courier New',
		"'Lucida Console', Monaco, monospace"					=> 'Lucida Console',
		'Impact, Charcoal, sans-serif'							=> 'Impact',
	];

	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\log\log */
	protected $log;

	/** @var \phpbb\request\request */
	protected $request;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var badge_manager */
	protected $badge_manager;

	/** @var image_manager */
	protected $image_manager;

	/** @var string */
	protected $root_path;

	/** @var string */
	protected $u_action;

	/**
	* Constructor.
	*
	* @param \phpbb\auth\auth         $auth          Auth object
	* @param \phpbb\language\language $language      Language object
	* @param \phpbb\log\log           $log           Log object
	* @param \phpbb\request\request   $request       Request object
	* @param \phpbb\template\template $template      Template object
	* @param \phpbb\user              $user          User object
	* @param badge_manager            $badge_manager Badge manager service
	* @param image_manager            $image_manager Image manager service
	* @param string                   $root_path     phpBB root path
	*/
	public function __construct(
		\phpbb\auth\auth $auth,
		\phpbb\language\language $language,
		\phpbb\log\log $log,
		\phpbb\request\request $request,
		\phpbb\template\template $template,
		\phpbb\user $user,
		badge_manager $badge_manager,
		image_manager $image_manager,
		$root_path
	)
	{
		$this->auth = $auth;
		$this->language = $language;
		$this->log = $log;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->badge_manager = $badge_manager;
		$this->image_manager = $image_manager;
		$this->root_path = $root_path;

		$this->language->add_lang('posting');
	}

	/**
	* Set the ACP module base URL.
	*
	* @param string $u_action
	* @return void
	*/
	public function set_page_url($u_action)
	{
		$this->u_action = $u_action;
	}

	/**
	* Handle incoming ACP requests.
	*
	* @param int    $id   Module ID
	* @param string $mode Module mode
	* @return void
	*/
	public function handle($id, $mode)
	{
		if (!$this->auth->acl_get('a_group'))
		{
			trigger_error('NO_AUTH_OPERATION');
		}

		$action = $this->request->variable('action', '');
		$group_id = $this->request->variable('group_id', 0);

		switch ($action)
		{
			case 'edit':
				$this->handle_edit($group_id);
				return;

			case 'toggle':
				$this->handle_toggle($group_id);
				return;

			case 'delete':
				$this->handle_delete($id, $mode, $group_id);
				return;

			default:
				$this->display_group_list();
				return;
		}
	}

	/**
	* Display the list of all groups and their badge status.
	*
	* @return void
	*/
	protected function display_group_list()
	{
		$groups = $this->badge_manager->get_groups_with_badges();

		foreach ($groups as $group)
		{
			$badge = $group['badge'];
			$group_id = $group['group_id'];
			$group_color = $this->normalize_group_color($group['group_colour']);
			$resolved_bg = ($badge && $badge['bg_color'] !== '') ? $badge['bg_color'] : $group_color;

			$this->template->assign_block_vars('groups', [
				'GROUP_ID'			=> $group_id,
				'GROUP_NAME'		=> $group['group_display_name'],
				'GROUP_COLOR'		=> $group_color,
				'S_CONFIGURED'		=> $badge !== null,
				'S_ENABLED'			=> $badge !== null && $badge['enabled'],
				'BADGE_TEXT'		=> $badge ? $badge['badge_text'] : '',
				'ICON_TYPE'			=> $badge ? $badge['icon_type'] : '',
				'ICON_VALUE'		=> $badge ? $badge['icon_value'] : '',
				'ICON_POSITION'		=> $badge ? $badge['icon_position'] : 'left',
				'ICON_IMAGE_URL'	=> ($badge && $badge['icon_type'] === 'image' && $badge['icon_value'] !== '')
					? $this->image_manager->get_image_url($badge['icon_value'])
					: '',
				'BG_COLOR'			=> $resolved_bg,
				'TEXT_COLOR'		=> $badge ? $badge['text_color'] : '#ffffff',
				'FONT_FAMILY'		=> $badge ? $badge['font_family'] : '',
				'FONT_SIZE'			=> $badge ? $badge['font_size'] : 12,
				'BORDER_RADIUS'		=> $badge ? $badge['border_radius'] : '20px',
				'U_EDIT'			=> $this->u_action . '&amp;action=edit&amp;group_id=' . $group_id,
				'U_TOGGLE'			=> $this->u_action . '&amp;action=toggle&amp;group_id=' . $group_id . '&amp;hash=' . generate_link_hash('groupbadge_toggle_' . $group_id),
				'U_DELETE'			=> $this->u_action . '&amp;action=delete&amp;group_id=' . $group_id,
			]);
		}

		$this->template->assign_vars([
			'S_EDIT_MODE'	=> false,
			'U_ACTION'		=> $this->u_action,
		]);
	}

	/**
	* Handle editing or creating a badge configuration for a group.
	*
	* @param int $group_id
	* @return void
	*/
	protected function handle_edit($group_id)
	{
		$group = $this->badge_manager->get_group($group_id);

		if ($group === null)
		{
			trigger_error($this->language->lang('ACP_GROUPBADGE_GROUP_NOT_FOUND') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$existing = $this->badge_manager->get_badge($group_id);
		$group_color = $this->normalize_group_color($group['group_colour']);
		$errors = [];

		$form_data = [
			'badge_text'		=> $existing ? $existing['badge_text'] : '',
			'icon_type'			=> $existing ? $existing['icon_type'] : 'fa',
			'icon_value_fa'		=> ($existing && $existing['icon_type'] === 'fa') ? $existing['icon_value'] : '',
			'icon_value_image'	=> ($existing && $existing['icon_type'] === 'image') ? $existing['icon_value'] : '',
			'icon_position'		=> $existing ? $existing['icon_position'] : 'left',
			'use_group_color'	=> $existing ? ($existing['bg_color'] === '') : true,
			'bg_color'			=> ($existing && $existing['bg_color'] !== '') ? $existing['bg_color'] : $group_color,
			'text_color'		=> $existing ? $existing['text_color'] : '#ffffff',
			'font_family'		=> $existing ? $existing['font_family'] : '',
			'font_size'			=> $existing ? (int) $existing['font_size'] : 12,
			'border_radius'		=> $existing ? $this->extract_border_radius_px($existing['border_radius']) : 20,
			'enabled'			=> $existing ? $existing['enabled'] : true,
		];

		add_form_key(self::FORM_KEY);

		if ($this->request->is_set_post('upload_image'))
		{
			$form_data = $this->read_form_data($group_color);

			if (!check_form_key(self::FORM_KEY))
			{
				$error_msg = $this->language->lang('FORM_INVALID');
				if ($this->request->is_ajax())
				{
					$json_response = new \phpbb\json_response();
					$json_response->send(['success' => false, 'message' => $error_msg]);
				}
				$errors[] = $error_msg;
			}
			else
			{
				try
				{
					$uploaded_name = $this->image_manager->upload('badge_image');
					$form_data['icon_type'] = 'image';
					$form_data['icon_value_image'] = $uploaded_name;

					if ($this->request->is_ajax())
					{
						$json_response = new \phpbb\json_response();
						$json_response->send([
							'success'	=> true,
							'filename'	=> $uploaded_name,
							'url'		=> $this->image_manager->get_image_url($uploaded_name),
							'message'	=> $this->language->lang('ACP_GROUPBADGE_IMAGE_UPLOADED'),
						]);
					}
				}
				catch (\phpbb\filesystem\exception\filesystem_exception $e)
				{
					$error_msg = $this->language->lang('ACP_GROUPBADGE_ERROR_UPLOAD_DIR');
					if ($this->request->is_ajax())
					{
						$json_response = new \phpbb\json_response();
						$json_response->send(['success' => false, 'message' => $error_msg]);
					}
					$errors[] = $error_msg;
				}
				catch (\phpbb\exception\runtime_exception $e)
				{
					$error_msg = $this->language->lang($e->getMessage());
					if ($this->request->is_ajax())
					{
						$json_response = new \phpbb\json_response();
						$json_response->send(['success' => false, 'message' => $error_msg]);
					}
					$errors[] = $error_msg;
				}
			}
		}
		else if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key(self::FORM_KEY))
			{
				$errors[] = $this->language->lang('FORM_INVALID');
			}

			$form_data = $this->read_form_data($group_color);

			if (utf8_strlen($form_data['badge_text']) === 0)
			{
				$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_TEXT_EMPTY');
			}
			else if (utf8_strlen($form_data['badge_text']) > 100)
			{
				$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_TEXT_TOO_LONG');
			}

			if (!in_array($form_data['icon_type'], ['none', 'fa', 'image'], true))
			{
				$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_ICON_TYPE');
			}

			if (!in_array($form_data['icon_position'], ['left', 'right', 'outside_left', 'outside_right'], true))
			{
				$form_data['icon_position'] = 'left';
			}

			$icon_value = '';

			if ($form_data['icon_type'] === 'fa')
			{
				if ($form_data['icon_value_fa'] === '' || !preg_match('/^[a-z0-9\-\s]+$/i', $form_data['icon_value_fa']))
				{
					$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_FA_INVALID');
				}
				else
				{
					$icon_value = $form_data['icon_value_fa'];
				}
			}
			else if ($form_data['icon_type'] === 'image')
			{
				$upload_file = $this->request->file('badge_image');
				$has_upload = is_array($upload_file) && !empty($upload_file['name']);

				if ($has_upload)
				{
					if (empty($errors))
					{
						try
						{
							$uploaded_name = $this->image_manager->upload('badge_image');
							$icon_value = $uploaded_name;
							$form_data['icon_value_image'] = $uploaded_name;
						}
						catch (\phpbb\filesystem\exception\filesystem_exception $e)
						{
							$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_UPLOAD_DIR');
						}
						catch (\phpbb\exception\runtime_exception $e)
						{
							$errors[] = $this->language->lang($e->getMessage());
						}
					}
				}
				else if ($form_data['icon_value_image'] !== '' && $this->image_manager->image_exists($form_data['icon_value_image']))
				{
					$icon_value = $form_data['icon_value_image'];
				}
				else
				{
					$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_IMAGE_REQUIRED');
				}
			}

			$bg_color = '';
			if (!$form_data['use_group_color'])
			{
				if (!$this->is_valid_hex_color($form_data['bg_color']))
				{
					$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_BG_COLOR');
				}
				else
				{
					$bg_color = strtolower($form_data['bg_color']);
				}
			}

			if (!$this->is_valid_hex_color($form_data['text_color']))
			{
				$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_TEXT_COLOR');
			}
			else
			{
				$form_data['text_color'] = strtolower($form_data['text_color']);
			}

			if (!array_key_exists($form_data['font_family'], self::FONT_OPTIONS))
			{
				$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_FONT_FAMILY');
			}

			if ($form_data['font_size'] < 9 || $form_data['font_size'] > 20)
			{
				$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_FONT_SIZE');
			}

			if ($form_data['border_radius'] < 0 || $form_data['border_radius'] > 100)
			{
				$errors[] = $this->language->lang('ACP_GROUPBADGE_ERROR_BORDER_RADIUS');
			}

			if (empty($errors))
			{
				$this->badge_manager->save_badge($group_id, [
					'badge_text'	=> $form_data['badge_text'],
					'icon_type'		=> $form_data['icon_type'],
					'icon_value'	=> $icon_value,
					'icon_position'	=> $form_data['icon_position'],
					'bg_color'		=> $bg_color,
					'text_color'	=> $form_data['text_color'],
					'font_family'	=> $form_data['font_family'],
					'font_size'		=> $form_data['font_size'],
					'border_radius'	=> $form_data['border_radius'] . 'px',
					'enabled'		=> $form_data['enabled'],
				]);

				$this->log->add(
					'admin',
					$this->user->data['user_id'],
					$this->user->ip,
					'LOG_GROUPBADGE_SAVED',
					false,
					[$group['group_display_name']]
				);

				trigger_error($this->language->lang('ACP_GROUPBADGE_SAVED') . adm_back_link($this->u_action));
			}
		}

		$images = $this->image_manager->list_images();
		foreach ($images as $filename)
		{
			$this->template->assign_block_vars('images', [
				'FILENAME'	=> $filename,
				'URL'		=> $this->image_manager->get_image_url($filename),
				'SELECTED'	=> $form_data['icon_value_image'] === $filename,
			]);
		}

		$selected_font_label = $this->language->lang('ACP_GROUPBADGE_FONT_DEFAULT');
		foreach (self::FONT_OPTIONS as $font_value => $font_label)
		{
			$display_label = ($font_value === '') ? $this->language->lang($font_label) : $font_label;
			$is_selected = ($form_data['font_family'] === $font_value);

			if ($is_selected)
			{
				$selected_font_label = $display_label;
			}

			$this->template->assign_block_vars('fonts', [
				'VALUE'		=> $font_value,
				'LABEL'		=> $display_label,
				'SELECTED'	=> $is_selected,
			]);
		}

		$this->template->assign_vars([
			'S_EDIT_MODE'		=> true,
			'S_ERROR'			=> !empty($errors),
			'ERROR_MSG'			=> implode('<br>', $errors),
			'GROUP_ID'			=> $group_id,
			'GROUP_NAME'		=> $group['group_display_name'],
			'GROUP_COLOR'		=> $group_color,
			'BADGE_TEXT'		=> $form_data['badge_text'],
			'ICON_TYPE'			=> $form_data['icon_type'],
			'ICON_VALUE_FA'		=> $form_data['icon_value_fa'],
			'ICON_VALUE_IMAGE'	=> $form_data['icon_value_image'],
			'ICON_POSITION'		=> $form_data['icon_position'],
			'ICON_IMAGE_URL'	=> ($form_data['icon_value_image'] !== '')
				? $this->image_manager->get_image_url($form_data['icon_value_image'])
				: '',
			'S_USE_GROUP_COLOR'	=> $form_data['use_group_color'],
			'BG_COLOR'			=> $form_data['bg_color'],
			'TEXT_COLOR'		=> $form_data['text_color'],
			'FONT_FAMILY'		=> $form_data['font_family'],
			'FONT_FAMILY_LABEL'	=> $selected_font_label,
			'FONT_SIZE'			=> $form_data['font_size'],
			'BORDER_RADIUS'		=> $form_data['border_radius'],
			'S_ENABLED'			=> $form_data['enabled'],
			'IMAGES_BASE_URL'	=> $this->root_path . ext::IMAGES_DIR . '/',
			'U_ACTION'			=> $this->u_action . '&amp;action=edit&amp;group_id=' . $group_id,
			'U_BACK'			=> $this->u_action,
		]);
	}

	/**
	* Toggle a configured badge between enabled and disabled.
	*
	* @param int $group_id
	* @return void
	*/
	protected function handle_toggle($group_id)
	{
		$hash = $this->request->variable('hash', '');

		if (!check_link_hash($hash, 'groupbadge_toggle_' . $group_id))
		{
			trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$group = $this->badge_manager->get_group($group_id);
		$new_state = $this->badge_manager->toggle_badge($group_id);

		if ($group === null || $new_state === null)
		{
			trigger_error($this->language->lang('ACP_GROUPBADGE_NOT_CONFIGURED') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$this->log->add(
			'admin',
			$this->user->data['user_id'],
			$this->user->ip,
			$new_state ? 'LOG_GROUPBADGE_ENABLED' : 'LOG_GROUPBADGE_DISABLED',
			false,
			[$group['group_display_name']]
		);

		if ($this->request->is_ajax())
		{
			$json_response = new \phpbb\json_response();
			$json_response->send([
				'success'		=> true,
				'enabled'		=> $new_state,
				'status_text'	=> $this->language->lang($new_state ? 'ACP_GROUPBADGE_ACTIVE' : 'ACP_GROUPBADGE_INACTIVE'),
				'toggle_title'	=> $this->language->lang($new_state ? 'DISABLE' : 'ENABLE'),
				'href'			=> html_entity_decode($this->u_action) . '&action=toggle&group_id=' . (int) $group_id . '&hash=' . generate_link_hash('groupbadge_toggle_' . $group_id),
			]);
		}

		meta_refresh(0, $this->u_action);
		trigger_error($this->language->lang($new_state ? 'ACP_GROUPBADGE_ENABLED' : 'ACP_GROUPBADGE_DISABLED') . adm_back_link($this->u_action));
	}

	/**
	* Delete a group's badge configuration after confirmation.
	*
	* @param int    $id
	* @param string $mode
	* @param int    $group_id
	* @return void
	*/
	protected function handle_delete($id, $mode, $group_id)
	{
		$group = $this->badge_manager->get_group($group_id);
		$badge = $this->badge_manager->get_badge($group_id);

		if ($group === null || $badge === null)
		{
			trigger_error($this->language->lang('ACP_GROUPBADGE_NOT_CONFIGURED') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		if (confirm_box(true))
		{
			$this->badge_manager->delete_badge($group_id);

			$this->log->add(
				'admin',
				$this->user->data['user_id'],
				$this->user->ip,
				'LOG_GROUPBADGE_DELETED',
				false,
				[$group['group_display_name']]
			);

			if ($this->request->is_ajax())
			{
				$json_response = new \phpbb\json_response();
				$json_response->send([
					'MESSAGE_TITLE'		=> $this->language->lang('INFORMATION'),
					'MESSAGE_TEXT'		=> $this->language->lang('ACP_GROUPBADGE_DELETED'),
					'SUCCESS'			=> true,
					'NOT_SET_TEXT'		=> $this->language->lang('ACP_GROUPBADGE_NOT_SET'),
					'CONFIGURE_TEXT'	=> $this->language->lang('ACP_GROUPBADGE_CONFIGURE'),
				]);
			}

			trigger_error($this->language->lang('ACP_GROUPBADGE_DELETED') . adm_back_link($this->u_action));
		}

		confirm_box(false, $this->language->lang('ACP_GROUPBADGE_CONFIRM_DELETE', $group['group_display_name']), build_hidden_fields([
			'i'			=> $id,
			'mode'		=> $mode,
			'action'	=> 'delete',
			'group_id'	=> $group_id,
		]));

		redirect($this->u_action);
	}

	/**
	* Read badge edit form fields from the current request.
	*
	* @param string $group_color Default fallback group color
	* @return array
	*/
	protected function read_form_data($group_color)
	{
		return [
			'badge_text'		=> trim($this->request->variable('badge_text', '', true)),
			'icon_type'			=> $this->request->variable('icon_type', 'fa'),
			'icon_value_fa'		=> trim($this->request->variable('icon_value_fa', '')),
			'icon_value_image'	=> $this->request->variable('icon_value_image', ''),
			'icon_position'		=> $this->request->variable('icon_position', 'left'),
			'use_group_color'	=> (bool) $this->request->variable('use_group_color', 0),
			'bg_color'			=> trim($this->request->variable('bg_color', $group_color)),
			'text_color'		=> trim($this->request->variable('text_color', '#ffffff')),
			'font_family'		=> trim($this->request->variable('font_family', '')),
			'font_size'			=> $this->request->variable('font_size', 12),
			'border_radius'		=> $this->request->variable('border_radius', 20),
			'enabled'			=> (bool) $this->request->variable('enabled', 1),
		];
	}

	/**
	* Extract numeric pixel value from a stored CSS border-radius string.
	*
	* @param string $value
	* @return int
	*/
	protected function extract_border_radius_px($value)
	{
		if (preg_match('/^(\d+)/', trim((string) $value), $matches))
		{
			$px = (int) $matches[1];
			return max(0, min(100, $px));
		}

		return 20;
	}

	/**
	* Validate a 6-digit hex color string with leading #.
	*
	* @param string $color
	* @return bool
	*/
	protected function is_valid_hex_color($color)
	{
		return (bool) preg_match('/^#[0-9a-f]{6}$/i', $color);
	}

	/**
	* Convert phpBB's 6-char group_colour to a #rrggbb value with a fallback.
	*
	* @param string $group_colour
	* @return string
	*/
	protected function normalize_group_color($group_colour)
	{
		$clean = ltrim(trim((string) $group_colour), '#');

		if (preg_match('/^[0-9a-f]{6}$/i', $clean))
		{
			return '#' . strtolower($clean);
		}

		return '#4a5568';
	}
}
