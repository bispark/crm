<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on May 30, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Customer_messages extends CI_Model {

	private $table_name = 'customer_messages';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($customer_id, $message_id)
	{
		$o = $this->get_by_customer_id_message_id($customer_id, $message_id);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array('customer_id' => $customer_id, 'message_id' => $message_id))) {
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
	function get_customer_id_by_message_id($message_id) {
		$this->db->where('message_id', $message_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->customer_id;
		}

		return NULL;

	}
	function get_by_customer_id_message_id($customer_id, $message_id) {
		$this->db->where('customer_id', $customer_id);
		$this->db->where('message_id', $message_id);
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





	function count_records() {
		$this->db->from($this->table_name);

		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'id', $sort_order = 'desc', $customer_id="") {
		$this->db->from($this->table_name);

		if($customer_id) {
			$this->db->where("customer_id", $customer_id);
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

/*
	function count_records($campaign_id="",  $status_ids=array(), $campaign_type_ids=array(),   $customer_id="") {
		$this->db->from($this->table_name);

		$this->db->join('campaign_messages', 'customer_messages.message_id = campaign_messages.id');
		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');

		if($campaign_id) {
			$this->db->where('campaign_messages.campaign_id', $campaign_id);
		}
		if(!empty($campaign_type_ids)) {
			$this->db->where_in('campaigns.type_id', $campaign_type_ids);
		}
		if($customer_id) {
		 $this->db->where('customer_messages.customer_id', $customer_id);
	 }

		if(!empty($status_ids)) {
			$this->db->where_in('campaign_messages.status_id', $status_ids);
		}

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $campaign_id="", $status_ids=array(),  $campaign_type_ids=array(), $customer_id="") {
		$this->db->from($this->table_name);

		$this->db->select('campaign_messages.*,  customer_messages.customer_id,  message_templates.name as template_name, campaigns.schedule_date, campaigns.schedule_hour, campaigns.from_email,campaigns.from_name, campaigns.reply_to_email,campaigns.reply_to_name, campaigns.type_id');
		$this->db->join('campaign_messages', 'customer_messages.message_id = campaign_messages.id');

		$this->db->join('campaigns', 'campaign_messages.campaign_id = campaigns.id');

		$this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id');

		if($campaign_id) {
			$this->db->where('campaign_messages.campaign_id', $campaign_id);
		}
		if($customer_id) {
			$this->db->where('customer_messages.customer_id', $customer_id);
		}

		if(!empty($campaign_type_ids)) {
			$this->db->where_in('campaigns.type_id', $campaign_type_ids);
		}
		if(!empty($status_ids)) {
			$this->db->where_in('campaign_messages.status_id', $status_ids);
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
 */


}
/* End of file customer_messages.php */
/* Location: ./application/models/customer_messages.php */
