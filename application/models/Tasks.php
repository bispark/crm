<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on February 02, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Tasks extends CI_Model {
	const PENDING = 1;
	const INPROGRESS = 2;
	const COMPLETED = 3;

	private $table_name = 'tasks';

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

	function count_pending_tasks($filter_user_id="") {
		$this->db->from($this->table_name);
		$this->db->where_in('status_id', array(self::PENDING, self::INPROGRESS));

		if($filter_user_id) {
			$this->db->where('user_id', $filter_user_id);
		}
		return $this->db->count_all_results();
	}



	function count_records($filter_user_id="", $status_ids = array()) {
			$this->db->from($this->table_name);

		if($filter_user_id) {
			$this->db->where('user_id', $filter_user_id);
		}
		if(!empty($status_ids)) {
 		 $this->db->where_in('tasks.status_id', $status_ids);
 	 }
		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $filter_user_id="", $status_ids = array()) {
		$this->db->from($this->table_name);
		$this->db->select('tasks.*, users.first_name, users.last_name, users.avatar');

		$this->db->join('users', 'tasks.user_id = users.id');

		if($filter_user_id) {
			$this->db->where('user_id', $filter_user_id);
		}
	 if(!empty($status_ids)) {
		 $this->db->where_in('tasks.status_id', $status_ids);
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
/* End of file tasks.php */
/* Location: ./application/models/tasks.php */
