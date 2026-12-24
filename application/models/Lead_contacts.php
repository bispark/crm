<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on August 04, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Lead_contacts extends CI_Model {



	private $table_name = 'lead_contacts';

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

	function get_is_lead_id_exists($lead_id) {
 	 $this->db->from($this->table_name);
 	 $this->db->limit(1);
 	 $this->db->where("vq_lead_id", $lead_id);
 	 return $this->db->count_all_results() > 0;
  }



	function count_records($lead_ids=array()) {
			$this->db->from($this->table_name);

			if(!empty($lead_ids)) {
				//$this->db->where('vq_lead_id', $lead_id);
				$this->db->where_in('vq_lead_id', $lead_ids);
			}
			return $this->db->count_all_results();
		}


		function list_records($offset = 0, $per_page = '', $sort_col = 'first_name', $sort_order = 'asc', $lead_ids=array()) {
			$this->db->from($this->table_name);
			if(!empty($lead_ids)) {
				//$this->db->where('vq_lead_id', $lead_id);
				$this->db->where_in('vq_lead_id', $lead_ids);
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
/* End of file Lead_contacts.php */
/* Location: ./application/models/Lead_contacts.php */
