<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 17, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Leadinfo_details extends CI_Model {



	 private $table_name = 'leadinfo_details';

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
	 function get_by_pk($id, $cols = array()) {
		 $this->db->where('id', $id);
		 if(!empty($cols)) {
			 $this->db->select(@implode(", ", $cols));
		 }

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			  return $query->row();
		 }

		 return NULL;
	 }

	 function get_by_company_name($company_name, $cols = array()) {
		 $this->db->where('company', $company_name);
		 if(!empty($cols)) {
			 $this->db->select(@implode(", ", $cols));
		 }

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1)
		 return $query->row();
		 return NULL;
	 }

	 function get_by_api_id($api_id, $cols = array()) {
		 $this->db->where('api_id', $api_id);
		 if(!empty($cols)) {
			 $this->db->select(@implode(", ", $cols));
		 }

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1)
		 return $query->row();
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


	 function get_is_duplicate ($values) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		 foreach ($values as $key=>$value) {
			 $this->db->where($key, $value);
		 }
		 return $this->db->count_all_results() > 0;
	 }

	 function get_is_customer_id_exists($customer_id) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		 $this->db->where("customer_id", $customer_id);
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

	 function get_by_customer_id($customer_id) {
		 $this->db->where('customer_id', $customer_id);
		 $this->db->limit(1);

		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row();
		 }
		 return NULL;
	 }
	 function get_leadinfo_details_ids_by_customer_id($customer_id) {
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
	 function count_new_potential_leads($exclude_completed=false) {
		 $this->db->select('leadinfo_details.id');
		 $this->db->from($this->table_name);
		 $this->db->join('leadinfo_notes', 'leadinfo_details.id = leadinfo_notes.leadinfo_details_id', 'left');
		 $this->db->where("leadinfo_notes.id",null);
		 $this->db->where("leadinfo_details.agent_action",'');
		 $this->db->where("leadinfo_details.is_potential", VALUE_YES);

		 if($exclude_completed) {
			 $this->db->where(	'is_completed', VALUE_NO);
		 }

		 return $this->db->count_all_results();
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


	 function count_records($filter=array()) {
		 $this->db->from($this->table_name);
		 if(isset($filter['search_text']) && $filter['search_text']) {
			 $this->db->where(	$this->_get_search_criteria($filter['search_text']), NULL, false);
		 }
		 if(isset($filter['country']) && $filter['country']) {
			 $this->db->where(	'country', $filter['country']);
		 }
		 if(isset($filter['from_ts']) && $filter['from_ts']) {
			 $this->db->where(	'last_visit_ts >=', $filter['from_ts']);
		 }
		 if(isset($filter['to_ts']) && $filter['to_ts']) {
			 $this->db->where(	'last_visit_ts <=', $filter['to_ts']);
		 }
		 if(isset($filter['is_potential']) && $filter['is_potential']) {
			 $this->db->where(	'is_potential', $filter['is_potential']);
		 }
		 if(isset($filter['exclude_completed']) && $filter['exclude_completed']) {
			 $this->db->where(	'is_completed', VALUE_NO);
		 }



		 return $this->db->count_all_results();
	 }


	 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $filter=array()) {
		 $this->db->from($this->table_name);
		 if(isset($filter['search_text']) && $filter['search_text']) {
			 $this->db->where(	$this->_get_search_criteria($filter['search_text']), NULL, false);
		 }
		 if(isset($filter['country']) && $filter['country']) {
			 $this->db->where(	'country', $filter['country']);
		 }
		 if(isset($filter['from_ts']) && $filter['from_ts']) {
			 $this->db->where(	'last_visit_ts >=', $filter['from_ts']);
		 }
		 if(isset($filter['to_ts']) && $filter['to_ts']) {
			 $this->db->where(	'last_visit_ts <=', $filter['to_ts']);
		 }
		 if(isset($filter['is_potential']) && $filter['is_potential']) {
			 $this->db->where(	'is_potential', $filter['is_potential']);
		 }
		 if(isset($filter['exclude_completed']) && $filter['exclude_completed']) {
			 $this->db->where(	'is_completed', VALUE_NO);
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
/* End of file Leadinfo_details.php */
/* Location: ./application/models/Leadinfo_details.php */
