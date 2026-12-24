<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on February 20, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Internal_message_hides extends CI_Model {

	private $table_name = 'internal_message_hides';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create($data)
	{
		if ($this->db->insert($this->table_name, $data)) {
			return $this->db->insert_id();
		}
		return NULL;
	}
	function get_by_pk($id) {
		$this->db->where('id', $id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
			return $query->row();
		return NULL;
	}


	function update($id, $data) {
		$this->db->where('id', $id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}
	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}


	function get_is_hidden($internal_message_id, $user_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("internal_message_id", $internal_message_id);
		$this->db->where("user_id", $user_id);
		return $this->db->count_all_results() > 0;
	}



}
/* End of file internal_message_hides.php */
/* Location: ./application/models/internal_message_hides.php */
