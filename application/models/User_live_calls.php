<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on November 14, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class User_live_calls extends CI_Model {



	private $table_name = 'user_live_calls';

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

	function get_by_user_id_live_call_id($user_id, $live_call_id) {
		$this->db->from($this->table_name);
		$this->db->where("user_id", $user_id);
		$this->db->where("live_call_id", $live_call_id);
		$this->db->limit(1);


		$query = $this->db->get();

		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}


}
/* End of file User_live_calls.php */
/* Location: ./application/models/User_live_calls.php */
