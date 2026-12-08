<?php
/**
*
* Group Badge extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\groupbadge\service;

use vinny\groupbadge\ext;

/**
* Manages badge icon image uploads and files in /images/vinny_groupbadge/.
*/
class image_manager
{
	/** @var array Allowed image extensions for web uploads */
	const ALLOWED_EXTENSIONS = ['gif', 'jpg', 'jpeg', 'png', 'webp'];

	/** @var string Regex validating safe existing image filenames (including server-uploaded SVG) */
	const FILENAME_PATTERN = '/^[a-zA-Z0-9._-]+\.(?:gif|jpe?g|png|webp|svg)$/i';

	/** @var \phpbb\files\upload */
	protected $files_upload;

	/** @var \phpbb\filesystem\filesystem_interface */
	protected $filesystem;

	/** @var string */
	protected $root_path;

	/**
	* Constructor.
	*
	* @param \phpbb\files\upload                    $files_upload Files upload service
	* @param \phpbb\filesystem\filesystem_interface $filesystem   Filesystem service
	* @param string                                 $root_path    phpBB root path
	*/
	public function __construct(
		\phpbb\files\upload $files_upload,
		\phpbb\filesystem\filesystem_interface $filesystem,
		$root_path
	)
	{
		$this->files_upload = $files_upload;
		$this->filesystem = $filesystem;
		$this->root_path = $root_path;
	}

	/**
	* Ensure /images/vinny_groupbadge/ exists and contains an index.htm file.
	*
	* @throws \phpbb\filesystem\exception\filesystem_exception
	* @return void
	*/
	public function ensure_storage_dir()
	{
		$storage_path = $this->get_storage_path();

		if (!$this->filesystem->exists($storage_path))
		{
			$this->filesystem->mkdir($storage_path, 0755);
		}

		$index_path = $storage_path . '/index.htm';
		if (!$this->filesystem->exists($index_path))
		{
			$this->filesystem->touch($index_path);
		}
	}

	/**
	* Upload a badge icon image to /images/vinny_groupbadge/.
	*
	* @param string $form_name Form field name
	* @throws \phpbb\exception\runtime_exception
	* @return string Saved filename
	*/
	public function upload($form_name = 'badge_image')
	{
		$this->ensure_storage_dir();

		$this->files_upload->reset_vars();
		$this->files_upload->set_allowed_extensions(self::ALLOWED_EXTENSIONS);

		$file = $this->files_upload->handle_upload('files.types.form', $form_name);
		$file->clean_filename('unique_ext');

		if (empty($file->error) && !$file->move_file(ext::IMAGES_DIR))
		{
			$file->set_error('FILE_MOVE_UNSUCCESSFUL');
		}

		if (count($file->error))
		{
			$file->remove();
			throw new \phpbb\exception\runtime_exception($file->error[0]);
		}

		return (string) $file->get('realname');
	}

	/**
	* List valid image filenames currently stored in /images/vinny_groupbadge/.
	*
	* @return array
	*/
	public function list_images()
	{
		$storage_path = $this->get_storage_path();

		if (!is_dir($storage_path))
		{
			return [];
		}

		$images = [];
		$entries = scandir($storage_path);

		if ($entries === false)
		{
			return [];
		}

		foreach ($entries as $entry)
		{
			if ($this->is_valid_filename($entry) && is_file($storage_path . '/' . $entry))
			{
				$images[] = $entry;
			}
		}

		sort($images, SORT_NATURAL | SORT_FLAG_CASE);

		return $images;
	}

	/**
	* Delete an image from /images/vinny_groupbadge/ if it exists and has a valid filename.
	*
	* @param string $filename
	* @return bool True if removed, false otherwise
	*/
	public function delete_image($filename)
	{
		if (!$this->is_valid_filename($filename))
		{
			return false;
		}

		$path = $this->get_storage_path() . '/' . $filename;

		if (!is_file($path))
		{
			return false;
		}

		try
		{
			$this->filesystem->remove($path);
			return true;
		}
		catch (\phpbb\filesystem\exception\filesystem_exception $e)
		{
			return false;
		}
	}

	/**
	* Validate that a filename is a safe image name without path traversal.
	*
	* @param string $filename
	* @return bool
	*/
	public function is_valid_filename($filename)
	{
		return is_string($filename)
			&& $filename === basename($filename)
			&& (bool) preg_match(self::FILENAME_PATTERN, $filename);
	}

	/**
	* Check whether a given image filename exists in /images/vinny_groupbadge/.
	*
	* @param string $filename
	* @return bool
	*/
	public function image_exists($filename)
	{
		return $this->is_valid_filename($filename)
			&& is_file($this->get_storage_path() . '/' . $filename);
	}

	/**
	* Get the filesystem path to the images storage directory.
	*
	* @return string
	*/
	public function get_storage_path()
	{
		return $this->root_path . ext::IMAGES_DIR;
	}

	/**
	* Get the relative web path for an image filename.
	*
	* @param string $filename
	* @return string
	*/
	public function get_image_url($filename)
	{
		if (!$this->is_valid_filename($filename))
		{
			return '';
		}

		return $this->root_path . ext::IMAGES_DIR . '/' . $filename;
	}
}
