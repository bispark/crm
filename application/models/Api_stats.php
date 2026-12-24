<?php
/*
* Created on July 16, 2024
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');


class Api_stats extends CI_Model {


	const TYPE_REG_LOOKUP = 1;


	private $table_name = 'api_stats';




	function __construct() {
		parent :: __construct();

		$ci = & get_instance();
		$this->table_name = $ci->config->item('db_table_prefix', 'common') . $this->table_name;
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
	function get_by_type_and_date($type_id, $date_ymd) {
		$this->db->where('type_id', $type_id);
		$this->db->where('date', $date_ymd);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}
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

		return ($this->db->affected_rows() > 0);
	}

	function count_by_date($type_id, $date_from, $date_to="") {
		$this->db->from($this->table_name);
		$this->db->select('sum(count) as total_count');
		$this->db->where('type_id', $type_id);

		$this->db->where('date >=', $date_from);
		if($date_to) {
			$this->db->where('date  <=', $date_to);
		}


		$this->db->limit(1);
		$query = $this->db->get();

		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->total_count ? $row->total_count : 0;
		}
	  return 0;

	}

	function count_records($type_id ='' ) {
		$this->db->from($this->table_name);
		if($type_id) {
			$this->db->where('type_id', $type_id);
		}
		 return $this->db->count_all_results();


	}

	function list_records($offset = 0, $per_page = '', $sort_col = 'date', $sort_order = 'desc', $type_id='') {
		$this->db->from($this->table_name);

 	if($type_id) {
		$this->db->where('type_id', $type_id);
	}


		if ($per_page != '') {
			$this->db->limit($per_page, $offset);
		}

		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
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

/* End of file api_stats.php */
