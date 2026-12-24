<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on July 04, 2025
*
* Bispark Software Services
* www.bispark.com
*/

class Linkly_stats extends CI_Model {



	private $table_name = 'linkly_stats';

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

	function get_is_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $id);
		return $this->db->count_all_results() > 0;
	}
	function _set_search_criteria($search_text_arg="") {
		if($search_text_arg) {
			$search_text = $this->db->escape_like_str($search_text_arg);
			$this->db->where(	"name like '%$search_text%'", NULL, false);
		}
	}

	function get_click_summary($search_text = "") {
		$this->db->select("SUM(clicks_today) as total_clicks_today, SUM(clicks_previous_day) as total_clicks_previous_day, SUM(clicks_thirty_days) as total_clicks_thirty_days, SUM(clicks_total) as all_time_clicks_total");
		$this->_set_search_criteria($search_text);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;

	}


	function count_records($search_text="") {

		$this->db->from($this->table_name);
		$this->_set_search_criteria($search_text);

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'modified', $sort_order = 'desc', $search_text="") {
		$this->db->from($this->table_name);
		$this->_set_search_criteria($search_text);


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
/* End of file linkly_stats.php */
/* Location: ./application/models/linkly_stats.php */
