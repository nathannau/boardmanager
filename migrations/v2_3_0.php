<?php
/**
 *
 * BoardManager extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Nathan Nau
 * @license MIT (voir le fichier LICENSE)
 *
 */

namespace nathannau\boardmanager2\migrations;

/**
* Blocage des inscriptions aux tables, séance par séance (désactivé par défaut)
*/
class v2_3_0 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'bm2_sessions', 'registration_locked');
	}

	static public function depends_on()
	{
		return array('\nathannau\boardmanager2\migrations\v2_2_0');
	}

	public function update_schema()
	{
		return array(
			'add_columns' => array(
				$this->table_prefix . 'bm2_sessions' => array(
					'registration_locked'	=> array('BOOL', 0),
				),
			),
		);
	}

	public function revert_schema()
	{
		return array(
			'drop_columns' => array(
				$this->table_prefix . 'bm2_sessions' => array('registration_locked'),
			),
		);
	}
}
