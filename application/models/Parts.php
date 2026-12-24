<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 07, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Parts extends CI_Model {



	private $table_name = 'parts';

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

	function get_name_by_part_number($part_number) {
		$this->db->where('lower(part_number)', strtolower($part_number));
		$this->db->limit(1);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->name;
		}

		return '';
	}
	/*
	function get_id_by_part_number($part_number) {
		$this->db->select('id');
		$this->db->where('lower(part_number)', strtolower($part_number));
		$this->db->limit(1);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->id;
		}

		return '';
	}*/

	function get_id_by_code($code) {
		$this->db->select('id');
		$this->db->where('lower(code)', strtolower($code));
		$this->db->limit(1);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->id;
		}

		return '';
	}

		function get_is_part_number_or_pattern_exists($part_number_or_pattern) {
			$arg = strtolower($part_number_or_pattern);
			$this->db->from($this->table_name);
			$this->db->limit(1);

			$this->db->where(" LOWER(part_number) like '$arg%'", NULL, false);

			return $this->db->count_all_results() > 0;
		}




	function update($id, $data) {
		$this->db->where('id', $id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}
	function bulk_update($ids, $data) {
		$this->db->where_in('id', $ids);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}
	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function update_by_part_number($part_number, $data) {
		$this->db->where('part_number', $part_number);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}

	function unset_primary_group_id($primary_group_id) {
		$this->db->where('primary_group_id', $primary_group_id);
		$this->db->update($this->table_name, array('primary_group_id'=>0));
		return TRUE;
	}
	function unset_secondary_group_id($secondary_group_id) {
		$this->db->where('secondary_group_id', $secondary_group_id);
		$this->db->update($this->table_name, array('secondary_group_id'=>0));
		return TRUE;
	}

	function get_primary_group_name($part_number) {
		$this->db->from($this->table_name);
		$this->db->select('part_groups.name as primary_group_name');
		$this->db->join('part_groups', 'parts.primary_group_id = part_groups.id', 'left');
		$this->db->where('parts.part_number', $part_number);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row()->primary_group_name;
		}

		return '';
	}

	function get_by_part_number($part_number) {
		$this->db->where('lower(part_number)', strtolower($part_number));
		$this->db->limit(1);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
	function get_by_part_number_pattern($part_number_pattern) {
		$this->db->from($this->table_name);
		$this->db->where(	"part_number like '$part_number_pattern%'", NULL, false);
		$this->db->order_by('part_number', 'asc');


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}
	function count_by_part_number_pattern($part_number_pattern) {
		$this->db->from($this->table_name);
		$this->db->where(	"part_number like '$part_number_pattern%'", NULL, false);
		return $this->db->count_all_results();

	}
	function get_vehicle_type_by_part_number($part_number) {
			$this->db->select("vehicle_type");
			$this->db->from($this->table_name);
			$this->db->where('part_number', $part_number);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row->vehicle_type))  {
					return $row->vehicle_type;
				}
			}
		return '';
	}

	function get_is_part_number_exists($part_number) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(part_number)=', strtolower($part_number));
		return $this->db->count_all_results() > 0;
	}
	function get_is_code_exists($code) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(code)=', strtolower($code));
		return $this->db->count_all_results() > 0;
	}

	function get_latest_api_ts() {
			$this->db->select("max(api_ts) as max_api_ts");
			$this->db->from($this->table_name);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row->max_api_ts))  {
					return $row->max_api_ts;
				}
			}
		return 0;
	}

	function list_part_numbers_by_primary_group_id($primary_group_id) {
		$this->db->from($this->table_name);

		$this->db->select("part_number");

		$this->db->where('primary_group_id', $primary_group_id);

		$this->db->order_by('part_number', 'asc');

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->part_number;
		}

		$query->free_result();
		return $records;
	}


	function _master_part_query($search_text_arg="") {

		$this->db->where('master_part_number <>', '');
		if($search_text_arg) {
			$search_text = $this->db->escape_like_str($search_text_arg);
			$criteria =  " ((part_number like '%$search_text%') or ".
			"(master_part_number like '%$search_text%') or ".
			"(name like '%$search_text%'))";
			$this->db->where(	$criteria, NULL, false);
		}
	}

	function count_master_parts ($search_text="") {
		$this->db->from($this->table_name);
		$this->_master_part_query($search_text);
		return $this->db->count_all_results();
	}

	function list_master_parts($offset = 0, $per_page = '', $sort_col = 'part_number', $sort_order = 'asc', $search_text="") {
		$this->db->from($this->table_name);
		$this->_master_part_query($search_text);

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

	function _search_query( $search_text_arg="") {
		$this->db->select('parts.*, part_grp1.name as primary_group_name, part_grp2.name as secondary_group_name');
		//$this->db->select("(CASE WHEN part_groups.type_id = '1' THEN part_groups.name ELSE '' END) AS primary_group_name");
		//$this->db->select("(CASE WHEN part_groups.type_id = '2' THEN part_groups.name ELSE '' END) AS secondary_group_name");


		$this->db->join('part_groups as  part_grp1', 'parts.primary_group_id = part_grp1.id', 'left');
		$this->db->join('part_groups as  part_grp2', 'parts.secondary_group_id = part_grp2.id', 'left');

		if($search_text_arg) {
			$search_text = $this->db->escape_like_str($search_text_arg);
			$criteria =  " ((parts.part_number like '%$search_text%') or ".
			"(part_grp1.name like '%$search_text%') or ".
			"(part_grp2.name like '%$search_text%') or ".
			"(parts.name like '%$search_text%'))";
			$this->db->where(	$criteria, NULL, false);
		}
	}

	function count_records ($search_text="") {
		$this->db->from($this->table_name);
		$this->_search_query( $search_text);
		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'part_number', $sort_order = 'asc', $search_text="") {
		$this->db->from($this->table_name);
		$this->_search_query($search_text);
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

	///// FOR REPORT///////////////////


	function _part_number_query($excluded_part_numbers=array(), $search_text_arg="") {

		$this->db->distinct();
		$this->db->select('parts.part_number, parts.name, parts.product_term, parts.is_on_website, parts.vehicle_type,  parts.product_created_ts, parts_summary.min_price0,  parts_summary.max_price0, parts_summary.number_of_makes');
		$this->db->join('parts_summary', 'parts.part_number = parts_summary.part_number');

		if($search_text_arg) {
			$search_text = $this->db->escape_like_str($search_text_arg);
			$criteria =  " ((parts.part_number like '%$search_text%') or ".
			"(parts.product_term like '%$search_text%') or " .
			"(parts.vehicle_type like '%$search_text%') or " .
			"(parts.name like '%$search_text%'))";

			$this->db->where(	$criteria, NULL, false);
		}



		if(!empty($excluded_part_numbers)) {
			$this->db->where_not_in("parts.part_number", $excluded_part_numbers);
		}

	}


	function count_part_numbers_for_report( $excluded_part_numbers=array(), $search_text="") {
		$this->db->from($this->table_name);
		$this->_part_number_query( $excluded_part_numbers, $search_text);

		return $this->db->count_all_results();
	}

	function list_part_numbers_for_report($offset = 0, $per_page = '', $sort_col = 'parts.part_number', $sort_order = 'asc',   $excluded_part_numbers=array(), $search_text="") {
		$this->db->from($this->table_name);
		$this->_part_number_query( $excluded_part_numbers, $search_text);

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



	function _product_code_query($skip_excludes, $excluded_part_numbers=array(), $search_text_arg="") {

		$this->db->distinct();
		//vehicle_details.id as vehicle_details_id,
		$this->db->select('parts.part_number, parts.name, parts.is_on_website,  parts.product_created_ts,   vehicle_details.make, vehicle_details.model, vehicle_details.year');
		$this->db->join('items', 'parts.part_number = items.part_number');
		$this->db->join('orders', 'items.order_id = orders.id');
		$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", "left");
		$this->db->where('vehicle_details.make <> ', '');
		$this->db->where('vehicle_details.model <> ', '');

		if($skip_excludes) {
			$this->db->where("items.exclude <>", VALUE_YES);
		}
		if(!empty($excluded_part_numbers)) {
			$this->db->where_not_in("parts.part_number", $excluded_part_numbers);
		}

		if($search_text_arg) {
			$search_text = $this->db->escape_like_str($search_text_arg);
			$criteria =  " ((parts.part_number like '%$search_text%') or ".
			"(parts.name like '%$search_text%') or " .
			"(vehicle_details.year like '%$search_text%') or " .
			"(vehicle_details.model like '%$search_text%') or " .
			"(vehicle_details.make like '%$search_text%'))";

			$this->db->where(	$criteria, NULL, false);
		}

	}
	function count_product_codes_for_report($skip_excludes = false,  $excluded_part_numbers=array(), $search_text="") {
		$this->db->from($this->table_name);
		$this->_product_code_query($skip_excludes, $excluded_part_numbers, $search_text);

		return $this->db->count_all_results();
	}

	function list_product_codes_for_report($offset = 0, $per_page = '', $sort_col = 'items.part_number', $sort_order = 'asc', $skip_excludes = false,  $excluded_part_numbers=array(), $search_text="") {
		$this->db->from($this->table_name);
		$this->_product_code_query($skip_excludes, $excluded_part_numbers, $search_text);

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
/* End of file parts.php */
/* Location: ./application/models/parts.php */
