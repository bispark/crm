<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 17, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Leadinfo_notes extends CI_Model {

	private $table_name = 'leadinfo_notes';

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

	function get_latest_ts($leadinfo_details_id) {
		$this->db->select("UNIX_TIMESTAMP(modified) as modified");
		$this->db->from($this->table_name);
		$this->db->where("leadinfo_details_id", $leadinfo_details_id);
		$this->db->order_by("modified", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->modified;
		}
	return 0;

	}


	function count_records($callback_required="", $leadinfo_details_id="", $criteria="") {
		$this->db->from($this->table_name);
		if($callback_required) {
			$this->db->where("leadinfo_notes.callback_required", $callback_required);
		}
		if($leadinfo_details_id) {
			$this->db->where("leadinfo_notes.leadinfo_details_id", $leadinfo_details_id);
		}
		if($criteria) {
				$this->db->where($criteria);
		}


		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $callback_required="", $leadinfo_details_id="", $criteria="") {
		$this->db->from($this->table_name);
		$this->db->select('leadinfo_notes.*, users.first_name, users.last_name, users.avatar, leadinfo_details.contact_name as leadinfo_contact_name,  leadinfo_details.company as leadinfo_company');
		$this->db->join('users', 'leadinfo_notes.user_id = users.id');
		$this->db->join('leadinfo_details', 'leadinfo_notes.leadinfo_details_id = leadinfo_details.id');
		if($callback_required) {
			$this->db->where("leadinfo_notes.callback_required", $callback_required);
		}
		if($leadinfo_details_id) {
			$this->db->where("leadinfo_notes.leadinfo_details_id", $leadinfo_details_id);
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
/* End of file leadinfo_notes.php */
/* Location: ./application/models/leadinfo_notes.php */
