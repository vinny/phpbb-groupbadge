<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_GROUPBADGE_EXPLAIN'				=> 'Configure custom CSS badges for board groups. A user sees the badge assigned to their default group instead of their standard rank.',
	'ACP_GROUPBADGE_EDIT_TITLE'				=> 'Configure badge for %s',
	'ACP_GROUPBADGE_EDIT_EXPLAIN'			=> 'Customise the label, icon, colours, font, and shape for this group’s badge.',

	'ACP_GROUPBADGE_GROUP'					=> 'Group',
	'ACP_GROUPBADGE_PREVIEW'				=> 'Preview',
	'ACP_GROUPBADGE_STATUS'					=> 'Status',
	'ACP_GROUPBADGE_ACTIONS'				=> 'Actions',
	'ACP_GROUPBADGE_CONFIGURE'				=> 'Configure',
	'ACP_GROUPBADGE_NOT_SET'				=> 'Not configured',
	'ACP_GROUPBADGE_ACTIVE'					=> 'Enabled',
	'ACP_GROUPBADGE_INACTIVE'				=> 'Disabled',

	'ACP_GROUPBADGE_SETTINGS'				=> 'Badge settings',
	'ACP_GROUPBADGE_BADGE_TEXT'				=> 'Badge text',
	'ACP_GROUPBADGE_BADGE_TEXT_EXPLAIN'		=> 'Text displayed inside the badge. This field is required.',
	'ACP_GROUPBADGE_ENABLE'					=> 'Enable badge',
	'ACP_GROUPBADGE_ENABLE_EXPLAIN'			=> 'When disabled, users with this default group will see their standard rank instead.',

	'ACP_GROUPBADGE_ICON_TYPE'				=> 'Icon type',
	'ACP_GROUPBADGE_ICON_TYPE_EXPLAIN'		=> 'Choose whether to display a Font Awesome icon, a local image, or no icon.',
	'ACP_GROUPBADGE_ICON_NONE'				=> 'No icon',
	'ACP_GROUPBADGE_ICON_FA'				=> 'Font Awesome',
	'ACP_GROUPBADGE_ICON_IMAGE'				=> 'Local image',
	'ACP_GROUPBADGE_ICON_POSITION'			=> 'Icon position',
	'ACP_GROUPBADGE_ICON_POSITION_EXPLAIN'	=> 'Choose where the icon appears relative to the badge.',
	'ACP_GROUPBADGE_ICON_POS_LEFT'			=> 'Inside, left of text',
	'ACP_GROUPBADGE_ICON_POS_RIGHT'			=> 'Inside, right of text',
	'ACP_GROUPBADGE_ICON_POS_OUTSIDE_LEFT'	=> 'Outside badge (left)',
	'ACP_GROUPBADGE_ICON_POS_OUTSIDE_RIGHT'	=> 'Outside badge (right)',

	'ACP_GROUPBADGE_FA_CLASS'				=> 'Font Awesome class',
	'ACP_GROUPBADGE_FA_CLASS_EXPLAIN'		=> 'Enter a Font Awesome icon class, such as <code>fa-shield</code> or <code>fa-star</code>.',
	'ACP_GROUPBADGE_IMAGE_SELECT'			=> 'Existing image',
	'ACP_GROUPBADGE_IMAGE_SELECT_EXPLAIN'	=> 'Select an image already stored in <code>/images/vinny_groupbadge/</code> (GIF, JPG, PNG, WebP, or server-uploaded SVG).',
	'ACP_GROUPBADGE_IMAGE_NONE'				=> 'Select an image',
	'ACP_GROUPBADGE_IMAGE_UPLOAD'			=> 'Upload new image',
	'ACP_GROUPBADGE_IMAGE_UPLOAD_EXPLAIN'	=> 'Upload a GIF, JPG, PNG, or WebP file to <code>/images/vinny_groupbadge/</code>. Click Upload to add the file and preview it before saving.',
	'ACP_GROUPBADGE_IMAGE_UPLOAD_BTN'		=> 'Upload',
	'ACP_GROUPBADGE_IMAGE_UPLOADING'		=> 'Uploading…',
	'ACP_GROUPBADGE_IMAGE_UPLOADED'			=> 'Image uploaded and selected.',

	'ACP_GROUPBADGE_USE_GROUP_COLOR'		=> 'Use group colour',
	'ACP_GROUPBADGE_USE_GROUP_COLOR_EXPLAIN'	=> 'Use this group’s default colour (%s) as the badge background.',
	'ACP_GROUPBADGE_BG_COLOR'				=> 'Background colour',
	'ACP_GROUPBADGE_BG_COLOR_EXPLAIN'		=> 'Choose a custom background colour when not using the group colour.',
	'ACP_GROUPBADGE_TEXT_COLOR'				=> 'Text colour',
	'ACP_GROUPBADGE_TEXT_COLOR_EXPLAIN'		=> 'Choose a colour for the badge label and Font Awesome icon.',
	'ACP_GROUPBADGE_FONT_FAMILY'			=> 'Font family',
	'ACP_GROUPBADGE_FONT_FAMILY_EXPLAIN'	=> 'Select a font for the badge text, or leave it on Board default to inherit the forum font.',
	'ACP_GROUPBADGE_FONT_DEFAULT'			=> 'Board default',
	'ACP_GROUPBADGE_FONT_SIZE'				=> 'Font size',
	'ACP_GROUPBADGE_FONT_SIZE_EXPLAIN'		=> 'Badge text size in pixels (9 to 20).',
	'ACP_GROUPBADGE_BORDER_RADIUS'			=> 'Border radius',
	'ACP_GROUPBADGE_BORDER_RADIUS_EXPLAIN'	=> 'Corner roundness in pixels (0 to 100).',

	'ACP_GROUPBADGE_SAVED'					=> 'Group badge settings have been saved.',
	'ACP_GROUPBADGE_ENABLED'				=> 'Group badge has been enabled.',
	'ACP_GROUPBADGE_DISABLED'				=> 'Group badge has been disabled.',
	'ACP_GROUPBADGE_DELETED'				=> 'Group badge configuration has been removed.',
	'ACP_GROUPBADGE_CONFIRM_DELETE'			=> 'Are you sure you want to remove the badge configuration for %s? Uploaded image files will not be deleted.',

	'ACP_GROUPBADGE_GROUP_NOT_FOUND'		=> 'The selected group could not be found.',
	'ACP_GROUPBADGE_NOT_CONFIGURED'			=> 'This group does not have a badge configured.',
	'ACP_GROUPBADGE_ERROR_TEXT_EMPTY'		=> 'Enter a badge text.',
	'ACP_GROUPBADGE_ERROR_TEXT_TOO_LONG'	=> 'Badge text must be 100 characters or fewer.',
	'ACP_GROUPBADGE_ERROR_ICON_TYPE'		=> 'Select a valid icon type.',
	'ACP_GROUPBADGE_ERROR_FA_INVALID'		=> 'Enter a valid Font Awesome class name.',
	'ACP_GROUPBADGE_ERROR_IMAGE_REQUIRED'	=> 'Select an existing image or upload a new one.',
	'ACP_GROUPBADGE_ERROR_NO_FILE'			=> 'Choose an image file to upload first.',
	'ACP_GROUPBADGE_ERROR_UPLOAD_FAILED'	=> 'Could not upload the image. Please try again.',
	'ACP_GROUPBADGE_ERROR_UPLOAD_DIR'		=> 'Could not write to the /images/vinny_groupbadge/ directory.',
	'ACP_GROUPBADGE_ERROR_BG_COLOR'			=> 'Enter a valid hex background colour (for example, #105289).',
	'ACP_GROUPBADGE_ERROR_TEXT_COLOR'		=> 'Enter a valid hex text colour (for example, #ffffff).',
	'ACP_GROUPBADGE_ERROR_FONT_FAMILY'		=> 'Select a valid font family from the list.',
	'ACP_GROUPBADGE_ERROR_FONT_SIZE'		=> 'Enter a font size between 9 and 20 pixels.',
	'ACP_GROUPBADGE_ERROR_BORDER_RADIUS'	=> 'Enter a border radius between 0 and 100 pixels.',
]);
