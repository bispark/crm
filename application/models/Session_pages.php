<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on August 02, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Session_pages extends CI_Model {



	private $table_name = 'session_pages';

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


	function count_by_lead_session_id($lead_session_id) {
		$this->db->from($this->table_name);
		$this->db->where('lead_session_id', $lead_session_id);

		return $this->db->count_all_results();
	}


	function count_records($lead_ids=array()) {
			$this->db->from($this->table_name);
			$this->db->join('lead_sessions', 'session_pages.lead_session_id = lead_sessions.id');
			if(!empty($lead_ids)) {
					//$this->db->where('lead_sessions.vq_lead_id', $lead_id);
					$this->db->where_in('lead_sessions.vq_lead_id', $lead_ids);
			}


			return $this->db->count_all_results();
		}


		function list_records($offset = 0, $per_page = '', $sort_col = 'api_ts', $sort_order = 'desc', $lead_ids=array()) {
			$this->db->from($this->table_name);
			$this->db->select('session_pages.id as page_id, session_pages.path as page_path, session_pages.duration as page_duration, session_pages.is_reviewed as is_reviewed, lead_sessions.source as source, lead_sessions.api_ts as api_ts');
			$this->db->join('lead_sessions', 'session_pages.lead_session_id = lead_sessions.id');

			if(!empty($lead_ids)) {
					//$this->db->where('lead_sessions.vq_lead_id', $lead_id);
					$this->db->where_in('lead_sessions.vq_lead_id', $lead_ids);
			}



			if($sort_col == "date") {
				$sort_col = "api_ts";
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
/* Location: ./application/models/Session_pages.php */
