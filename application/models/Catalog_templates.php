<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 14, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Catalog_templates extends CI_Model {



	private $table_name = 'catalog_templates';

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
	function truncate () {
		//$this->db->query("DELETE  from ".$this->table_name." where 1");
	}

	function count_records() {
		$this->db->from($this->table_name);


		return $this->db->count_all_results();
	}

	function list_records() {
		$this->db->from($this->table_name);
		$this->db->order_by('name', 'asc');

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}


}
/* End of file invoices.php */
/* Location: ./application/models/invoices.php */
