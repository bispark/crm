<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 22, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Core_product_groups extends CI_Model {


	private $table_name = 'core_product_groups';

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
		if ($query->num_rows() == 1) {
			return $query->row();
		}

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

	function get_group_id_by_name($name) {
		$this->db->select('id');
		$this->db->where('name', $name);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->id;
		}

		return NULL;
	}

	function get_is_core_product_group_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->where("id", $id);
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}

	function get_is_name_exists($name) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(name)=', strtolower($name));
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






	function count_records() {
		$this->db->from($this->table_name);

		return $this->db->count_all_results();
	}


	function list_records( $sort_col = 'name', $sort_order = 'asc') {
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
/* End of file core_product_groups.php */
/* Location: ./application/models/core_product_groups.php */
