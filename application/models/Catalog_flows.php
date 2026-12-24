<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Catalog_flows extends CI_Model {




	private $table_name = 'catalog_flows';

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

	function get_default() {
		$this->db->where('is_default', VALUE_YES);
		$this->db->limit(1);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}


	function get_is_valid_catalog_flow($id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('id', $id);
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

	function clear_defaults () {
	 $this->db->update($this->table_name, array('is_default' => VALUE_NO));
	 return TRUE;
	}

	function count_defaults() {
		$this->db->from($this->table_name);
		$this->db->where('is_default', VALUE_YES);

		return $this->db->count_all_results();
	}


	function count_records() {
		$this->db->from($this->table_name);


		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc') {
		$this->db->from($this->table_name);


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
/* End of file catalog_flows.php */
/* Location: ./application/models/catalog_flows.php */
