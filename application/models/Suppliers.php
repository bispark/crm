<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on January 08, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Suppliers extends CI_Model {




	private $table_name = 'suppliers';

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
	function get_by_pk($supplier_id) {
		$this->db->where('id', $supplier_id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
			return $query->row();
		return NULL;
	}



	function get_by_email($email) {
		$this->db->where('email', $email);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_is_email_exists($email) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(email)=', strtolower($email));
		return $this->db->count_all_results() > 0;
	}


	function update($supplier_id, $data) {
		$this->db->where('id', $supplier_id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}
	function delete($supplier_id) {

		$this->db->where('id', $supplier_id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}


 function list_supplier_names() {
	$this->db->from($this->table_name);
	$this->db->select("first_name, last_name");
	$this->db->order_by("first_name", "asc");


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->first_name. " ".$row->last_name;
	}

	$query->free_result();
	return $records;

}



	function count_records($filter=array()) {
		$this->db->from($this->table_name);
		if(!empty($filter)) {
			foreach ($filter as $k=>$v) {
				if($k == 'filter_supplier') {
					$this->db->where( "(suppliers.first_name like '%".$v."%' OR suppliers.last_name like '%".$v."%' OR suppliers.email like '%".$v."%') ");
				}
				else {
					$this->db->where($k, $v);
				}
			}
		}

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $filter=array()) {
		$this->db->from($this->table_name);
		if(!empty($filter)) {
			foreach ($filter as $k=>$v) {
				if($k == 'filter_supplier') {
					$this->db->where( "(suppliers.first_name like '%".$v."%' OR suppliers.last_name like '%".$v."%' OR suppliers.email like '%".$v."%') ");
				}
				else {
					$this->db->where($k, $v);
				}

			}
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
/* End of file suppliers.php */
/* Location: ./application/models/suppliers.php */
