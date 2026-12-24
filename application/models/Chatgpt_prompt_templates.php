<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class ChatGPT_prompt_templates extends CI_Model {



	private $table_name = 'chatgpt_prompt_templates';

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
	function get_is_name_exists($name) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(name)=', strtolower($name));
		return $this->db->count_all_results() > 0;
	}



	function count_records() {
		$this->db->from($this->table_name);



		return $this->db->count_all_results();
	}


	function list_records( $sort_col = 'id', $sort_order = 'desc') {
		$this->db->from($this->table_name);
		$this->db->select("id, name, LEFT(content, 200) as short_text");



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
/* End of file ChatGPT_prompt_templates.php */
/* Location: ./application/models/ChatGPT_prompt_templates.php */
