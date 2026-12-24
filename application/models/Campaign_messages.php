<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on February 13, 2024
*
* Bispark Software Services
* www.bispark.com
*/

class Campaign_messages extends CI_Model {


	private $table_name = 'campaign_messages';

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
	function get_open_count ($id) {
		$this->db->select('open_count');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->open_count;
		}

		return 0;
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
	function delete_by_campaign_id($campaign_id) {

		$this->db->where('campaign_id', $campaign_id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function get_id_by_campaign_id_email($campaign_id, $email) {
		$this->db->select('id');
		$this->db->where('campaign_id', $campaign_id);
		$this->db->where('to_email', $email);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->id;
		}

		return NULL;

	}


	function list_customer_ids($campaign_id) {
		$this->db->select('customer_messages.customer_id');
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');
		$this->db->where('campaign_id', $campaign_id);
		$query = $this->db->get($this->table_name);
		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->customer_id;
		}

		$query->free_result();
		return $records;

	}

	function list_recipient_emails($campaign_id) {
		$this->db->select('to_email');
		$this->db->where('campaign_id', $campaign_id);
		$query = $this->db->get($this->table_name);
		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->to_email;
		}

		$query->free_result();
		return $records;

	}
	function get_latest_customer_sent_ts($customer_id, $campaign_types=array()) {
		$this->db->select("max(sent_ts) as max_sent_ts");
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
		$this->db->from($this->table_name);
		$this->db->where('customer_messages.customer_id', $customer_id);
		$this->db->where('campaign_messages.status_id', MESSAGE_STATUS_SENT);

		if(!empty($campaign_types)) {
			$this->db->where_in("campaigns.type_id", $campaign_types);
		}



		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row->max_sent_ts))  {
				return $row->max_sent_ts;
			}
		}
		return 0;
	}
	function get_latest_customer_sent_ts_mail_ref($customer_id, $call_plus_template_type="") {
		$this->db->from($this->table_name);
		$this->db->select("campaign_messages.sent_ts, message_templates.reference");
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');
		$this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id');
		$this->db->where('customer_messages.customer_id', $customer_id);
		if($call_plus_template_type) {
			$this->db->where('message_templates.call_plus_type_id', $call_plus_template_type);
		}
		$this->db->order_by("campaign_messages.sent_ts", 'desc');
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();

		}
		return 0;
	}
	function get_latest_enquiry_sent_ts_mail_ref($enquiry_id) {
		$this->db->from($this->table_name);
		$this->db->select("campaign_messages.sent_ts, message_templates.reference");
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
		$this->db->join('enquiry_messages', 'campaign_messages.id = enquiry_messages.message_id');
		$this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id');
		$this->db->where('enquiry_messages.enquiry_id', $enquiry_id);
		$this->db->order_by("campaign_messages.sent_ts", 'desc');
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();

		}
		return 0;
	}
	function list_customer_ids_pending_campaign_types($campaign_types = array()) {
		$this->db->from($this->table_name);
		$this->db->distinct();
		$this->db->select('customer_messages.customer_id');
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');

		if(!empty($campaign_types)) {
			$this->db->where_in("campaigns.type_id", $campaign_types);
		}

		$this->db->where_in('campaign_messages.status_id', array(MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING, MESSAGE_STATUS_PROCESSING, MESSAGE_STATUS_ERROR));

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->customer_id;
		}

		$query->free_result();
		return $records;

	}
	function list_enquiry_ids_pending_campaign_types($campaign_types=array()) {
		$this->db->from($this->table_name);
		$this->db->distinct();
		$this->db->select('enquiry_messages.enquiry_id');
		$this->db->join('enquiry_messages', 'campaign_messages.id = enquiry_messages.message_id');
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
		if(!empty($campaign_types)) {
			$this->db->where_in("campaigns.type_id", $campaign_types);
		}

		$this->db->where_in('campaign_messages.status_id', array(MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING, MESSAGE_STATUS_PROCESSING, MESSAGE_STATUS_ERROR));

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->enquiry_id;
		}

		$query->free_result();
		return $records;

	}
	function list_customer_ids_from_messages_sent($from_ts=0) {
		$this->db->from($this->table_name);
		$this->db->distinct();
		$this->db->select('customer_messages.customer_id');
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');

		$this->db->where('campaign_messages.status_id', MESSAGE_STATUS_SENT);
		$this->db->where('campaign_messages.sent_ts >=', $from_ts);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->customer_id;
		}

		$query->free_result();
		return $records;

	}

	function list_enquiry_ids_from_messages_sent($from_ts) {
		$this->db->from($this->table_name);
		$this->db->distinct();
		$this->db->select('enquiry_messages.enquiry_id');
		$this->db->join('enquiry_messages', 'campaign_messages.id = enquiry_messages.message_id');

		$this->db->where('campaign_messages.status_id', MESSAGE_STATUS_SENT);
		$this->db->where('campaign_messages.sent_ts >=', $from_ts);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->enquiry_id;
		}

		$query->free_result();
		return $records;
	}



	function count_scheduled_messages($schedule_date_ymd) {
		$this->db->from($this->table_name);
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
		$this->db->where('campaign_messages.status_id', MESSAGE_STATUS_PENDING);
		$this->db->where('campaigns.schedule_date <=', $schedule_date_ymd);



		return $this->db->count_all_results();

	}

	function count_sent_messages($ts_from, $ts_to="", $only_opened = false) {
		$this->db->from($this->table_name);
		$this->db->where_in('status_id', array(MESSAGE_STATUS_SENT));
		$this->db->where('sent_ts >=', $ts_from);
		if($ts_to) {
			$this->db->where('sent_ts <=', $ts_to);
		}
		if($only_opened) {

			$this->db->where('open_count >', 0);
		}


		return $this->db->count_all_results();

	}
	function list_message_stats_by_date($offset = 0, $per_page = '', $sort_col = 'sent_date', $sort_order = 'desc') {
		$this->db->from($this->table_name);
		$this->db->select("DATE(FROM_UNIXTIME(sent_ts)) as sent_date,  count(*) as sent_count, sum(ceiling (open_count /1000)) as open_count");
		$this->db->group_by("sent_date");
		$this->db->where_in('status_id', array(MESSAGE_STATUS_SENT));

		if ($per_page != '') {
			$this->db->limit($per_page, $offset);
		}

		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
		}

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;


	}
	function count_message_stats_by_date() {
		$this->db->from($this->table_name);
		$this->db->select("DATE(FROM_UNIXTIME(sent_ts)) as sent_date");

		$this->db->group_by("sent_date");
		$this->db->where_in('status_id', array(MESSAGE_STATUS_SENT));


		return $this->db->count_all_results();
	}

	function count_messages_by_campaign_ids($campaign_ids=array()) {
		$this->db->from($this->table_name);

		if(!empty($campaign_ids)) {
			$this->db->where_in("campaign_id", $campaign_ids);
		}

		return $this->db->count_all_results();
	}

	function count_sent_messages_by_ts_campaign_types($ts_from, $ts_to,$campaign_types) {
		$this->db->from($this->table_name);
		$this->db->where("campaign_messages.status_id", MESSAGE_STATUS_SENT);

		if(!empty($campaign_types)) {
			$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
			$this->db->where_in("campaigns.type_id", $campaign_types);
		}

		$this->db->where('campaign_messages.sent_ts >=', $ts_from);
		$this->db->where('campaign_messages.sent_ts  <=', $ts_to);

		return $this->db->count_all_results();
	}

	function count_sent_customer_messages_since_ts($customer_id, $call_plus_template_type = "", $ts=0) {
		$this->db->from($this->table_name);

		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');
		if($call_plus_template_type) {
			$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
			$this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id');
			$this->db->where('message_templates.call_plus_type_id', $call_plus_template_type);
		}
		$this->db->where("campaign_messages.status_id", MESSAGE_STATUS_SENT);
		$this->db->where("campaign_messages.sent_ts >=", $ts);
		$this->db->where("customer_messages.customer_id",$customer_id);

		return $this->db->count_all_results();
	}

	function count_sent_customer_messages_by_campaign_type($campaign_type="") {
		$this->db->from($this->table_name);

		if($campaign_type) {
			$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
			$this->db->where("campaigns.type_id", $campaign_type);
		}
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');
		$this->db->join('customers', 'customer_messages.customer_id = customers.id');
		$this->db->where("campaign_messages.status_id", MESSAGE_STATUS_SENT);
		return $this->db->count_all_results();
	}

	function list_sent_customer_messages_by_campaign_type ($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $campaign_type_id="") {
		$this->db->from($this->table_name);
		$this->db->select('campaign_messages.*, customer_messages.customer_id, customers.company as customer_company, customers.first_name as customer_first_name,
		customers.last_name as customer_last_name, customers.customer_type as customer_type, customers.account_type as customer_account_type, customers.email as customer_email,
		customers.billing_country as customer_billing_country,  customers.shipping_country as customer_shipping_country');


		if($campaign_type_id) {
			$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
			$this->db->where("campaigns.type_id", $campaign_type_id);
		}

		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id');
		$this->db->join('customers', 'customer_messages.customer_id = customers.id');
		$this->db->where("campaign_messages.status_id", MESSAGE_STATUS_SENT);



		if ($per_page != '') {
			$this->db->limit($per_page, $offset);
		}

		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
		}



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function count_records($campaign_id="",  $status_ids=array(), $campaign_type_ids=array(),   $customer_id="", $enquiry_id="") {
		$this->db->from($this->table_name);
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id', 'left');
		$this->db->join('enquiry_messages', 'campaign_messages.id = enquiry_messages.message_id', 'left');

		if($campaign_id) {
			$this->db->where('campaign_messages.campaign_id', $campaign_id);
		}
		if(!empty($campaign_type_ids)) {
			$this->db->where_in('campaigns.type_id', $campaign_type_ids);
		}

		if($customer_id) {
			$this->db->where('customer_messages.customer_id', $customer_id);
		}
		if($enquiry_id) {
			$this->db->where('enquiry_messages.enquiry_id', $enquiry_id);
		}
		if(!empty($status_ids)) {
			$this->db->where_in('campaign_messages.status_id', $status_ids);
		}

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_cols = array('created'), $sort_order = 'desc', $campaign_id="", $status_ids=array(),  $campaign_type_ids=array(), $customer_id="", $enquiry_id="") {
		$this->db->from($this->table_name);

		$this->db->select('campaign_messages.*,  customer_messages.customer_id, enquiry_messages.enquiry_id, message_templates.name as template_name, message_templates.reference as template_reference, campaigns.schedule_date, campaigns.schedule_hour, campaigns.status_id as campaign_status_id, campaigns.from_email,campaigns.from_name, campaigns.reply_to_email,campaigns.reply_to_name, campaigns.type_id');
		$this->db->join('customer_messages', 'campaign_messages.id = customer_messages.message_id', 'left');
		$this->db->join('enquiry_messages', 'campaign_messages.id = enquiry_messages.message_id', 'left');

		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');

		$this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id');

		if($campaign_id) {
			$this->db->where('campaign_messages.campaign_id', $campaign_id);
		}
		if($customer_id) {
			$this->db->where('customer_messages.customer_id', $customer_id);
		}
		if($enquiry_id) {
			$this->db->where('enquiry_messages.enquiry_id', $enquiry_id);
		}
		if(!empty($campaign_type_ids)) {
			$this->db->where_in('campaigns.type_id', $campaign_type_ids);
		}

		if(!empty($status_ids)) {
			$this->db->where_in('campaign_messages.status_id', $status_ids);
		}

		if (!empty($sort_cols) && $sort_order != '') {
			foreach ($sort_cols as $sort_col) {
				$this->db->order_by($sort_col, $sort_order);
			}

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

	function get_non_error_message_count_by_custom_key_value($custom_key, $custom_value) {
		$this->db->from($this->table_name);
		$this->db->where('campaign_messages.custom_key', $custom_key);
		$this->db->where('campaign_messages.custom_value', $custom_value);
		$this->db->where('campaign_messages.status_id <>',  MESSAGE_STATUS_ERROR);

		return $this->db->count_all_results();
	}

	function get_summary_by_custom_key_value($custom_key, $custom_value) {
		$this->db->from($this->table_name);
		$this->db->select('sum(campaign_messages.open_count) as total_open_count, max(campaign_messages.sent_ts) as latest_sent_ts');


		$this->db->where('campaign_messages.custom_key', $custom_key);
		$this->db->where('campaign_messages.custom_value', $custom_value);

		$query = $this->db->get();


		foreach ($query->result() as $row) {
			return $row;
		}

		return NULL;
	}


}
/* End of file campaign_messages.php */
/* Location: ./application/models/campaign_messages.php */
