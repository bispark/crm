<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 23, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Customer_short_messages extends CI_Model {

	private $table_name = 'customer_short_messages';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($customer_id, $short_message_id)
	{
		$o = $this->get_by_customer_id_short_message_id($customer_id, $short_message_id);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array('customer_id' => $customer_id, 'short_message_id' => $short_message_id))) {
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
	function get_customer_id_by_short_message_id($short_message_id) {
		$this->db->where('short_message_id', $short_message_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->customer_id;
		}

		return NULL;

	}
	function get_by_customer_id_short_message_id($customer_id, $short_message_id) {
		$this->db->where('customer_id', $customer_id);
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





	function count_records() {
		$this->db->from($this->table_name);

		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'id', $sort_order = 'desc', $customer_id="") {
		$this->db->from($this->table_name);

		if($customer_id) {
			$this->db->where("customer_id", $customer_id);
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
/* End of file customer_short_messages.php */
/* Location: ./application/models/customer_short_messages.php */
