<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 23, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Short_messages extends CI_Model {





	 private $table_name = 'short_messages';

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
		 if ($query->num_rows() == 1) {
			 return $query->row();
		 }

		 return NULL;
	 }
	 function get_by_sid($sid) {
		 $this->db->where('sid', $sid);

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
	 function update_by_sid($sid, $data) {
		 $this->db->where('sid', $sid);
		 $this->db->update($this->table_name, $data);
		 return TRUE;
	 }


	 function delete($id) {

		 $this->db->where('id', $id);
		 $this->db->delete($this->table_name);

		 return ($this->db->affected_rows() > 0) ;
	 }


	 function get_status_id ($id) {
	 	$this->db->select('status_id');
	 	$this->db->where('id', $id);
	 	$query = $this->db->get($this->table_name);
	 	if ($query->num_rows() == 1) {
	 		return $query->row()->status_id;
	 	}

	 	return 0;
	 }
	 function latest_message_ts_from_phone($from_phone, $excluding_id) {
		 $this->db->select('message_ts');
		 $this->db->from($this->table_name);
		 $this->db->where('id <>', $excluding_id);
		 $this->db->order_by("message_ts", "desc");
 		 $this->db->limit(1);
		 $query = $this->db->get();
	 	 if ($query->num_rows() == 1) {
	 	 		return $query->row()->message_ts;
	 	 }

 	 	return 0;
	 }
/*
	 function get_id_by_sid ($sid) {
	 	$this->db->select('id');
	 	$this->db->where('sid', $sid);
	 	$query = $this->db->get($this->table_name);
	 	if ($query->num_rows() == 1) {
	 		return $query->row()->id;
	 	}

	 	return 0;
	} */

	 function get_latest_api_ts() {
		 $this->db->select("max(api_ts) as max_api_ts");
		 $this->db->from($this->table_name);
		 $this->db->where_in("status_id", array(MESSAGE_STATUS_RECEIVED, MESSAGE_STATUS_SENT));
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


	 function count_unread($message_type_id=MESSAGE_TYPE_MMS) {
		 $this->db->from($this->table_name);
		 $this->db->where('is_read', VALUE_NO);
		 $this->db->where('message_type_id', $message_type_id);

		 return $this->db->count_all_results();
	 }

	 function list_queued_sids () {
		 $this->db->from($this->table_name);
		 $this->db->select('sid');
		 $this->db->where('status_id', MESSAGE_STATUS_QUEUED);
		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 if($row->sid) {
				  $records[] = $row->sid;
			 }

		 }

		 $query->free_result();
		 return $records;

	 }

	 function get_detailed_short_message ($sid) {
		 $this->db->from($this->table_name);

		 $this->db->select('short_messages.*,  customer_short_messages.customer_id, enquiry_short_messages.enquiry_id, contact_short_messages.contact_id,
		 customers.first_name as customer_first_name, customers.last_name as customer_last_name,
		 customers.company as customer_company,
		 contacts.first_name as contact_first_name, contacts.last_name as contact_last_name,
		 contacts.company as contact_company,
		 enquiries.contact_name as enquiry_contact_name, enquiries.company as enquiry_company,
		 message_templates.name as template_name, message_templates.reference as template_reference, short_campaigns.schedule_date, short_campaigns.schedule_hour, short_campaigns.from_name,  short_campaigns.type_id, short_campaigns.id as short_campaign_id ');


		 $this->db->join('customer_short_messages', 'short_messages.id = customer_short_messages.short_message_id', 'left');
		 $this->db->join('enquiry_short_messages', 'short_messages.id = enquiry_short_messages.short_message_id', 'left');
		 $this->db->join('contact_short_messages', 'short_messages.id = contact_short_messages.short_message_id', 'left');

		 $this->db->join('short_campaign_messages', 'short_messages.id = short_campaign_messages.short_message_id', 'left');
		 $this->db->join('short_campaigns', 'short_campaign_messages.short_campaign_id = short_campaigns.id', 'left');

		 $this->db->join('message_templates', 'short_campaigns.message_template_id = message_templates.id', 'left');

		 $this->db->join('customers', 'customer_short_messages.customer_id = customers.id', 'left');
		 $this->db->join('enquiries', 'enquiry_short_messages.enquiry_id = enquiries.id', 'left');
		 $this->db->join('contacts', 'contact_short_messages.contact_id = contacts.id', 'left');

		 //$this->db->where('short_messages.sid <>', '');
		 $this->db->where('short_messages.sid', $sid);

		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 return $query->row();
		 }

		 return NULL;

	 }

	 function list_conversations ($message_type_id, $phone_1, $phone_2,  $customer_id="", $enquiry_id="", $contact_id="") {

		 $this->db->from($this->table_name);

		 $this->db->select('short_messages.*,  customer_short_messages.customer_id, enquiry_short_messages.enquiry_id, contact_short_messages.contact_id, message_templates.name as template_name, message_templates.reference as template_reference, short_campaigns.schedule_date, short_campaigns.schedule_hour, short_campaigns.from_name,  short_campaigns.type_id');


		 $this->db->join('customer_short_messages', 'short_messages.id = customer_short_messages.short_message_id', 'left');
		 $this->db->join('enquiry_short_messages', 'short_messages.id = enquiry_short_messages.short_message_id', 'left');
		 $this->db->join('contact_short_messages', 'short_messages.id = contact_short_messages.short_message_id', 'left');

		 $this->db->join('short_campaign_messages', 'short_messages.id = short_campaign_messages.short_message_id', 'left');
		 $this->db->join('short_campaigns', 'short_campaign_messages.short_campaign_id = short_campaigns.id', 'left');

		 $this->db->join('message_templates', 'short_campaigns.message_template_id = message_templates.id', 'left');

		 $this->db->where(" (short_messages.from_phone = '$phone_1'  AND short_messages.to_phone = '$phone_2') OR  (short_messages.from_phone = '$phone_2'  AND short_messages.to_phone = '$phone_1')");

		 $this->db->where('short_messages.message_type_id', $message_type_id);

		 if($customer_id) {
			 $this->db->where('customer_short_messages.customer_id', $customer_id);
		 }
		 if($enquiry_id) {
			 $this->db->where('enquiry_short_messages.enquiry_id', $enquiry_id);
		 }
		 if($contact_id) {
			$this->db->where('contact_short_messages.contact_id', $contact_id);
		}

		 $this->db->order_by("short_messages.message_ts", "asc");


		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row;
		 }

		 $query->free_result();
		 return $records;

	 }

	 function list_grouped_records($offset = 0, $per_page = '', $sort_col = 'latest_message_id', $sort_order = 'desc', $message_type_id = MESSAGE_TYPE_MMS, $status_ids=array()) {
		 $this->db->from($this->table_name);

		 $this->db->select('count(*) as n_conversations, short_messages.from_phone, short_messages.to_phone, max(short_messages.id) as latest_message_id');
		 if(!empty($status_ids)) {
			 $this->db->where_in('short_messages.status_id', $status_ids);
		 }

		 $this->db->where('short_messages.message_type_id', $message_type_id);


			if ( $sort_order != '') {
				 $this->db->order_by('latest_message_id', $sort_order);
			}


		 $this->db->group_by('short_messages.from_phone, short_messages.to_phone');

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

	 function count_grouped_records($message_type_id,  $status_ids=array()) {
		 $this->db->from($this->table_name);
		 $this->db->select('from_phone, to_phone');
		 $this->db->where('message_type_id', $message_type_id);
		 if(!empty($status_ids)) {
			 $this->db->where_in('status_id', $status_ids);
		 }
		 	$this->db->distinct();


		  return $this->db->count_all_results();
	 }







	 function count_records( $message_type_id, $short_campaign_id="",  $status_ids=array(),  $campaign_type_ids=array(),   $customer_id="", $enquiry_id="", $contact_id="") {
		 $this->db->from($this->table_name);

		 $this->db->join('customer_short_messages', 'short_messages.id = customer_short_messages.short_message_id', 'left');
		 $this->db->join('enquiry_short_messages', 'short_messages.id = enquiry_short_messages.short_message_id', 'left');
		 $this->db->join('contact_short_messages', 'short_messages.id = contact_short_messages.short_message_id', 'left');
		 $this->db->join('short_campaign_messages', 'short_messages.id = short_campaign_messages.short_message_id' , 'left');
		 $this->db->join('short_campaigns', 'short_campaign_messages.short_campaign_id = short_campaigns.id', 'left');


		 $this->db->where('short_messages.message_type_id', $message_type_id);

		 if($short_campaign_id) {
			 $this->db->where('short_campaigns.id', $short_campaign_id);
		 }
		 if(!empty($campaign_type_ids)) {
			 $this->db->where_in('short_campaigns.type_id', $campaign_type_ids);
		 }

		 if($customer_id) {
			 $this->db->where('customer_short_messages.customer_id', $customer_id);
		 }
		 if($enquiry_id) {
			 $this->db->where('enquiry_short_messages.enquiry_id', $enquiry_id);
		 }
		 if($contact_id) {
			 $this->db->where('contact_short_messages.contact_id', $contact_id);
		 }
		 if(!empty($status_ids)) {
			 $this->db->where_in('short_messages.status_id', $status_ids);
		 }

		 return $this->db->count_all_results();
	 }




	 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $message_type_id = MESSAGE_TYPE_MMS, $short_campaign_id="", $status_ids=array(),   $campaign_type_ids=array(), $customer_id="", $enquiry_id="", $contact_id="", $short_message_id = "") {
		 $this->db->from($this->table_name);

		 $this->db->select('short_messages.*,  customer_short_messages.customer_id, enquiry_short_messages.enquiry_id, contact_short_messages.contact_id,
		 customers.first_name as customer_first_name, customers.last_name as customer_last_name,
		 customers.company as customer_company,
		 contacts.first_name as contact_first_name, contacts.last_name as contact_last_name,
		 contacts.company as contact_company,
		 enquiries.contact_name as enquiry_contact_name, enquiries.company as enquiry_company,
		 message_templates.name as template_name, message_templates.reference as template_reference, short_campaigns.schedule_date, short_campaigns.schedule_hour, short_campaigns.from_name,  short_campaigns.type_id, short_campaigns.id as short_campaign_id ');


		 $this->db->join('customer_short_messages', 'short_messages.id = customer_short_messages.short_message_id', 'left');
		 $this->db->join('enquiry_short_messages', 'short_messages.id = enquiry_short_messages.short_message_id', 'left');
		 $this->db->join('contact_short_messages', 'short_messages.id = contact_short_messages.short_message_id', 'left');

		 $this->db->join('short_campaign_messages', 'short_messages.id = short_campaign_messages.short_message_id', 'left');
		 $this->db->join('short_campaigns', 'short_campaign_messages.short_campaign_id = short_campaigns.id', 'left');

		 $this->db->join('message_templates', 'short_campaigns.message_template_id = message_templates.id', 'left');

		 $this->db->join('customers', 'customer_short_messages.customer_id = customers.id', 'left');
		 $this->db->join('enquiries', 'enquiry_short_messages.enquiry_id = enquiries.id', 'left');
		 $this->db->join('contacts', 'contact_short_messages.contact_id = contacts.id', 'left');

		 if($short_message_id) {
			 $this->db->where('short_messages.id', $short_message_id);
		 }


		 $this->db->where('short_messages.message_type_id', $message_type_id);

		 if($short_campaign_id) {
			 $this->db->where('short_campaigns.id', $short_campaign_id);

		 }
		 if(!empty($campaign_type_ids)) {
			 $this->db->where_in('short_campaigns.type_id', $campaign_type_ids);
		 }


		 if($customer_id) {
			 $this->db->where('customer_short_messages.customer_id', $customer_id);
		 }
		 if($enquiry_id) {
			 $this->db->where('enquiry_short_messages.enquiry_id', $enquiry_id);
		 }
		 if($contact_id) {
			 $this->db->where('contact_short_messages.contact_id', $contact_id);
		 }


		 if(!empty($status_ids)) {
			 $this->db->where_in('short_messages.status_id', $status_ids);
		 }

		 if ($sort_col != '' && $sort_order != '') {

			 if($sort_col == 'entity_company') {
				 $sort_col = "customers.company, enquiries.company";
			 }
			 if($sort_col == 'entity_number') {
				 $sort_col = "customers.id, enquiries.id";
			 }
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
/* End of file short_messages.php */
/* Location: ./application/models/short_messages.php */
