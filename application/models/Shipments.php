<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on August 01, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Shipments extends CI_Model {

	const DELIVERY_CONFIRMATION_CAMPAIGN_MESSAGE_CUSTOM_KEY = 'delivery_confirmed_tn';

	private $table_name = 'shipments';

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

	function get_by_tracking_number($tracking_number) {
		$this->db->from($this->table_name);
		$this->db->where('tracking_number', $tracking_number);

		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row;
		}
		return null;
	}

	function get_order_id($id) {
		$this->db->from($this->table_name);
		$this->db->select('order_id');
		$this->db->where('id', $id);

		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->order_id;
		}
		return false;
	}
	function get_tracking_number_by_order_id($order_id) {
		$this->db->from($this->table_name);
		$this->db->select('tracking_number');
		$this->db->where('order_id', $order_id);

		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if($row) {
				return $row->tracking_number;
			}
		}
		return false;
	}

	function get_order_id_by_tracking_number($tracking_number) {
		$this->db->from($this->table_name);
		$this->db->select('order_id');
		$this->db->where('tracking_number', $tracking_number);

		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if($row) {
				return $row->order_id;
			}
		}
		return false;
	}

	function get_is_cve_the_sender($tracking_number) {
		$this->db->from($this->table_name);
		$this->db->where('tracking_number', $tracking_number);
		$this->db->where('sender_zip', "S40 2WB");

		$this->db->limit(1);
	  return $this->db->count_all_results() > 0;
	}


	function list_records_by_order_id($order_id) {
		$this->db->from($this->table_name);

		$this->db->where("order_id", $order_id);
		$this->db->order_by('created_ts', 'desc');


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}


	function list_records_created_after_ts($from_ts) {
		$this->db->from($this->table_name);

		$this->db->where("created_ts >=", $from_ts);
		$this->db->order_by('created_ts', 'desc');





		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}
/*
	function count_by_tracking_tag ($tracking_tag) {
		$this->db->from($this->table_name);
		$this->db->join('trackings', 'shipments.tracking_number = trackings.tracking_number');
		$this->db->where("LOWER(trackings.tag)", strtolower($tracking_tag));
		$this->db->where("shipments.is_excluded", VALUE_NO);


	  return $this->db->count_all_results();

	}
*/



	function list_non_delivered_tracking_numbers($from_ts='', $order_status_ids=array()) {
		$this->db->from($this->table_name);
		$this->db->select('shipments.tracking_number as shipment_tracking_number');
		$this->db->join('trackings', 'shipments.tracking_number = trackings.tracking_number');
	  $this->db->join('orders', 'shipments.order_id = orders.id');

		$this->db->where("trackings.tag <>", 'delivered');
		if($from_ts) {
			$this->db->where("shipments.created_ts >=", $from_ts);
		}

		if(!empty($order_status_ids)) {
			$this->db->where_in("orders.status_id",$order_status_ids);
		}





		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->shipment_tracking_number;
		}

		$query->free_result();
		return $records;

	}

	function count_order_collections( $customer_id = "", $status_ids = array()) {
			$this->db->from($this->table_name);
			$this->db->join('orders', 'shipments.order_id = orders.id');

			if($customer_id) {
				$this->db->where("orders.customer_id", $customer_id);
			}
			$this->db->where("shipments.is_excluded", VALUE_NO);
			if(!empty($status_ids)) {
				$this->db->where_in("orders.status_id",$status_ids);
			}

			return $this->db->count_all_results();
		}


	function list_order_collections($offset = 0, $per_page = '', $sort_col = 'orders.id', $sort_order = 'desc', $customer_id = "", $status_ids = array()) {
		$this->db->from($this->table_name);
		//campaign_messages.open_count as message_open_count,
		$this->db->select('orders.internal_reference, shipments.order_id, shipments.tracking_number, orders.customer_id,
		 campaign_messages.sent_ts as message_sent_ts,   campaign_messages.error as message_error, campaign_messages.status_id as message_status_id,
		repair_requests.uid, repair_requests.id as repair_request_id, ,repair_requests.is_form_already_completed, repair_requests.completed_form_uploaded, repair_requests.t_c_accepted, repair_requests.campaign_message_id, repair_requests.status_id as repair_request_status_id'
	);

		$this->db->join('orders', 'shipments.order_id = orders.id');
		$this->db->join('customers', 'orders.customer_id = customers.id');
		$this->db->join('repair_requests', 'shipments.order_id = repair_requests.order_id', 'left');
		$this->db->join('campaign_messages', 'repair_requests.campaign_message_id = campaign_messages.id', 'left');
		//$this->db->join('trackings', 'shipments.tracking_number = trackings.tracking_number');

		if($customer_id) {
			$this->db->where("orders.customer_id", $customer_id);
		}
		$this->db->where("shipments.is_excluded", VALUE_NO);

	//	$this->db->where("orders.is_closed", VALUE_NO);
		//$this->db->where("trackings.tag <>", 'delivered');

		//collection
		//$this->db->where("shipments.recipient_zip", $this->config->item('collection_postcode'));

		if(!empty($status_ids)) {
			$this->db->where_in("orders.status_id",$status_ids);
			//$this->db->or_where_in("orders.id", array('20029408', '20029413'));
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


	function count_records($filter=array(),  $criteria="") {
			$this->db->from($this->table_name);
			if(!empty($filter)) {
				foreach ($filter as $k=>$v) {
					$this->db->where($k, $v);
				}
			}
			if($criteria) {
				$this->db->where($criteria);
			}

			return $this->db->count_all_results();
		}


		function list_records($offset = 0, $per_page = '', $sort_col = '', $sort_order = '', $filter=array(), $criteria="", $cols=array()) {
			$this->db->from($this->table_name);
			if(!empty($filter)) {
				foreach ($filter as $k=>$v) {
						$this->db->where($k, $v);
				}
			}
			if(!empty($cols)) {
				$this->db->select(@implode(", ", $cols));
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



}
/* End of file shipments.php */
/* Location: ./application/models/shipments.php */
