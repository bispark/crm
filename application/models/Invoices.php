<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 07, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Invoices extends CI_Model {



	private $table_name = 'invoices';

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

	function get_latest_invoice_ts($order_ids) {
			$this->db->select("api_ts");
			$this->db->from($this->table_name);
			$this->db->where_in("order_id", $order_ids);
			$this->db->order_by("api_ts", "desc");
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				return $row->api_ts;
			}
		return 0;
	}

	function get_customer_id($invoice_id) {
		$this->db->from($this->table_name);
		$this->db->select('invoices.id, orders.customer_id');
		$this->db->join('orders', 'invoices.order_id = orders.id');


		$this->db->where("invoices.id", $invoice_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->customer_id;
		}
		return false;
	}



}
/* End of file invoices.php */
/* Location: ./application/models/invoices.php */
