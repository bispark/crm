<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on May 03, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Excluded_parts extends CI_Model {

	private $table_name = 'excluded_parts';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exist($part_number) {
		if(!$this->get_is_part_number_exists($part_number)) {
			if ($this->db->insert($this->table_name, array('part_number' => $part_number))) {
				return $this->db->insert_id();
			}
		}
		return NULL;
	}

	function get_is_part_number_exists($part_number) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("part_number", $part_number);
		return $this->db->count_all_results() > 0;
	}

	function get_by_part_number($part_number) {
		$this->db->where('part_number', $part_number);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}


	function delete_by_part_number($part_number) {

		$this->db->where('part_number', $part_number);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function list_part_numbers($offset = 0, $per_page = '', $sort_col = 'part_number', $sort_order = 'asc') {
		$this->db->from($this->table_name);
		$this->db->select("part_number");


		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
		}
		if ($per_page != '') {
			$this->db->limit($per_page, $offset);
		}

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->part_number;
		}

		$query->free_result();
		return $records;
	}



}
/* End of file Excluded_parts.php */
/* Location: ./application/models/Excluded_parts.php */
