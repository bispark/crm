<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 11, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Catalog_requests extends CI_Model {

	 private $table_name = 'catalog_requests';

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

	 function delete_bulk($ids) {

		 $this->db->where_in('id', $ids);
		 $this->db->delete($this->table_name);

		 return ($this->db->affected_rows() > 0) ;
	 }

	 function get_agent_catalog_stats( $date_ymd = "") {
 			$this->db->select('catalog_requests.user_id, users.first_name as agent_first_name, users.last_name as agent_last_name, count(catalog_requests.id) as catalog_count');
 			$this->db->from($this->table_name);
			$this->db->join('users', 'catalog_requests.user_id = users.id');

 			if($date_ymd) {
 				$this->db->where('date(catalog_requests.created)', $date_ymd);
 			}



 			$this->db->group_by("catalog_requests.user_id");
 			$query = $this->db->get();

 			$records = array ();
 			foreach ($query->result() as $row) {
 				$records[] = $row;
 			}

 			$query->free_result();
 			return $records;
 	}

	 function count_by_phone_approx($phone) {
		 	$this->db->from($this->table_name);
 			$approx_phone = substr(get_all_spaces_removed($phone), -10);
 		 	$this->db->like("REPLACE(phone, ' ', '')", "$approx_phone", 'before');
		//	$this->db->where('status_id', MESSAGE_STATUS_SENT);

 			return $this->db->count_all_results();
 	}

	 function get_latest_sent_record($customer_id) {
		 $this->db->from($this->table_name);
		 $this->db->select("status_id, template_name, template_id, sent_ts, reason");
		 $this->db->where('status_id', MESSAGE_STATUS_SENT);
		 $this->db->where('customer_id', $customer_id);
		 $this->db->order_by('created', 'desc');
		 $this->db->limit(1);


		 $query = $this->db->get();

		 if ($query->num_rows() == 1) {
			 return $query->row();
		 }

		 return NULL;
	 }

	 function list_leaflet_requests_pending() {
		 $this->db->select("id, customer_id, template_name, status_id");
 		 $this->db->from($this->table_name);
		 $this->db->where('status_id', MESSAGE_STATUS_PENDING);
		 $this->db->where('use_stannp',VALUE_NO);

 		 $query = $this->db->get();

 		 $records = array ();
 		 foreach ($query->result() as $row) {
 			 $records[] = $row;
 		 }

 		 $query->free_result();
 		 return $records;
	 }

	 function get_catalog_template_vehicle_make_ids_sent_after_ts($customer_id, $ts) {
		 $this->db->from($this->table_name);
		 $this->db->select("catalog_templates.vehicle_make_id");
		 $this->db->join('catalog_templates', 'catalog_requests.template_id = catalog_templates.id');
		 $this->db->where('catalog_requests.status_id', MESSAGE_STATUS_SENT);
		 $this->db->where('catalog_requests.sent_ts <', $ts);
		 $this->db->where('catalog_requests.customer_id', $customer_id);

		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
		 	$records[] = $row->vehicle_make_id;
		 }

		 $query->free_result();
		 return $records;
	 }

	 function list_sent_records_by_customer_id($customer_id) {
		 $this->db->from($this->table_name);
		 $this->db->select("template_name, sent_ts");
		 $this->db->where('status_id', MESSAGE_STATUS_SENT);
		 $this->db->where('customer_id', $customer_id);
		 $this->db->order_by('created', 'desc');

		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
		 	$records[] = $row;
		 }

		 $query->free_result();
		 return $records;
	 }

	 function count_pending_stannp_requests() {
		 $this->db->from($this->table_name);
		 $this->db->where_in('status_id', array(MESSAGE_STATUS_PENDING, MESSAGE_STATUS_ERROR));
		 $this->db->where('use_stannp', VALUE_YES);

		 return $this->db->count_all_results();

	 }

	 function count_sent($ts_from, $ts_to="", $criteria ="") {
		 $this->db->from($this->table_name);
		 $this->db->where_in('status_id', array(MESSAGE_STATUS_SENT));
		 $this->db->where('sent_ts >=', $ts_from);
		 if($ts_to) {
			 $this->db->where('sent_ts <=', $ts_to);
		 }
		 if($criteria) {
	 		$this->db->where($criteria);
	 	}


		 return $this->db->count_all_results();

	 }
	 function count_sent_customer_catalog_requests_since_ts($customer_id,  $ts=0) {
		 $this->db->from($this->table_name);
		 $this->db->where('customer_id', $customer_id);
		 $this->db->where_in('status_id', array(MESSAGE_STATUS_SENT));
		 $this->db->where('sent_ts >=', $ts);


		 return $this->db->count_all_results();
	 }

	 function get_catalog_request_template_names_sent_since_ts($customer_id, $enquiry_id, $marketing_lead_id, $contact_id, $ts=0) {
 	 	$this->db->select("template_name");
		 $this->db->from($this->table_name);
		 if($customer_id) {
			 $this->db->where('customer_id', $customer_id);
		 }
		 if($enquiry_id) {
			 $this->db->where('enquiry_id', $enquiry_id);
		 }
		 if($marketing_lead_id) {
			 $this->db->where('marketing_lead_id', $marketing_lead_id);
		 }
		 if($contact_id) {
			 $this->db->where('contact_id', $contact_id);
		 }

		 $this->db->where_in('status_id', array(MESSAGE_STATUS_SENT));
		 $this->db->where('sent_ts >=', $ts);


		 $this->db->order_by("sent_ts", 'asc');



		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row->template_name;
		 }

		 $query->free_result();
		 return $records;
	 }


	 function list_internal_references_and_sent_ts($customer_id, $ts_from) {
		 $this->db->select("internal_reference,template_name, sent_ts");
		 $this->db->from($this->table_name);

		 $this->db->where("customer_id", $customer_id);
		 $this->db->where_in('status_id', array(MESSAGE_STATUS_SENT));
		 $this->db->where('sent_ts >=', $ts_from);
		 $this->db->order_by("sent_ts", 'asc');



		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row;
		 }

		 $query->free_result();
		 return $records;

	 }

	 function list_customer_ids_pending_campaign_types($campaign_types = array()) {
 		$this->db->from($this->table_name);
 		$this->db->distinct();
 		$this->db->select('customer_id');

		//no enquires
		$this->db->where("customer_id >", 0);

 		if(!empty($campaign_types)) {
 			$this->db->where_in("campaign_type_id", $campaign_types);
 		}

 		$this->db->where_in('status_id', array(MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING, MESSAGE_STATUS_PROCESSING, MESSAGE_STATUS_ERROR));

 		$query = $this->db->get();

 		$records = array ();
 		foreach ($query->result() as $row) {
 			$records[] = $row->customer_id;
 		}

 		$query->free_result();
 		return $records;

 	}
	function list_customer_ids_from_catalogs_sent($from_ts=0) {
		$this->db->from($this->table_name);
		$this->db->distinct();
		$this->db->select('catalog_requests.customer_id');

		$this->db->where('catalog_requests.status_id', MESSAGE_STATUS_SENT);
		$this->db->where('catalog_requests.sent_ts >=', $from_ts);
		$this->db->where('catalog_requests.customer_id >', 0);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->customer_id;
		}

		$query->free_result();
		return $records;
	}

	 function _set_search_criteria ($search_text_arg) {
		 if($search_text_arg) {
			 $search_text = $this->db->escape_like_str($search_text_arg);


			 $criteria =  " ((catalog_requests.company like '%$search_text%') or ".
			 "(catalog_requests.customer_id like '%$search_text%') or " .
			 "(catalog_requests.first_name like '%$search_text%') or " .
			 "(catalog_requests.address1 like '%$search_text%') or " .
			 "(catalog_requests.city like '%$search_text%') or " .
			 "(catalog_requests.state like '%$search_text%') or " .
			 "(catalog_requests.postcode like '%$search_text%') or " .
			 "(catalog_requests.country like '%$search_text%') or " .
			 "(catalog_requests.internal_reference like '%$search_text%') or " .
			 "(catalog_requests.template_name like '%$search_text%'))";

			 $this->db->where(	$criteria, NULL, false);

			 $enquiry_id = get_enquiry_id_from_formatted($search_text_arg);
			 if($enquiry_id && $enquiry_id > 0) {
				 $this->db->or_where(	"catalog_requests.enquiry_id like '%$enquiry_id%'", NULL, false);
			 }
		 }
	 }

	 function count_records( $search_text="", $status_ids=array(), $campaign_type_ids=array(), $criteria="") {
		 $this->db->from($this->table_name);
		 $this->_set_search_criteria($search_text);

		 if($criteria) {
	 		$this->db->where($criteria);
	 	}

		 if(!empty($status_ids)) {
			 $this->db->where_in('catalog_requests.status_id', $status_ids);
		 }
		 if(!empty($campaign_type_ids)) {
			 $this->db->where_in('catalog_requests.campaign_type_id', $campaign_type_ids);
		 }

		 return $this->db->count_all_results();
	 }


	 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $search_text="",  $status_ids=array(), $campaign_type_ids=array(), $criteria="") {
		 $this->db->from($this->table_name);
		 $this->db->select("catalog_requests.*, customers.catalog_flow_schedule_date,  users.first_name as user_first_name,  users.last_name as user_last_name");
		 $this->db->join('users', 'catalog_requests.user_id = users.id', 'left');
		 $this->db->join('customers', 'catalog_requests.customer_id = customers.id', 'left');
		 $this->_set_search_criteria($search_text);

		 if($criteria) {
	 		$this->db->where($criteria);
	 	}

		 if(!empty($status_ids)) {
			 $this->db->where_in('catalog_requests.status_id', $status_ids);
		 }
		 if(!empty($campaign_type_ids)) {
			 $this->db->where_in('catalog_requests.campaign_type_id', $campaign_type_ids);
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

	 function _set_records_with_grouped_by_customer_details() {
		 $this->db->select("max(catalog_requests.sent_ts) as latest_sent_ts,  catalog_requests.customer_id, customers.id, customers.company, customers.first_name, customers.last_name, customers.latest_order_closed_ts, customers.customer_type, customers.account_type, customers.performance_score, customers.delay_percent, customers.total_spend, customers.shipping_country, customers.billing_country, customers.mercedes, customers.man, customers.volvo, customers.daf, customers.renault, customers.iveco, customers.scania");
		 $this->db->join('customers', 'catalog_requests.customer_id = customers.id', 'left');
		 $this->db->where('catalog_requests.sent_ts >', 0);
		 $this->db->where('catalog_requests.customer_id <>', 0);
		 $this->db->group_by('catalog_requests.customer_id');

	 }

	 function count_records_for_customers_last_catalog_report() {
		 $this->db->from($this->table_name);
		 $this->_set_records_with_grouped_by_customer_details();

		 return $this->db->count_all_results();
	 }

	 function list_records_for_customers_last_catalog_report($offset = 0, $per_page = '', $sort_col = 'latest_sent_ts', $sort_order = 'desc') {
		 $this->db->from($this->table_name);
		 $this->_set_records_with_grouped_by_customer_details();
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

	 function _set_records_with_customer_details() {
		 $this->db->select("catalog_requests.sent_ts, catalog_requests.template_name, catalog_requests.customer_id, customers.id, customers.company, customers.first_name, customers.last_name, customers.latest_order_closed_ts, customers.customer_type, customers.account_type, customers.performance_score, customers.delay_percent, customers.total_spend, customers.shipping_country, customers.billing_country, customers.mercedes, customers.man, customers.volvo, customers.daf, customers.renault, customers.iveco, customers.scania");
		 $this->db->join('customers', 'catalog_requests.customer_id = customers.id', 'left');
		 $this->db->where('catalog_requests.customer_id <>', 0);

	 }

	 function count_records_for_customer_report() {
			$this->db->from($this->table_name);
			$this->_set_records_with_customer_details();

			return $this->db->count_all_results();
		}

	 function list_records_for_customer_report($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc') {
		 $this->db->from($this->table_name);
  	 $this->_set_records_with_customer_details();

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

	 function count_records_for_non_customer_report() {
			$this->db->from($this->table_name);
			$this->db->where('catalog_requests.customer_id', 0);
			return $this->db->count_all_results();
		}

	 function list_records_for_non_customer_report($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc') {
		 $this->db->from($this->table_name);
		 $this->db->select("catalog_requests.*");
		 $this->db->where('catalog_requests.customer_id', 0);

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



	 function TMP_list_customer_fields_from_catalogs_sent() {
	 	$this->db->from($this->table_name);
	 	$this->db->select('catalog_requests.customer_id, catalog_requests.template_id, catalog_requests.template_name, catalog_requests.sent_ts');
		$this->db->join('customers', 'catalog_requests.customer_id = customers.id');
	 	$this->db->where('catalog_requests.status_id', MESSAGE_STATUS_SENT);
		$this->db->where('catalog_requests.campaign_type_id', CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG);
	 	$this->db->where('customers.last_catalog_flow_template_id <=', 0);
		$this->db->where('customers.last_catalog_flow_catalog_ts <=', 0);

		$this->db->order_by('catalog_requests.customer_id desc, catalog_requests.sent_ts desc');


	 	$query = $this->db->get();

	 	$records = array ();
	 	foreach ($query->result() as $row) {
	 		$records[] = $row;
	 	}

	 	$query->free_result();
	 	return $records;
	 }


 }
/* End of file Catalog_requests.php */
/* Location: ./application/models/Catalog_requests.php */
