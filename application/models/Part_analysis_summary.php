<?php
/*
* Created on June 26, 2026
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');


class Part_analysis_summary extends CI_Model {
	const TIME_PERIOD_ALL_TIME = 1;
	const TIME_PERIOD_THIS_WEEK = 2;
	const TIME_PERIOD_THIS_MONTH = 3;
	const TIME_PERIOD_THIS_YEAR = 4;
	const TIME_PERIOD_CUSTOM_DATE = 5;

	private $table_name = 'part_analysis_summary';


	function __construct() {
		parent :: __construct();

		$ci = & get_instance();
		$this->table_name = $ci->config->item('db_table_prefix', 'common') . $this->table_name;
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

	function update($id, $data) {
		$this->db->where('id', $id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}

	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0);
	}

	function n_rows() {

		$this->db->from($this->table_name);

		return $this->db->count_all_results();
	}

	function truncate () {
		$this->db->query("DELETE  from ".$this->table_name." where 1");
	}

	function get_by_time_period_id_master_part_number ($time_period_id, $master_part_number) {
		$this->db->where('time_period_id', $time_period_id);
		$this->db->where('master_part_number', $master_part_number);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_by_time_period_id_primary_group_id ($time_period_id, $primary_group_id) {
		$this->db->where('time_period_id', $time_period_id);
		$this->db->where('primary_group_id', $primary_group_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_by_time_period_id_secondary_group_id ($time_period_id, $secondary_group_id) {
		$this->db->where('time_period_id', $time_period_id);
		$this->db->where('secondary_group_id', $secondary_group_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function list_secondary_group_ids_by_time_period($time_period_id) {
		$this->db->from($this->table_name);
		$this->db->select('secondary_group_id');
		$this->db->where('secondary_group_id <>', 0);
		$this->db->where('time_period_id', $time_period_id);

		$this->db->group_start();
		$this->db->or_where("warranty_accepted_quantity >", 0);
		$this->db->or_where("warranty_rejected_quantity >", 0);
		$this->db->group_end();



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->secondary_group_id;
		}

		$query->free_result();
		return $records;
	}

	function list_primary_group_ids_by_time_period($time_period_id) {
		$this->db->from($this->table_name);
		$this->db->select('primary_group_id');
		$this->db->where('primary_group_id <>', 0);
		$this->db->where('time_period_id', $time_period_id);

		$this->db->group_start();
		$this->db->or_where("warranty_accepted_quantity > ", 0);
		$this->db->or_where("warranty_rejected_quantity > ", 0);
		$this->db->group_end();



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->primary_group_id;
		}

		$query->free_result();
		return $records;
	}

	function list_master_part_numbers_by_time_period($time_period_id) {
		$this->db->from($this->table_name);
		$this->db->select('master_part_number');
		$this->db->where('master_part_number <>', '');
		$this->db->where('time_period_id', $time_period_id);

		$this->db->group_start();
		$this->db->or_where("warranty_accepted_quantity > ", 0);
		$this->db->or_where("warranty_rejected_quantity > ", 0);
		$this->db->group_end();



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->master_part_number;
		}

		$query->free_result();
		return $records;
	}

	function _part_analysis_criteria($time_period_id = self::TIME_PERIOD_ALL_TIME, $search_text ="",  $by_primary_group = false, $by_secondary_group = false) {
		$this->db->where('time_period_id', $time_period_id);
		if($by_primary_group) {
			$this->db->where('primary_group_id <>', 0);
				$this->db->where('part_group_name <>', '');
		}
		else if($by_secondary_group) {
			$this->db->where('secondary_group_id <>', 0);
			$this->db->where('part_group_name <>', '');
		}
		else {
			$this->db->where('master_part_number <>', '');
		}
		if($search_text) {
			if($by_primary_group || $by_secondary_group) {
					$this->db->like('LOWER(part_group_name)', strtolower($search_text));
			}
			else {
					$this->db->like('LOWER(master_part_number)', strtolower($search_text));
			}
		}
	}

		function count_records($time_period_id = self::TIME_PERIOD_ALL_TIME,  $search_text ="",  $by_primary_group = false, $by_secondary_group = false) {
			$this->db->from($this->table_name);

			$this->_part_analysis_criteria($time_period_id, $search_text,  $by_primary_group, $by_secondary_group );

			return $this->db->count_all_results();
		}


		function list_records($offset = 0, $per_page = '', $sort_col = '', $sort_order = '', $time_period_id = self::TIME_PERIOD_ALL_TIME,  $search_text ="",  $by_primary_group = false, $by_secondary_group = false) {
			$this->db->from($this->table_name);
			$this->_part_analysis_criteria($time_period_id, $search_text,  $by_primary_group, $by_secondary_group );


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

/* End of file Part_analysis_summary.php */
