<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 27, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Linked_accounts extends CI_Model {

	private $table_name = 'linked_accounts';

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
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_is_parent_id($customer_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('parent_id', $customer_id);
		return $this->db->count_all_results() > 0;
	}


	function get_is_child_id($customer_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('child_id', $customer_id);
		return $this->db->count_all_results() > 0;
	}




	function get_child_accounts($customer_id) {
		$this->db->from($this->table_name);
		$this->db->select('linked_accounts.id as linked_account_id, customers.id as linked_customer_id, customers.company as linked_customer_company');
		$this->db->join('customers', 'linked_accounts.child_id = customers.id');
		$this->db->where('linked_accounts.parent_id', $customer_id);
		$query = $this->db->get();

		$records = array ();


		foreach ($query->result() as $row) {
			$records[] =  $row;
		}

		$query->free_result();
		return $records;
	}

	function get_parent_account($customer_id) {
		$this->db->from($this->table_name);
		$this->db->select('linked_accounts.id as linked_account_id, customers.id as linked_customer_id, customers.company as linked_customer_company');
		$this->db->join('customers', 'linked_accounts.parent_id = customers.id');
		$this->db->where('linked_accounts.child_id', $customer_id);
		$this->db->limit(1);
		$query = $this->db->get();

		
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



}
/* End of file Linked_accounts.php */
/* Location: ./application/models/Linked_accounts.php */
