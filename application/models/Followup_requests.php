<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on September 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Followup_requests extends CI_Model {




	private $table_name = 'followup_requests';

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




	function get_is_order_id_exists($order_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('order_id', strtolower($order_id));
		return $this->db->count_all_results() > 0;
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

	function count_pending_conclusions() {
		$this->db->from($this->table_name);
		$this->db->where('conclusion', '');
		$this->db->or_where('conclusion', null);
		return $this->db->count_all_results();
	}

	function count_records() {
		$this->db->from($this->table_name);
		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc') {
		$this->db->select('followup_requests.*, items.name as part_name, orders.closed_ts as order_closed_ts,   users.first_name as engineer_first_name, users.last_name as engineer_last_name,  customers.id as customer_id, customers.company as customer_company,  customers.first_name as customer_first_name, customers.last_name as customer_last_name');

		$this->db->join('orders', 'followup_requests.order_id = orders.id');
		$this->db->join('customers', 'orders.customer_id = customers.id');
		$this->db->join('users', 'followup_requests.engineer_id = users.id', 'left');
		$this->db->join('items', ' (followup_requests.order_id = items.order_id AND followup_requests.part_number = items.part_number)', 'left');

		$this->db->from($this->table_name);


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
/* End of file followup_requests.php */
/* Location: ./application/models/followup_requests.php */
