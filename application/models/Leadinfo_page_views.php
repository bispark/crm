<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 21, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Leadinfo_page_views extends CI_Model {



	private $table_name = 'leadinfo_page_views';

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

	function get_is_duplicate ($values) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		foreach ($values as $key=>$value) {
			$this->db->where($key, $value);
		}
		return $this->db->count_all_results() > 0;
	}

	function get_by_leadinfo_details_id_url($leadinfo_details_id, $url) {
		$this->db->where('leadinfo_details_id', $leadinfo_details_id);
		$this->db->where('url', $url);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			 return $query->row();
		}
		return NULL;
	}




	function count_by_leadinfo_details_id($leadinfo_details_id) {
		$this->db->from($this->table_name);
		$this->db->where('leadinfo_details_id', $leadinfo_details_id);

		return $this->db->count_all_results();
	}

	function get_total_duration($leadinfo_details_ids=array()) {
			$this->db->select("sum(duration) as total_duration");
			$this->db->from($this->table_name);
		 $this->db->where_in('leadinfo_details_id', $leadinfo_details_ids);
			$this->db->limit(1);
			$query = $this->db->get();

			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row->total_duration))  {
					return $row->total_duration;
				}
			}
		return 0;
	}


	function count_records($leadinfo_details_ids=array()) {
			$this->db->from($this->table_name);
			if(!empty($leadinfo_details_ids)) {
					$this->db->where_in('leadinfo_details_id', $leadinfo_details_ids);
			}
			return $this->db->count_all_results();
		}


		function list_records($offset = 0, $per_page = '', $sort_col = 'visit_ts', $sort_order = 'desc', $leadinfo_details_ids=array()) {
			$this->db->from($this->table_name);

			if(!empty($leadinfo_details_ids)) {
					$this->db->where_in('leadinfo_details_id', $leadinfo_details_ids);
			}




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
/* End of file Session_pages.php */
/* Location: ./application/models/Leadinfo_page_views.php */
