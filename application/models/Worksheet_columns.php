<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on April 10, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Worksheet_columns extends CI_Model {


	private $table_name = 'worksheet_columns';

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


	function get_by_worksheet_id_title ($worksheet_id, $title) {
		$this->db->where('worksheet_id', $worksheet_id);
		$this->db->where('title', $title);

		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return null;
	}

	function list_records($worksheet_id) {
		$this->db->from($this->table_name);
		$this->db->where('worksheet_id', $worksheet_id);
		$this->db->order_by('sequence', 'asc');

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}



}
/* End of file Worksheet_columns.php */
/* Location: ./application/models/Worksheet_columns.php */
