<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on July 16, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Private_files extends CI_Model {


	private $table_name = 'private_files';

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


	function get_by_file_name($file_name) {
		$this->db->where('file_name', $file_name);



		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
	function get_is_file_name_exists($file_name) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("file_name", $file_name);
		return $this->db->count_all_results() > 0;
	}


}
/* End of file Private_files.php */
/* Location: ./application/models/Private_files.php */
