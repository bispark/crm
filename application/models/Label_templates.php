<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on December 19, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Label_templates extends CI_Model {


	private $table_name = 'label_templates';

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



	function get_by_name($name) {
		$this->db->where('name', $name);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_by_part_number($part_number) {
		$this->db->where('part_number', $part_number);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_is_name_exists($name) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(name)=', strtolower($name));
		return $this->db->count_all_results() > 0;
	}
	function get_is_part_number_exists($part_number) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(part_number)=', strtolower($part_number));
		return $this->db->count_all_results() > 0;
	}

	function get_label_template_id_by_part_number($part_number) {
		$this->db->from($this->table_name);
		$this->db->select('id');
		$this->db->limit(1);
		$this->db->where('LOWER(part_number)=', strtolower($part_number));
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->id;
		}
		return false;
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


	function count_records($part_numbers = array()) {
		$this->db->from($this->table_name);
		if(!empty($part_numbers)) {
			$this->db->where_in('part_number', $part_numbers);
		}

		return $this->db->count_all_results();
	}


	function list_records( $sort_col = 'name', $sort_order = 'asc', $part_numbers = array()) {
		$this->db->from($this->table_name);
		if(!empty($part_numbers)) {
			$this->db->where_in('part_number', $part_numbers);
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
/* End of file Label_templates.php */
/* Location: ./application/models/Label_templates.php */
