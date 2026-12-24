<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on May 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Contact_short_messages extends CI_Model {

	private $table_name = 'contact_short_messages';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($contact_id, $short_message_id)
	{
		$o = $this->get_by_contact_id_short_message_id($contact_id, $short_message_id);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array('contact_id' => $contact_id, 'short_message_id' => $short_message_id))) {
				return $this->db->insert_id();
			}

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
	function get_contact_id_by_short_message_id($short_message_id) {
		$this->db->where('short_message_id', $short_message_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->contact_id;
		}

		return NULL;

	}
	function get_by_contact_id_short_message_id($contact_id, $short_message_id) {
		$this->db->where('contact_id', $contact_id);
		$this->db->where('short_message_id', $short_message_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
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





	function count_records($contact_id="") {
		$this->db->from($this->table_name);
		if($contact_id) {
			$this->db->where("contact_id", $contact_id);
		}
		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'id', $sort_order = 'desc', $contact_id="") {
		$this->db->from($this->table_name);

		if($contact_id) {
			$this->db->where("contact_id", $contact_id);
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
/* End of file Contact_short_messages.php */
/* Location: ./application/models/Contact_short_messages.php */
