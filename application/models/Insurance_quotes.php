<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Insurance_quotes extends CI_Model {

	//const SHIPMENT_DIRECTION_OUTBOUND = 1;
	//const SHIPMENT_DIRECTION_INBOUND = 2;

	const STATUS_UNCONFIRMED = 1;
 	const STATUS_CONFIRMED = 2;
	const STATUS_VOID = 3;

	const SHIPMENT_TYPE_MAIL_OR_PARCEL_POST = 7;

	const TRANSPORT_AIR_MODE = 1;

	private $table_name = 'insurance_quotes';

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

	function get_latest_api_ts() {
		$this->db->select("max(created_ts) as max_api_ts");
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

	function get_is_tracking_number_exists($tracking_number) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("tracking_number", $tracking_number);
		return $this->db->count_all_results() > 0;
	}

	function count_unconfirmed() {
			$this->db->from($this->table_name);

			$this->db->where("status_id", self::STATUS_UNCONFIRMED);
			return $this->db->count_all_results();
	}

	function count_by_order_id($order_id) {
		$this->db->from($this->table_name);
		$this->db->where("order_id", $order_id);

		return $this->db->count_all_results();
	}


	function count_records($status_id ="") {
		$this->db->from($this->table_name);
		if($status_id) {
			$this->db->where('status_id', $status_id);
		}


		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $status_id ="") {
		$this->db->from($this->table_name);
		if($status_id) {
			$this->db->where('status_id', $status_id);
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
/* End of file insurance_quotes.php */
/* Location: ./application/models/insurance_quotes.php */
