<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on June 18, 2023
*
* Bispark Software Services
* www.bispark.com
*/

class Customers extends CI_Model {
	const LAPSED_STAGE_0 = 0;
	const LAPSED_STAGE_1 = 1;
	const LAPSED_STAGE_2 = 2;
	const LAPSED_STAGE_3 = 3;

	const WELCOME_STAGE_0 = 0;
	const WELCOME_STAGE_1 = 1;
	const WELCOME_STAGE_2 = 2;
	const WELCOME_STAGE_3 = 3;


	const ANY_GRADE = 1;
	const NON_BRONZE_NON_COPPER_GRADE = 2;
	const BRONZE_GRADE = 3;
	const COPPER_GRADE = 4;


	const ANY_COUNTRY = 10;
	const COUNTRY_UK = 11;
	const COUNTRY_NON_UK = 12;


	const AUTO_LAPSED_STAGE_0 = 0;
	const AUTO_LAPSED_STAGE_1 = 1;
	const AUTO_LAPSED_STAGE_2 = 2;







	private $table_name = 'customers';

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
		if ($query->num_rows() == 1)
		return $query->row();
		return NULL;
	}

	function get_by_email($email, $cols = array()) {
		$this->db->where('email', $email);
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

	function unset_skipped_campaigns ($ts) {
		$this->db->where('skipped_ts >', 0);
		$this->db->where('skipped_ts <=', $ts);
		$this->db->update($this->table_name, array('skipped_ts'=>0));
		return TRUE;

	}

	function unset_skipped_auto_lapsed_campaigns ($ts) {
		$this->db->where('auto_lapsed_skipped_ts >', 0);
		$this->db->where('auto_lapsed_skipped_ts <=', $ts);
		$this->db->update($this->table_name, array('auto_lapsed_skipped_ts'=>0));
		return TRUE;

	}




	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function get_company($id){
		$this->db->select("company");
		$this->db->where("id", $id);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->company;
			}
		}
		return '';
	}

	function get_customer_id($email) {
		$this->db->select("id");
		$this->db->where("email", $email);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->id;
			}
		}
		return NULL;
	}
	function get_customer_id_by_phone($phone) {
		$this->db->select("id");
		$this->db->where("phone", $phone);
		$this->db->or_where("phone2", $phone);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->id;
			}
		}
		return NULL;
	}

	function get_customer_id_by_phone_approx($phone) {
		$approx_phone = substr(get_all_spaces_removed($phone), -10);
		$this->db->select("id");
		$this->db->like("REPLACE(phone, ' ', '')", "$approx_phone", 'before');
		$this->db->or_like("REPLACE(phone2, ' ', '')", "$approx_phone", 'before');
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->id;
			}
		}
		return NULL;
	}
	function get_customer_id_by_name_approx($name) {
		$first_name = "";
		$last_name = "";
		$arr = @explode(" ", $name);

		if(count($arr) >= 1) {
			$first_name = $arr[0];
		}
		if(count($arr) >= 2) {
			$last_name = $arr[1];
		}
		$this->db->select("id");
		$this->db->where("first_name", $first_name);
		if($last_name) {
			$this->db->where("last_name", $last_name);
		}

		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->id;
			}
		}
		return NULL;
	}


	function get_last_fleet_update_ts($customer_id) {
		$this->db->select("fleet_update_ts");
		$this->db->from($this->table_name);
		$this->db->where("id", $customer_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->fleet_update_ts;
		}
		return 0;
	}

	function get_email($customer_id) {
		$this->db->select("email");
		$this->db->from($this->table_name);
		$this->db->where("id", $customer_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->email;
		}
		return '';
	}

	function get_phone($customer_id) {
		$this->db->select("phone");
		$this->db->from($this->table_name);
		$this->db->where("id", $customer_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->phone;
		}
		return '';
	}





	function get_email_flow_template_id($customer_id) {
		$this->db->select("email_flow_template_id");
		$this->db->from($this->table_name);
		$this->db->where("id", $customer_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->email_flow_template_id;
		}
		return 0;
	}
	function get_catalog_flow_template_id($customer_id) {
		$this->db->select("catalog_flow_template_id");
		$this->db->from($this->table_name);
		$this->db->where("id", $customer_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->catalog_flow_template_id;
		}
		return 0;
	}

	function count_created_user_name_and_counts($created_ymd="") {
		$this->db->select('users.first_name as user_first_name, users.last_name as user_last_name, count(customers.created_user_id) as customer_count');
		$this->db->from($this->table_name);
		$this->db->join('users', 'customers.created_user_id = users.id', 'left');
		if($created_ymd) {
			$this->db->where('date(customers.created)', $created_ymd);
		}
		$this->db->where('customers.created_user_id >', 0);




		$this->db->group_by("customers.created_user_id");
		$this->db->order_by('user_first_name', 'asc');
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function list_customer_types () {
		$this->db->from($this->table_name);
		$this->db->select('distinct(customer_type)');
		$this->db->order_by('customer_type', 'asc');

		$this->db->where('customer_type <>', '');
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->customer_type;
		}

		$query->free_result();
		return $records;

	}


	function get_exclude_value($customer_id) {
		$this->db->select("exclude");
		$this->db->from($this->table_name);
		$this->db->where("id", $customer_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->exclude;
		}
		return 0;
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
	function get_is_phone_exists($phone) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("phone", $phone);
		$this->db->or_where("phone2", $phone);
		return $this->db->count_all_results() > 0;
	}
	function get_is_phone_matching($phone) {
		$approx_phone = substr($phone, -10);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->like("phone", "$approx_phone", 'before');
		$this->db->or_like("phone2", "$approx_phone", 'before');
		return $this->db->count_all_results() > 0;
	}

	function get_is_email_exists($email) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("email", $email);
		return $this->db->count_all_results() > 0;
	}

	function get_is_email_exists_by_phone_approx($phone) {
		$this->db->from($this->table_name);
		$approx_phone = substr(get_all_spaces_removed($phone), -10);
		$this->db->group_start();
		$this->db->like("REPLACE(phone, ' ', '')", "$approx_phone", 'before');
		$this->db->or_like("REPLACE(phone2, ' ', '')", "$approx_phone", 'before');
		$this->db->group_end();
		
		$this->db->where("email <>", '');
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}
	function get_is_id_exists($customer_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $customer_id);
		return $this->db->count_all_results() > 0;
	}


	function get_is_email_flow_template_ids_used($email_flow_template_ids) {
		$this->db->from($this->table_name);
		$this->db->where_in("email_flow_template_id", $email_flow_template_ids);
		$this->db->or_where_in("last_email_flow_template_id", $email_flow_template_ids);
		return $this->db->count_all_results() > 0;
	}




	function list_welcome_stage_1_customers_by_email_status($ts_before_7_days, $message_status_array) {
		$message_status_str = "'".implode("','", $message_status_array)."'";

		$this->db->from($this->table_name);
		$this->db->select('id');

		$this->db->where('welcome_stage', Customers::WELCOME_STAGE_1);

		/*$this->db->where("welcome_email_ts < ", $ts_before_7_days);
		if(!empty($email_status_array)) {
		$this->db->where_in("welcome_email_status", $email_status_array);
	}*/

	$criteria_1 = "(welcome_email_ts < $ts_before_7_days AND welcome_email_status IN ($message_status_str))";
	$criteria_2 = "(welcome_mms_ts < $ts_before_7_days AND welcome_mms_status IN ($message_status_str))";
	$this->db->where("$criteria_1 OR $criteria_2");

	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->id;
	}

	$query->free_result();
	return $records;
}

