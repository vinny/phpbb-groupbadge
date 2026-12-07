<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge;

use phpbb\filesystem\exception\filesystem_exception;

/**
* Extension class for custom enable/disable/purge actions.
*/
class ext extends \phpbb\extension\base
{
	const PHPBB_MIN_VERSION = '3.3.0';
	const PHP_MIN_VERSION = '7.2.0';
	const IMAGES_DIR = 'images/groupbadge';

	/**
	* Check whether the extension can be enabled.
	*
	* @return bool
	*/
	public function is_enableable()
	{
		$config = $this->container->get('config');

		return phpbb_version_compare($config['version'], self::PHPBB_MIN_VERSION, '>=')
			&& version_compare(PHP_VERSION, self::PHP_MIN_VERSION, '>=');
	}

	/**
	* Create the /images/groupbadge/ directory and index.htm file when enabling.
	*
	* @param mixed $old_state State returned by previous call of this method
	* @return mixed Returns false after last step, otherwise temporary state
	*/
	public function enable_step($old_state)
	{
		if ($old_state === false)
		{
			$filesystem = $this->container->get('filesystem');
			$root_path = $this->container->getParameter('core.root_path');
			$images_path = $root_path . self::IMAGES_DIR;

			try
			{
				if (!$filesystem->exists($images_path))
				{
					$filesystem->mkdir($images_path, 0755);
				}

				$index_file = $images_path . '/index.htm';
				if (!$filesystem->exists($index_file))
				{
					$filesystem->dump_file($index_file, '');
				}
			}
			catch (filesystem_exception $e)
			{
				$user = $this->container->get('user');
				$this->container->get('log')->add(
					'critical',
					$user->data['user_id'],
					$user->ip,
					'LOG_GROUPBADGE_IMAGES_DIR_FAIL',
					false,
					[$e->get_filename()]
				);
			}

			return 'groupbadge-images';
		}

		return parent::enable_step($old_state);
	}
}
