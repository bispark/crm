<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on May 02, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Short_message_attachments extends CI_Model {

	private $table_name = 'short_message_attachments';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($short_message_id, $file_name, $content_type)
	{
		$o = $this->get_by_short_message_id_file_name($short_message_id, $file_name);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array('short_message_id' => $short_message_id, 'file_name' => $file_name, 'content_type' => $content_type))) {
				return $this->db->insert_id();
			}

		}
		return $o->id;
	}
	function get_by_pk($id) {
		$this->db->where('id', $id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
		return $query->row();
		return NULL;
	}
	function get_by_short_message_id_file_name($short_message_id, $file_name) {
		$this->db->where('short_message_id', $short_message_id);
		$this->db->where('file_name', $file_name);
		$this->db->limit(1);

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

	function list_file_names ($short_message_id) {
		$this->db->from($this->table_name);

		$this->db->where("short_message_id", $short_message_id);
		$this->db->order_by('id', 'asc');




		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->file_name;
		}

		$query->free_result();
		return $records;

	}



	function count_records() {
		$this->db->from($this->table_name);

		return $this->db->count_all_results();
	}



	function list_records($short_message_id, $sort_col = 'id', $sort_order = 'asc' ) {
		$this->db->from($this->table_name);

		$this->db->where("short_message_id", $short_message_id);


		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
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
/* End of file short_message_attachments.php */
/* Location: ./application/models/short_message_attachments.php */