function get_counts_assoc($col, $from_ts="", $to_ts="") {
	$this->db->from($this->table_name);
	if($from_ts){
		$this->db->where("account_ts >=", $from_ts);
	}
	if($to_ts){
		$this->db->where("account_ts <=", $to_ts);
	}
	$this->db->where("$col <>". '""');

	$this->db->select("$col, count($col) as n");
	$this->db->group_by("$col");

	$this->db->order_by('n', 'asc');
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[$row->{$col}] = $row->n;

	}
	$query->free_result();
	return $records;
}

function _get_search_criteria ($search_text_arg) {
	$search_text = strtolower($this->db->escape_like_str($search_text_arg));
	return " (( LOWER(first_name) like '%$search_text%') or " .
	"( LOWER(last_name) like '%$search_text%') or " .
	"( LOWER(email) like '%$search_text%') or " .
	"(phone like '%$search_text%') or " .
	"(phone2 like '%$search_text%') or " .
	"( LOWER(company) like '%$search_text%') or " .
	"( LOWER(billing_zip) like '%$search_text%') or " .
	"(LOWER(shipping_zip) like '%$search_text%') or " .
	"(CAST(id as CHAR) ='$search_text'))";
}

function count_records($search_text="",$from_ts="", $to_ts="",  $criteria= "", $skip_excludes = true) {
	$this->db->from($this->table_name);
	if($skip_excludes) {
		$this->db->where("exclude <>", VALUE_YES);
	}
	if($search_text) {
		$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
	}
	if($criteria) {
		$this->db->where($criteria);
	}
	if($from_ts){
		$this->db->where("account_ts >=", $from_ts);
	}
	if($to_ts){
		$this->db->where("account_ts <=", $to_ts);
	}

	return $this->db->count_all_results();
}


