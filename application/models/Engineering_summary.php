<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on February 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Engineering_summary extends CI_Model {


	private $table_name = 'engineering_summary';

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
	function get_by_pk($id, $cols = array()) {
		$this->db->where('id', $id);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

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

	
	function count_records($search_text="",  $user_id = "", $from_ts=0) {
			$this->db->from($this->table_name);
			$this->db->join('users', 'call_logs.user_id = users.id');
			$this->db->join('customers', 'call_logs.customer_id = customers.id', 'left');


			if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
			}

			if($from_ts) {
				$this->db->where('call_logs.api_ts >=', $from_ts);
			}
			if($user_id) {
				$this->db->where('call_logs.user_id', $user_id);
			}

			return $this->db->count_all_results();
		}


		function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $search_text="", $user_id = "", $from_ts=0) {
			$this->db->from($this->table_name);
			$this->db->select('call_logs.*,  users.first_name as agent_first_name, users.last_name as agent_last_name, customers.company as customer_company');
 		 	$this->db->join('users', 'call_logs.user_id = users.id');
			$this->db->join('customers', 'call_logs.customer_id = customers.id', 'left');


			if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
			}

			if($from_ts) {
				$this->db->where('call_logs.api_ts >=', $from_ts);
			}
			if($user_id) {
				$this->db->where('call_logs.user_id', $user_id);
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

		//for t

}
/* End of file Engineering_summary.php */
/* Location: ./application/models/Engineering_summary.php */
