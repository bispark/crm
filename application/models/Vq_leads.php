<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on August 02, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Vq_leads extends CI_Model {



	 private $table_name = 'vq_leads';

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

	 function get_by_customer_id($customer_id) {
		 $this->db->where('customer_id', $customer_id);
		 $this->db->limit(1);

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row();
		 }
		 return NULL;
	 }
	 function get_lead_ids_by_customer_id($customer_id) {
		  $this->db->from($this->table_name);
		 $this->db->select('id');
		 $this->db->where('customer_id', $customer_id);

		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row->id;
		 }

		 $query->free_result();
		 return $records;
	 }

	 function get_is_customer_id_exists($customer_id) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		 $this->db->where("customer_id", $customer_id);
		 return $this->db->count_all_results() > 0;
	 }

	 function get_is_lead_id_exists($lead_id) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		 $this->db->where("id", $lead_id);
		 return $this->db->count_all_results() > 0;
	 }

	 function get_country_count_assoc () {
		 $this->db->from($this->table_name);
		 $this->db->select('country, count(country) as count');

		 $this->db->group_by("country");



		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[$row->country] = $row->count;
		 }

		 $query->free_result();
		 return $records;

	 }

	 function count_new_potential_leads($exclude_completed=false) {
		 $this->db->select('vq_leads.id');
		 $this->db->from($this->table_name);
		 $this->db->join('vq_lead_notes', 'vq_leads.id = vq_lead_notes.vq_lead_id', 'left');
		 $this->db->where("vq_lead_notes.id",null);
		 $this->db->where("vq_leads.agent_action",'');
		 $this->db->where("vq_leads.is_potential", VALUE_YES);

		 if($exclude_completed) {
			$this->db->where(	'is_completed', VALUE_NO);
		}

		 return $this->db->count_all_results();
	 }

	 function get_is_potential_value($id) {
		 $this->db->select("is_potential");
		 $this->db->from($this->table_name);
		 $this->db->where("id", $id);
		 $this->db->limit(1);
		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 $row =  $query->row();
			 return $row->is_potential;
		 }
		 return 0;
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
	 function delete_by_api_ts($api_ts) {
		 $this->db->where('is_deleted', VALUE_YES);
		 $this->db->where('api_ts < ', $api_ts);
		 $this->db->delete($this->table_name);

		 return ($this->db->affected_rows() > 0) ;
	 }
	 function delete_zero_page_counts() {
		 $this->db->where('page_count', 0);
		 $this->db->delete($this->table_name);

		 return ($this->db->affected_rows() > 0) ;
	 }

	 function get_page_count($id) {
		 $this->db->select("page_count");
		 $this->db->from($this->table_name);
		 $this->db->where("id", $id);
		 $this->db->limit(1);
		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 $row =  $query->row();
			 return $row->page_count;
		 }
		 return 0;
	 }


	 function _get_search_criteria ($search_text_arg) {
		 $search_text = $this->db->escape_like_str($search_text_arg);
		 return " ((company like '%$search_text%') or " .
		 "(city like '%$search_text%') or " .
		 "(state like '%$search_text%') or " .
		 "(country like '%$search_text%') or " .
		 "(industry like '%$search_text%') or " .
		 "(email like '%$search_text%') or " .
		 "(phone like '%$search_text%') or " .
		 "(CAST(customer_id as CHAR) = '$search_text'))";
	 }


	 function count_records($filter=array(), $exclude_deleted=true) {
		 $this->db->from($this->table_name);
		 if(isset($filter['search_text']) && $filter['search_text']) {
			 $this->db->where(	$this->_get_search_criteria($filter['search_text']), NULL, false);
		 }
		 if(isset($filter['country']) && $filter['country']) {
			 $this->db->where(	'country', $filter['country']);
		 }
		 if(isset($filter['from_ts']) && $filter['from_ts']) {
			 $this->db->where(	'api_ts >=', $filter['from_ts']);
		 }
		 if(isset($filter['to_ts']) && $filter['to_ts']) {
			 $this->db->where(	'api_ts <=', $filter['to_ts']);
		 }
		 if(isset($filter['is_potential']) && $filter['is_potential']) {
			 $this->db->where(	'is_potential', $filter['is_potential']);
		 }
		 if(isset($filter['exclude_completed']) && $filter['exclude_completed']) {
			 $this->db->where(	'is_completed', VALUE_NO);
		 }


		 if($exclude_deleted) {
			 $this->db->where('is_deleted', VALUE_NO);
		 }
		 return $this->db->count_all_results();
	 }


	 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $filter=array(), $exclude_deleted=true) {
		 $this->db->from($this->table_name);
		 if(isset($filter['search_text']) && $filter['search_text']) {
			 $this->db->where(	$this->_get_search_criteria($filter['search_text']), NULL, false);
		 }
		 if(isset($filter['country']) && $filter['country']) {
			 $this->db->where(	'country', $filter['country']);
		 }
		 if(isset($filter['from_ts']) && $filter['from_ts']) {
			 $this->db->where(	'api_ts >=', $filter['from_ts']);
		 }
		 if(isset($filter['to_ts']) && $filter['to_ts']) {
			 $this->db->where(	'api_ts <=', $filter['to_ts']);
		 }
		 if(isset($filter['is_potential']) && $filter['is_potential']) {
			 $this->db->where(	'is_potential', $filter['is_potential']);
		 }
		 if(isset($filter['exclude_completed']) && $filter['exclude_completed']) {
			 $this->db->where(	'is_completed', VALUE_NO);
		 }

		 if($exclude_deleted) {
			 $this->db->where('is_deleted', VALUE_NO);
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
 /* End of file Vq_leads.php */
 /* Location: ./application/models/Vq_leads.php */
