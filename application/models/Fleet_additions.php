<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on September 05, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Fleet_additions extends CI_Model {

	private $table_name = 'fleet_additions';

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

	function get_by_item_id($item_id) {
		$this->db->where('item_id', $item_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
				return $query->row();
		}

		return NULL;
	}
	function get_by_call_uuid($call_uuid) {
		$this->db->where('call_uuid', $call_uuid);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
				return $query->row();
		}

		return NULL;
	}

	function get_is_actioned_value($id) {
		$this->db->select("is_actioned");
		$this->db->from($this->table_name);
		$this->db->where("id", $id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->is_actioned;
		}
		return 0;
	}

	function _set_criteria() {
		$this->db->where("fleet_additions.customer_id <>", 0);
		$this->db->where("fleet_additions.added_vehicle_types <>", '');
		$this->db->where("DATE(FROM_UNIXTIME(customers.account_ts))  <> DATE(fleet_additions.created)");
	//	$this->db->where("call_plus_forms.is_new_customer", VALUE_NO);
		$this->db->join('customers', 'fleet_additions.customer_id = customers.id', 'left');



	}



	function count_records() {
		$this->db->from($this->table_name);
		$this->_set_criteria();

		return $this->db->count_all_results();
	}
	function xxx() {
		$this->db->select("CONCAT(customer_id,', ', date(fleet_additions.created)) as added_date, fleet_additions.added_vehicle_types");
		$this->db->from($this->table_name);
		$this->db->distinct();
		//$this->db->group_by('added_date');
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc') {
		$this->db->select("customers.*, users.first_name as agent_first_name, users.last_name as agent_last_name, fleet_additions.call_uuid,fleet_additions.item_id, fleet_additions.added_vehicle_types, fleet_additions.is_actioned, fleet_additions.id as  fleet_addition_id, fleet_additions.created as fleet_addition_created");
		$this->db->from($this->table_name);
	//	$this->db->distinct();
		$this->db->join('users', 'fleet_additions.user_id = users.id', 'left');
		$this->_set_criteria();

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
/* End of file fleet_additions.php */
/* Location: ./application/models/fleet_additions.php */
