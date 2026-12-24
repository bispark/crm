<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 11, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class User_skills extends CI_Model {


	private $table_name = 'user_skills';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create($data)
	{
		$data['created'] = date('Y-m-d H:i:s');


		if ($this->db->insert($this->table_name, $data)) {
			return $this->db->insert_id();
		}
		return NULL;
	}
	function get_by_pk($id) {
		$this->db->where('id', $id);


		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
				return $query->row();
		}

		return NULL;
	}





	function get_is_user_id_part_number_exists($user_id, $part_number_or_pattern) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('user_id', $user_id);
		$this->db->where('part_number_or_pattern', $part_number_or_pattern);
		return $this->db->count_all_results() > 0;
	}

	function list_user_part_numbers_or_pattern($user_id) {
		$this->db->from($this->table_name);
		$this->db->select('part_number_or_pattern');
		$this->db->where( "user_id", $user_id);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->part_number_or_pattern;
		}

		$query->free_result();
		return $records;
	}


	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function list_records($user_id, $sort_col = "created", $sort_order = "desc") {
		$this->db->from($this->table_name);
		$this->db->where( "user_id", $user_id);
		$this->db->order_by($sort_col, $sort_order);


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;

	}


}
/* End of file user_skills.php */
/* Location: ./application/models/user_skills.php */
