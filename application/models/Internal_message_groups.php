<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Internal_message_groups extends CI_Model {



	private $table_name = 'internal_message_groups';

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



	function get_by_name($name) {
		$this->db->where('name', $name);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}


	function get_is_name_exists($name) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(name)', strtolower($name));
		return $this->db->count_all_results() > 0;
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
	function get_name($id) {
		$this->db->select('name');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->name;
		}

		return false;
	}
	function list_ids ($limit) {
		$this->db->from($this->table_name);
		$this->db->select('id');
		$this->db->order_by("id", "asc");
		$this->db->limit($limit);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;
	}

	function list_names( ) {
		$this->db->from($this->table_name);
		$this->db->select('name');
		$this->db->order_by("name", "asc");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->name;
		}

		$query->free_result();
		return $records;
	}
	function _get_user_ids_pattern_text ($for_user_id) {
		$pattern_both = "|".$for_user_id."|";
		$pattern_right = $for_user_id."|";
		$pattern_left = "|".$for_user_id;
		return     " ((internal_message_groups.user_ids like '%$pattern_both%') or " .
				"(internal_message_groups.user_ids like '$pattern_right%') or " .
				"(internal_message_groups.user_ids like '%$pattern_left') )";

	}
	function get_user_group_ids ($for_user_id) {
		$this->db->from($this->table_name);
		$this->db->select('id');
		$this->db->where($this->_get_user_ids_pattern_text($for_user_id), NULL, false);

		$query = $this->db->get();

		$records = array ();  //tocheck query is false, result() calling on false.
		/*if ($query === FALSE) {

	    $error = $this->db->error();
	    loge('get_user_group_ids error', 'Query failed: ' . print_r($error, true));
	    $records;
	 }*/
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;

	}
	function list_active_im_groups ($for_user_id, $from_ts ='', $offset = 0, $per_page = '',  $sort_col = 'latest_im_ts', $sort_order = 'desc' ) {
		$this->db->from($this->table_name);
		$this->db->select('internal_message_groups.*,  max(internal_messages.sent_ts) as latest_im_ts');



		$this->db->where($this->_get_user_ids_pattern_text($for_user_id), NULL, false);


		$this->db->join('internal_messages', "internal_message_groups.id = internal_messages.to_group_id", 'left');

		if($from_ts) {
				$this->db->where('internal_messages.sent_ts >= ', $from_ts);
		}


		$this->db->group_by('internal_message_groups.id');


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
	function get_is_user_in_group($user_id, $group_id) {
		$this->db->from($this->table_name);
		$this->db->where("id", $group_id);
		$this->db->where($this->_get_user_ids_pattern_text($user_id), NULL, false);
		//$query = $this->db->get();
		return $this->db->count_all_results() > 0;
	}

	function get_user_groups($for_user_id) {
		$this->db->from($this->table_name);
		$this->db->where($this->_get_user_ids_pattern_text($for_user_id), NULL, false);
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}



	function count_records() {
		$this->db->from($this->table_name);
		if(!empty($filter)) {
			foreach ($filter as $k=>$v) {
				$this->db->where($k, $v);
			}
		}

		return $this->db->count_all_results();
	}


	function list_records( $sort_col = 'created', $sort_order = 'desc') {
		$this->db->from($this->table_name);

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
/* End of file Internal_message_groups.php */
/* Location: ./application/models/Internal_message_groups.php */
