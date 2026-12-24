<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on May 08, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Fleet_details extends CI_Model {



	private $table_name = 'fleet_details';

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

	function update_by_matching_haulier($haulier, $data) {
		$this->db->where('haulier', $haulier);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}
	function get_is_duplicate_reg_number ($reg_number) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('reg_number', $reg_number);
		return $this->db->count_all_results() > 0;
	}
	function get_is_duplicate ($values) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		foreach ($values as $key=>$value) {
			$this->db->where($key, $value);
		}
		return $this->db->count_all_results() > 0;
	}

	function get_is_customer_id_exists($customer_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("customer_id", $customer_id);
		return $this->db->count_all_results() > 0;
	}
	function get_is_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $id);
		return $this->db->count_all_results() > 0;
	}

	function get_hauliers () {
		$this->db->from($this->table_name);
		$this->db->select('haulier');
		$this->db->order_by('haulier', 'asc');
		$this->db->group_by("haulier");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->haulier;
		}

		$query->free_result();
		return $records;

	}

	function get_haulier_count_assoc () {
		$this->db->from($this->table_name);
		$this->db->select('haulier, count(haulier) as count');
		$this->db->order_by('haulier', 'asc');
		$this->db->group_by("haulier");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[$row->haulier] = $row->count;
		}

		$query->free_result();
		return $records;

	}

	function get_make_count_assoc () {
		$this->db->from($this->table_name);
		$this->db->select('make, count(make) as count');
		$this->db->order_by('make', 'asc');
		$this->db->group_by("make");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[$row->make] = $row->count;
		}

		$query->free_result();
		return $records;

	}

	function count_records($customer_id="", $haulier="", $make="") {
		$this->db->from($this->table_name);
		if($customer_id) {
			$this->db->where('customer_id', $customer_id);
		}
		if($haulier) {
			$this->db->where('haulier', $haulier);
		}
		if($make) {
			$this->db->where('make', $make);
		}


		return $this->db->count_all_results();
	}

	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $customer_id="", $haulier="", $make="") {

		$this->db->from($this->table_name);

		if($customer_id) {
			$this->db->where('customer_id', $customer_id);
		}
		if($haulier) {
			$this->db->where('haulier', $haulier);
		}

		if($make) {
			$this->db->where('make', $make);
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
/* End of file Fleet_details.php */
/* Location: ./application/models/Fleet_details.php */
