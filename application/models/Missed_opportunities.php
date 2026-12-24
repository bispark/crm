<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on February 01, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Missed_opportunities extends CI_Model {



	private $table_name = 'missed_opportunities';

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


	function count_records() {
			$this->db->from($this->table_name);

			return $this->db->count_all_results();
		}

	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc') {

		$this->db->from($this->table_name);
		$this->db->select('missed_opportunities.*, users.first_name as user_first_name, users.last_name as user_last_name, users.avatar');

		$this->db->join('users', 'missed_opportunities.user_id = users.id');



		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
		}
		if ($per_page != '') {
			$this->db->limit($per_page, $offset);
		}



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}


}
/* End of file Missed_opportunities.php */
/* Location: ./application/models/Missed_opportunities.php */
