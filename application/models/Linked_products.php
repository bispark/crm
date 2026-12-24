<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on April 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Linked_products extends CI_Model {

	private $table_name = 'linked_products';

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

	function get_is_parent_id($product_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('parent_id', $product_id);
		return $this->db->count_all_results() > 0;
	}


	function get_is_child_id($product_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('child_id', $product_id);
		return $this->db->count_all_results() > 0;
	}

	function get_is_child_product($parent_id, $child_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('parent_id', $parent_id);
		$this->db->where('child_id', $child_id);
		return $this->db->count_all_results() > 0;
	}
	/*
	function get_child_ids($parent_product_id) {
		$this->db->from($this->table_name);
		$this->db->select('child_id');
		$this->db->where('parent_id', $parent_product_id);



		$query = $this->db->get();

		$records = array ();


		foreach ($query->result() as $row) {
			$records[] =  $row->child_id;
		}

		$query->free_result();
		return $records;

	}*/

	function get_child_part_numbers($parent_product_id) {
		$this->db->from($this->table_name);
		$this->db->select('products.part_number');
		$this->db->join('products', 'linked_products.child_id = products.id');
		$this->db->where('linked_products.parent_id', $parent_product_id);



		$query = $this->db->get();

		$records = array ();


		foreach ($query->result() as $row) {
			$records[] =  $row->part_number;
		}

		$query->free_result();
		return $records;

	}

	function count_child_products($product_id) {
			$this->db->from($this->table_name);
			$this->db->where('linked_products.parent_id', $product_id);
			return $this->db->count_all_results();
		}


	function list_child_products($offset = 0, $per_page = '', $sort_col = 'products.name', $sort_order = 'desc', $product_id="") {
		$this->db->from($this->table_name);
		$this->db->select('products.*, linked_products.id as linked_product_id');
		$this->db->join('products', 'linked_products.child_id = products.id');
		$this->db->where('linked_products.parent_id', $product_id);

		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
		}
		if ($per_page != '') {
			$this->db->limit($per_page, $offset);
		}



		$query = $this->db->get();

		$records = array ();


		foreach ($query->result() as $row) {
			$records[] =  $row;
		}

		$query->free_result();
		return $records;
	}

	function get_parent_product($product_id) {
		$this->db->from($this->table_name);
		$this->db->select('products.*');
		$this->db->join('customers', 'linked_products.parent_id = products.id');
		$this->db->where('linked_products.child_id', $product_id);
		$this->db->limit(1);
		$query = $this->db->get();


		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}


	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}



}
/* End of file Linked_products.php */
/* Location: ./application/models/Linked_products.php */
