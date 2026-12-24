<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on April 25, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Chatgpt_queries extends CI_Model {



	private $table_name = 'chatgpt_queries';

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




	function count_records($user_id="") {
		$this->db->from($this->table_name);
		if($user_id) {
			$this->db->where('user_id', $user_id);
		}


		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'id', $sort_order = 'desc', $user_id="") {


		$this->db->from($this->table_name);
		$this->db->select("chatgpt_queries.*, users.first_name as crm_user_first_name,  users.last_name as crm_user_last_name");
		$this->db->join('users', 'chatgpt_queries.user_id = users.id', 'left');

		if($user_id) {
			$this->db->where('chatgpt_queries.user_id', $user_id);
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
/* End of file Chatgpt_queries.php */
/* Location: ./application/models/Chatgpt_queries.php */
