<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 26, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Short_campaign_messages extends CI_Model {

	private $table_name = 'short_campaign_messages';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($short_campaign_id, $short_message_id)
	{
		$o = $this->get_by_short_campaign_id_short_message_id($short_campaign_id, $short_message_id);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array('short_campaign_id' => $short_campaign_id, 'short_message_id' => $short_message_id))) {
				return $this->db->insert_id();
			}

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
	function get_short_campaign_id_by_short_message_id($short_message_id) {
		$this->db->where('short_message_id', $short_message_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->short_campaign_id;
		}

		return NULL;

	}
	function get_by_short_campaign_id_short_message_id($short_campaign_id, $short_message_id) {
		$this->db->where('short_campaign_id', $short_campaign_id);
		$this->db->where('short_message_id', $short_message_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}



	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}


	function count_records_by_short_message_status() {
		$this->db->from($this->table_name);

		return $this->db->count_all_results();
	}

	function get_latest_customer_sent_ts_message_ref($customer_id) {
		 $this->db->from($this->table_name);
		 $this->db->select("short_messages.message_ts, message_templates.reference");
		 $this->db->join('short_messages', 'short_campaign_messages.short_message_id = short_messages.id');
		 $this->db->join('short_campaigns', 'short_campaign_messages.short_campaign_id = short_campaigns.id');
		 $this->db->join('customer_short_messages', 'short_messages.id = customer_short_messages.short_message_id');
		 $this->db->join('message_templates', 'short_campaigns.message_template_id = message_templates.id');
		 $this->db->where('customer_short_messages.customer_id', $customer_id);
		 $this->db->order_by("short_messages.message_ts", 'desc');
		 $this->db->limit(1);
		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 return $query->row();

		 }
	 return 0;
 }
 function count_sent_customer_short_messages_since_ts($customer_id,  $ts=0) {
	 $this->db->from($this->table_name);

	 $this->db->join('short_messages', 'short_campaign_messages.short_message_id = short_messages.id');
	 $this->db->join('customer_short_messages', 'short_messages.id = customer_short_messages.short_message_id');
	 $this->db->where('customer_short_messages.customer_id', $customer_id);

	 $this->db->where("short_messages.status_id", MESSAGE_STATUS_SENT);
	 $this->db->where("short_messages.message_ts >=", $ts);


	 return $this->db->count_all_results();
 }

	function list_customer_ids_pending_campaign_types($short_campaign_types = array()) {
	 $this->db->from($this->table_name);
	 $this->db->distinct();
	 $this->db->select('customer_short_messages.customer_id');
	 $this->db->join('short_messages', 'short_campaign_messages.short_message_id = short_messages.id');
	 $this->db->join('customer_short_messages', 'short_campaign_messages.short_message_id = customer_short_messages.short_message_id');



	 if(!empty($short_campaign_types)) {
		 $this->db->join('short_campaigns', 'short_campaign_messages.short_campaign_id = short_campaigns.id');
		 $this->db->where_in("short_campaigns.type_id", $short_campaign_types);
	 }

	 $this->db->where_in('short_messages.status_id', array(MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING, MESSAGE_STATUS_PROCESSING, MESSAGE_STATUS_ERROR), MESSAGE_STATUS_QUEUED);

	 $query = $this->db->get();

	 $records = array ();
	 foreach ($query->result() as $row) {
		 $records[] = $row->customer_id;
	 }

	 $query->free_result();
	 return $records;

 }





	function count_records( $short_campaign_id="") {
		$this->db->from($this->table_name);
		if($short_campaign_id) {
	 	 $this->db->where("short_campaign_id", $short_campaign_id);
	  }
		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'id', $sort_order = 'desc', $short_campaign_id="") {
		$this->db->from($this->table_name);

		if($short_campaign_id) {
			$this->db->where("short_campaign_id", $short_campaign_id);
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
/* End of file short_campaign_messages.php */
/* Location: ./application/models/Short_campaign_messages.php */
