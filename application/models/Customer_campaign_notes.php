<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on December 22, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Customer_campaign_notes extends CI_Model {



	private $table_name = 'customer_campaign_notes';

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

	function get_is_campaign_note_exists($customer_id, $campaign_id) {
 	 $this->db->from($this->table_name);
 	 $this->db->limit(1);
 	 $this->db->where("campaign_id", $campaign_id);
	 $this->db->where("customer_id", $customer_id);
 	 return $this->db->count_all_results() > 0;
  }



}
/* End of file customer_campaign_notes.php */
/* Location: ./application/models/customer_campaign_notes.php */
