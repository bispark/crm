<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on January 27, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Vq_lead_notes extends CI_Model {

	private $table_name = 'vq_lead_notes';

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

	function get_latest_ts($vq_lead_id) {
		$this->db->select("UNIX_TIMESTAMP(modified) as modified");
		$this->db->from($this->table_name);
		$this->db->where("vq_lead_id", $vq_lead_id);
		$this->db->order_by("modified", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->modified;
		}
	return 0;

	}


	function count_records($callback_required="", $vq_lead_id="", $criteria="") {
		$this->db->from($this->table_name);
		if($callback_required) {
			$this->db->where("vq_lead_notes.callback_required", $callback_required);
		}
		if($vq_lead_id) {
			$this->db->where("vq_lead_notes.vq_lead_id", $vq_lead_id);
		}
		if($criteria) {
				$this->db->where($criteria);
		}


		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $callback_required="", $vq_lead_id="", $criteria="") {
		$this->db->from($this->table_name);
		$this->db->select('vq_lead_notes.*, users.first_name, users.last_name, users.avatar, vq_leads.contact_name as vq_lead_contact_name,  vq_leads.company as vq_lead_company');
		$this->db->join('users', 'vq_lead_notes.user_id = users.id');
		$this->db->join('vq_leads', 'vq_lead_notes.vq_lead_id = vq_leads.id');
		if($callback_required) {
			$this->db->where("vq_lead_notes.callback_required", $callback_required);
		}
		if($vq_lead_id) {
			$this->db->where("vq_lead_notes.vq_lead_id", $vq_lead_id);
		}
		if($criteria) {
				$this->db->where($criteria);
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
/* End of file vq_lead_notes.php */
/* Location: ./application/models/vq_lead_notes.php */
