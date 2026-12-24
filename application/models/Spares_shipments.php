<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on January 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Spares_shipments extends CI_Model {

	private $table_name = 'spares_shipments';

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

	function get_is_order_id_exists($order_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("order_id", $order_id);
		return $this->db->count_all_results() > 0;
	}


	function get_tracking_tag_count_assoc () {
		$this->db->from($this->table_name);
		$this->db->select('trackings.tag as tracking_tag, count(trackings.tag) as count');
		$this->db->join('trackings', 'spares_shipments.tracking_number = trackings.tracking_number');

		$this->db->group_by("trackings.tag");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[$row->tracking_tag] = $row->count;
		}

		$query->free_result();
		return $records;

	}

	function list_non_delivered_tracking_numbers() {
		$this->db->from($this->table_name);
		$this->db->select('spares_shipments.tracking_number as shipment_tracking_number');
		$this->db->join('trackings', 'spares_shipments.tracking_number = trackings.tracking_number');

		$this->db->where("trackings.tag <>", 'delivered');








		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->shipment_tracking_number;
		}

		$query->free_result();
		return $records;

	}




	function count_records($filter_tracking_tag="",$filter_completion_status = "",  $customer_id="") {
		$this->db->from($this->table_name);
		if($filter_tracking_tag) {
			$this->db->where("trackings.tag",$filter_tracking_tag);
		}
		if($filter_completion_status) {
			$this->db->where("spares_shipments.is_completed",$filter_completion_status);
		}
		if($customer_id) {
			$this->db->where("orders.customer_id", $customer_id);
		}
		$this->db->join('trackings', 'spares_shipments.tracking_number = trackings.tracking_number', 'left');
		$this->db->join('orders', 'spares_shipments.order_id = orders.id', 'left');

		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'trackings.api_ts', $sort_order = 'desc',  $filter_tracking_tag="", $filter_completion_status = "", $customer_id="") {
		$this->db->from($this->table_name);
		$this->db->select('spares_shipments.*, trackings.tag as tracking_tag, trackings.api_ts as tracking_api_ts, trackings.estimated_delivery_ts as estimated_delivery_ts');
		$this->db->join('trackings', 'spares_shipments.tracking_number = trackings.tracking_number', 'left');
		$this->db->join('orders', 'spares_shipments.order_id = orders.id', 'left');

		if($filter_tracking_tag) {
			$this->db->where("trackings.tag",$filter_tracking_tag);
		}
		if($filter_completion_status) {
			$this->db->where("spares_shipments.is_completed",$filter_completion_status);
		}

		if($customer_id) {
			$this->db->where("orders.customer_id", $customer_id);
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
/* End of file spares_shipments.php */
/* Location: ./application/models/spares_shipments.php */
