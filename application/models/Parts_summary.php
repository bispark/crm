<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on january 11, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Parts_summary extends CI_Model {

	 private $table_name = 'parts_summary';

	 private $ci;

	 function __construct() {
		 parent :: __construct();

		 $this->ci = & get_instance();
		 $this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	 }
	 function create($data) {
		 $data['created'] = date('Y-m-d H:i:s');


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


	 function get_by_part_number($part_number) {
		 $this->db->where('LOWER(part_number)=', strtolower($part_number));
		 $this->db->limit(1);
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

		 return ($this->db->affected_rows() > 0) ;
	 }

	 function list_part_numbers_and_time($part_numbers=array()) {
		  $this->db->select('part_number, repair_time, warranty_time, never_use_default_time');
 			$this->db->from($this->table_name);
			if(!empty($part_numbers)) {
				$this->db->where_in("part_number", $part_numbers);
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
		 $this->db->distinct();
		 $this->db->select('parts_summary.*, items.name as part_name, items.product_created_ts');
		 $this->db->join('items', 'parts_summary.part_number = items.part_number');
		 if($search_text_arg) {
			 $search_text = $this->db->escape_like_str($search_text_arg);
			 $criteria =  " ((parts_summary.part_number like '%$search_text%') or ".
			 "(items.name like '%$search_text%'))";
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


 }
 /* End of file parts_summary.php */
 /* Location: ./application/models/parts_summary.php */
