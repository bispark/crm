<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on June 04, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Message_contents extends CI_Model {



	private $table_name = 'message_contents';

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



	function list_categories() {
			$this->db->select("distinct(category)");
			$this->db->from($this->table_name);
			$this->db->order_by('category', 'asc');
			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row->category;
			}
		return $records;
	}

	function count_records($category = "") {
		$this->db->from($this->table_name);


		if($category) {
			$this->db->where("category", $category);
		}

		return $this->db->count_all_results();
	}


	function list_records( $sort_col = 'created', $sort_order = 'desc', $category = "", $cols = array()) {
		$this->db->from($this->table_name);

		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

		if($category) {
			$this->db->where("category", $category);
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
/* End of file Message_contents.php */
/* Location: ./application/models/Message_contents.php */
