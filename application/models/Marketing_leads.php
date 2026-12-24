<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on January 28, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Marketing_leads extends CI_Model {



	private $table_name = 'marketing_leads';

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
	function get_is_duplicate ($values) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		foreach ($values as $key=>$value) {
				$this->db->where($key, $value);
		}
		return $this->db->count_all_results() > 0;
	}
	function get_is_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $id);
		return $this->db->count_all_results() > 0;
	}

	function get_is_email_exists($email) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("email", $email);
		return $this->db->count_all_results() > 0;
	}

	function get_is_email_exists_by_phone_approx($phone) {
		$this->db->from($this->table_name);
		$approx_phone = substr(get_all_spaces_removed($phone), -10);
		$this->db->like("REPLACE(phone, ' ', '')", "$approx_phone", 'before');
		$this->db->where("email <>", '');
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}

	



	function count_new_potential_leads($exclude_completed=false) {
		$this->db->select('marketing_leads.id');
			$this->db->from($this->table_name);
			$this->db->join('marketing_lead_notes', 'marketing_leads.id = marketing_lead_notes.marketing_lead_id', 'left');
			$this->db->where("marketing_lead_notes.id",null);
			$this->db->where("marketing_leads.agent_action",'');

			if($exclude_completed) {
 			 $this->db->where(	'is_completed', VALUE_NO);
 		 }

			return $this->db->count_all_results();
	}

	function _get_search_criteria ($search_text_arg) {
		$search_text = $this->db->escape_like_str($search_text_arg);
		return " ((contact_name like '%$search_text%') or " .
				"(email like '%$search_text%') or " .
				"(phone like '%$search_text%') or " .
				"(company like '%$search_text%') or " .
				"(city like '%$search_text%') or " .
				"(postcode like '%$search_text%') or " .
				"(CAST(customer_id as CHAR) ='$search_text'))";
	}


	function count_records($search_text="",$exclude_completed=false) {
			$this->db->from($this->table_name);
			if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
			}
			if($exclude_completed) {
 			 $this->db->where(	'is_completed', VALUE_NO);
 		 }


			return $this->db->count_all_results();
		}

	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc',$search_text="", $exclude_completed=false) {

		$this->db->from($this->table_name);
		if($search_text) {
			$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
		}
		if($exclude_completed) {
		 $this->db->where(	'is_completed', VALUE_NO);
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
/* End of file Marketing_leads.php */
/* Location: ./application/models/Marketing_leads.php */
