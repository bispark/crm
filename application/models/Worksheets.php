<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on April 10, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Worksheets extends CI_Model {


	private $table_name = 'worksheets';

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

	function delete_by_name($name) {

		$this->db->where('name', $name);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}


	function get_by_name($name) {
		$this->db->where('name', $name);



		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
	function get_is_name_exists($name) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("name", $name);
		return $this->db->count_all_results() > 0;
	}
/*
	function get_api_ts($id) {
		$this->db->select('unix_timestamp(modified) as api_ts');
		$this->db->where('id', $id);



		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->api_ts;
		}

		return 0;
	}
	*/
	function count_records() {
		$this->db->from($this->table_name);


		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'modified', $sort_order = 'desc') {
		$this->db->select('unix_timestamp(modified) as api_ts, worksheets.*');
		$this->db->from($this->table_name);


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
/* End of file Worksheets.php */
/* Location: ./application/models/Worksheets.php */