function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $search_text="", $from_ts="", $to_ts="", $cols = array(), $criteria= "", $skip_excludes = true) {
	$this->db->from($this->table_name);
	if(!empty($cols)) {
		$this->db->select(@implode(", ", $cols));
	}

	if($skip_excludes) {
		$this->db->where("exclude <>", VALUE_YES);
	}
	if($search_text) {
		$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
	}
	if($from_ts){
		$this->db->where("account_ts >=", $from_ts);
	}
	if($to_ts){
		$this->db->where("account_ts <=", $to_ts);
	}
	if($criteria) {
		$this->db->where($criteria);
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

function truncate () {
	$this->db->query("DELETE  from ".$this->table_name." where 1");
}


function list_records_lapsed($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc',  $criteria= "", $skip_excludes = true) {
	$this->db->from($this->table_name);

	$this->db->select("customers.*, max(campaign_messages.sent_ts) as latest_message_ts");
	$this->db->join('customer_messages', 'customers.id = customer_messages.customer_id', 'left');
	$this->db->join('campaign_messages', 'customer_messages.message_id = campaign_messages.id', 'left');
	// $this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id', 'left');
	//$this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id', 'left');

	$this->db->group_by('customers.id');



	if($skip_excludes) {
		$this->db->where("customers.exclude <>", VALUE_YES);
	}

	if($criteria) {
		$this->db->where($criteria);
	}

	if ($sort_col != '' && $sort_order != '') {
		//$this->db->order_by($sort_col, $sort_order);
		$this->db->order_by( "$sort_col $sort_order, customers.id desc");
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

function _set_autlo_lapsed_query($criteria, $skip_excludes) {
	$this->db->select("customers.*, max(catalog_requests.sent_ts) as latest_catalog_ts");
	$this->db->join('catalog_requests', 'customers.id = catalog_requests.customer_id', 'left');

	$this->db->join('catalog_flow_templates', 'customers.catalog_flow_template_id = catalog_flow_templates.id', 'left');

	$this->db->group_by('customers.id');



	if($skip_excludes) {
		$this->db->where("customers.exclude <>", VALUE_YES);
	}

	if($criteria) {
		$this->db->where($criteria);
	}
}

function get_is_auto_lapsed_catalog_customer($customer_id, $criteria) {
	$this->db->from($this->table_name);
	$this->db->where('customers.id', $customer_id);
	$skip_excludes = true;
	$this->_set_autlo_lapsed_query($criteria, $skip_excludes);


	return $this->db->count_all_results() > 0;
}

function count_records_autolapsed_catalog($criteria= "", $skip_excludes = true) {
	$this->db->from($this->table_name);
	$this->_set_autlo_lapsed_query($criteria, $skip_excludes);

	return $this->db->count_all_results();
}


function list_records_auto_lapsed_catalog($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc',  $criteria= "", $skip_excludes = true) {
	$this->db->from($this->table_name);


	$this->_set_autlo_lapsed_query($criteria, $skip_excludes);

	if ($sort_col != '' && $sort_order != '') {
		//$this->db->order_by($sort_col, $sort_order);
		$this->db->order_by( "$sort_col $sort_order, customers.id desc");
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


function list_records_auto_lapsed($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc',  $criteria= "", $skip_excludes = true) {
	$this->db->from($this->table_name);

	$this->db->select("customers.*, max(campaign_messages.sent_ts) as latest_message_ts");
	$this->db->join('customer_messages', 'customers.id = customer_messages.customer_id', 'left');
	$this->db->join('campaign_messages', 'customer_messages.message_id = campaign_messages.id', 'left');
	$this->db->join('email_flow_templates', 'customers.email_flow_template_id = email_flow_templates.id', 'left');
	// $this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id', 'left');
	//$this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id', 'left');

	$this->db->group_by('customers.id');



	if($skip_excludes) {
		$this->db->where("customers.exclude <>", VALUE_YES);
	}

	if($criteria) {
		$this->db->where($criteria);
	}

	if ($sort_col != '' && $sort_order != '') {
		//$this->db->order_by($sort_col, $sort_order);
		$this->db->order_by( "$sort_col $sort_order, customers.id desc");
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


function _set_catalog_not_sent_criteria($catalog_sent_customer_ids = array()) {
	$this->db->select("customers.*");
	$this->db->join('catalog_requests', 'customers.id = catalog_requests.customer_id', 'left');


	$this->db->where("customers.exclude <>", VALUE_YES);
	//$this->db->where("catalog_requests.customer_id", NULL);
	if(!empty($catalog_sent_customer_ids)) {
		$this->db->where_not_in("customers.id", $catalog_sent_customer_ids);
	}
}


function count_records_catalog_not_sent($catalog_sent_customer_ids = array()) {
	$this->db->from($this->table_name);

	$this->_set_catalog_not_sent_criteria($catalog_sent_customer_ids);
	return $this->db->count_all_results();
}

function list_records_catalog_not_sent($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $catalog_sent_customer_ids = array()) {
	$this->db->from($this->table_name);

	$this->_set_catalog_not_sent_criteria($catalog_sent_customer_ids);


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


function count_records_for_reports($from_ts="", $to_ts="") {
	$this->db->from($this->table_name);

	$this->db->where("exclude <>", VALUE_YES);

	if($from_ts){
		$this->db->where("account_ts >=", $from_ts);
	}
	if($to_ts){
		$this->db->where("account_ts <=", $to_ts);
	}

	return $this->db->count_all_results();
}




function list_records_for_reports($offset = 0, $per_page = '', $sort_col = 'customers.created', $sort_order = 'desc',  $from_ts="", $to_ts="") {
	$this->db->from($this->table_name);
	$this->db->select("customers.*, users.first_name as crm_user_first_name,  users.last_name as crm_user_last_name");
	$this->db->join('users', 'customers.created_user_id = users.id', 'left');


	$this->db->where("customers.exclude <>", VALUE_YES);

	if($from_ts){
		$this->db->where("customers.account_ts >=", $from_ts);
	}
	if($to_ts){
		$this->db->where("customers.account_ts <=", $to_ts);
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

function count_review_records() {
	$this->db->from($this->table_name);

	$this->db->where("exclude <>", VALUE_YES);
	$this->db->where('review_received_date IS NOT NULL');

	return $this->db->count_all_results();
}

function list_review_records($offset = 0, $per_page = '', $sort_col = 'review_received_date', $sort_order = 'desc') {
	$this->db->from($this->table_name);
	$this->db->select("id,first_name,last_name,company, platform, feedback_obtainer, review_received_date, product_review");


	$this->db->where("exclude <>", VALUE_YES);
	$this->db->where('review_received_date IS NOT NULL');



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
/* End of file customers.php */
/* Location: ./application/models/customers.php */
