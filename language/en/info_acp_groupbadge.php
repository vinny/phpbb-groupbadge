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
	'ACP_GROUPBADGE_TITLE'			=> 'Group badge',
	'ACP_GROUPBADGE_MANAGE'			=> 'Manage badges',
	'LOG_GROUPBADGE_IMAGES_DIR_FAIL'	=> '<strong>Group Badge:</strong> Could not create the images directory.<br>» %s',
]);
