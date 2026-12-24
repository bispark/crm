<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on May 24, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Products extends CI_Model {



	 private $table_name = 'products';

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
	 function get_is_valid_product_id($id) {
		 $this->db->from($this->table_name);
		 $this->db->where('id', $id);
		 $this->db->limit(1);
		 return $this->db->count_all_results() > 0;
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

	 function get_id_by_part_number($part_number) {
		 $this->db->select('id');
		 $this->db->where('LOWER(part_number)=', strtolower($part_number));
		 $this->db->limit(1);

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->id;
		 }

		 return NULL;

	 }
	 function get_category_by_part_number ($part_number) {
		 $this->db->select('category');
		 $this->db->where('LOWER(part_number)=', strtolower($part_number));
		 $this->db->limit(1);

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->category;
		 }

		 return NULL;

	 }
	 function get_part_number_by_id($id) {
		 $this->db->select('part_number');
		 $this->db->where('id', $id);
		 $this->db->limit(1);

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->part_number;
		 }

		 return NULL;

	 }
	 function get_category_by_id($id) {
		 $this->db->select('category');
		 $this->db->where('id', $id);
		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->category;
		 }

		 return NULL;

	 }



	 function get_is_part_number_exists($part_number) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		 $this->db->where('LOWER(part_number)=', strtolower($part_number));
		 return $this->db->count_all_results() > 0;
	 }


	 function get_image ($part_number) {
		 $this->db->select('image');
		 $this->db->where('LOWER(part_number)=', strtolower($part_number));
		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->image;
		 }

		 return '';
	 }
	 function get_by_part_or_oem_part_number ($str) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		// $this->db->where('LOWER(part_number)=', strtolower($str));
		 $this->db->where("LOWER(part_number) like  '%".strtolower($str)."%' ",  NULL, false);
		 $this->db->or_where(" (oem_part_numbers like  '%$str%') ",  NULL, false);
		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 return $query->row();
		 }

		 return NULL;


	 }

	 function  get_equivalent_part_numbers($part_numbers) {
		 $this->db->from($this->table_name);
		 $this->db->select('equivalent_part_numbers');
		 $this->db->where_in("part_number", $part_numbers);

		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row->equivalent_part_numbers;
		 }

		 $query->free_result();
		 return $records;
	 }



	 function  list_records_by_tags($tags) {
		 $this->db->from($this->table_name);
		 $this->db->select('name, part_number, image');
		 $this->db->where("tags like  '%$tags%'",  NULL, false);

		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row;
		 }

		 $query->free_result();
		 return $records;

	 }

	 function  list_subcategories($category="") {
		 $this->db->from($this->table_name);
		 $this->db->distinct();
		 $this->db->select('products.subcategory');
		 if($category) {
			 $this->db->where('category', $category);
		 }
		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row->subcategory;
		 }

		 $query->free_result();
		 return $records;

	 }

	 function list_subcategory_urls_by_part_numbers($part_numbers = array()) {
		 $this->db->from($this->table_name);
		 $this->db->distinct();
		 $this->db->select('subcategory_urls.*');
		 $this->db->join('subcategory_urls', 'products.subcategory = subcategory_urls.subcategory_name', 'left');
		 $this->db->where_in('products.part_number', $part_numbers);

		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row;
		 }

		 $query->free_result();
		 return $records;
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

	 function get_max_sequence_by_vehicle_type($vehicle_type) {
	 	$this->db->from($this->table_name);
	 	$this->db->select('max(products.sequence) as max_sequence');
	 	$this->db->join('parts', 'products.part_number = parts.part_number', 'left');
	 	$this->db->where("parts.vehicle_type", $vehicle_type);
		$this->db->where("products.is_recomended", VALUE_YES);
	 	$this->db->limit(1);
	 	$query = $this->db->get();
	 	if ($query->num_rows() == 1) {
	 		$row =  $query->row();
	 		if(!is_null($row->max_sequence))  {
	 			return $row->max_sequence;
	 		}
	 	}
	 return 0;

	 }
	 function _set_subcategory_criteria() {
		 $this->db->distinct();
		 $this->db->select('products.subcategory as subcategory_name,  subcategory_urls.id as subcategory_url_id, subcategory_urls.url as subcategory_url');
		 $this->db->join('subcategory_urls', 'products.subcategory = subcategory_urls.subcategory_name', 'left');
		 $this->db->where('products.subcategory <>', '');

	 }
	 function list_subcategory($offset = 0, $per_page = '', $sort_col = 'subcategory', $sort_order = 'asc') {
		 $this->db->from($this->table_name);
		 $this->_set_subcategory_criteria();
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

	 function count_subcategory() {
		 $this->db->from($this->table_name);
		 $this->_set_subcategory_criteria();
		 return $this->db->count_all_results();
	 }



	 function list_categories_by_vin_vrm($chassis_numbers , $reg_numbers, $skip_excludes=false,  $excluded_part_numbers=array()) {
		 $this->db->from($this->table_name);
		 $this->db->distinct();
		 $this->db->select('products.category, products.subcategory');
		 $this->db->join('items', 'products.part_number = items.part_number');
		 $this->db->join('orders', 'items.order_id = orders.id');

		 //$this->db->where('items.exclude', VALUE_NO);
		 //$this->db->where_in('orders.reg_number', $reg_numbers);
		 //$this->db->or_where_in('orders.chassis_number', $chassis_numbers);
		 $reg_numbers_q = "('".@implode ("','", $reg_numbers)."')";
		 $chassis_numbers_q = "('".@implode ("','", $chassis_numbers)."')";
		 $this->db->where(" (orders.reg_number in  $reg_numbers_q  OR orders.chassis_number in  $chassis_numbers_q  )");
		 if($skip_excludes) {
				 $this->db->where("items.exclude <>", VALUE_YES);
		 }
		 if(!empty($excluded_part_numbers)) {
				$this->db->where_not_in("items.part_number", $excluded_part_numbers);
			}

		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row;
		 }

		 $query->free_result();
		 return $records;

	 }
	 function _get_search_criteria ($search_text_arg) {
		 $search_text = $this->db->escape_like_str($search_text_arg);
		 return " ((part_number like '%$search_text%') or " .
		 "(name like '%$search_text%') or " .
		 "(oem_part_numbers like '%$search_text%') or " .
		 "(equivalent_part_numbers like '%$search_text%') or " .
		 "(description like '%$search_text%') or " .
		 "(category like '%$search_text%') or " .
		 "(subcategory like '%$search_text%') or " .
		 "(tags like '%$search_text%') or " .
		 "(services like '%$search_text%') or " .
		 "(faults like '%$search_text%') or " .
		 "(additional_services like '%$search_text%') or " .
		 "(CAST(price as CHAR) ='$search_text'))";
	 }

	 function count_records($part_numbers=array(), $category="", $subcategory="", $search_text="", $excluded_part_numbers=array(), $only_recommended = false) {
		 $this->db->from($this->table_name);
		 if(!empty($part_numbers)) {
			 $this->db->where_in('part_number', $part_numbers);
		 }
		 if($category) {
			 $this->db->where('category', $category);
		 }
		 if($subcategory) {
			 $this->db->where('subcategory', $subcategory);
		 }
		 if($only_recommended ) {
			  $this->db->where('is_recomended', VALUE_YES);
		 }
		 if($search_text) {
			 $this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
		 }
		 if(!empty($excluded_part_numbers)) {
			 $this->db->where_not_in("part_number", $excluded_part_numbers);
		 }


		 return $this->db->count_all_results();
	 }


	 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $part_numbers=array(), $category="", $subcategory="", $search_text="",  $excluded_part_numbers=array(), $cols=array(), $only_recommended = false) {
		 $this->db->from($this->table_name);
		 if(!empty($part_numbers)) {
			 $this->db->where_in('part_number', $part_numbers);
		 }
		 if($category) {
			 $this->db->where('category', $category);
		 }
		 if($subcategory) {
			 $this->db->where('subcategory', $subcategory);
		 }
		 if($only_recommended ) {
			  $this->db->where('is_recomended', VALUE_YES);
		 }
		 if($search_text) {
			 $this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
		 }
		 if(!empty($excluded_part_numbers)) {
				$this->db->where_not_in("part_number", $excluded_part_numbers);
			}

		 if(!empty($cols)) {
			 $this->db->select(@implode(", ", $cols));
		 }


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
 /* End of file products.php */
 /* Location: ./application/models/products.php */
