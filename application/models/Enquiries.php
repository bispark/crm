<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on January 21, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Enquiries extends CI_Model {

	const FILTER_COMPLETED = 1;
	const FILTER_NOT_COMPLETED = 2;
	const FILTER_ALL = 3;

	const SELECTED_COMPLETION_STATUS_FILTER_KEY = "selected_enquiry_completion_status";

	const DATA_SOURCE_NONE = 0;
	const DATA_SOURCE_FORMINATOR = 1;


	private $table_name = 'enquiries';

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
	function get_by_pk($id, $cols = array()) {
		$this->db->where('id', $id);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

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

	function unset_skipped_campaigns ($ts) {
		$this->db->where('skipped_ts >', 0);
		$this->db->where('skipped_ts <=', $ts);
		$this->db->update($this->table_name, array('skipped_ts'=>0));
		return TRUE;
	}

	function get_enquiry_id($email) {
			$this->db->select("id");
			$this->db->where("email", $email);
			$this->db->from($this->table_name);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row))  {
					return $row->id;
				}
			}
		return NULL;
	}

	function get_company($enquiry_id){
		$this->db->select("company");
		$this->db->where("id", $enquiry_id);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->company;
			}
		}
		return '';
	}

	function get_phone($enquiry_id) {
		$this->db->select("phone");
		$this->db->from($this->table_name);
		$this->db->where("id", $enquiry_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->phone;
		}
	return '';
	}


	function get_enquiry_id_by_phone($phone) {
			$this->db->select("id");
			$this->db->where("phone", $phone);
			$this->db->from($this->table_name);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row))  {
					return $row->id;
				}
			}
		return NULL;
	}

	function get_enquiry_id_by_phone_approx($phone) {
			$approx_phone = substr(get_all_spaces_removed($phone), -10);
			$this->db->select("id");
		 	$this->db->like("REPLACE(phone, ' ', '')", "$approx_phone", 'before');
			$this->db->from($this->table_name);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row))  {
					return $row->id;
				}
			}
		return NULL;
	}
	function get_is_id_exists($enquiry_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $enquiry_id);
		return $this->db->count_all_results() > 0;
	}


	function get_email($id) {
		$this->db->select("email");
		$this->db->from($this->table_name);
		$this->db->where("id", $id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->email;
		}
	return '';
	}
	function get_by_email($email, $cols = array()) {
		$this->db->where('email', $email);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
			return $query->row();
		return NULL;
	}
	function get_is_phone_exists($phone) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("phone", $phone);
		return $this->db->count_all_results() > 0;
	}
	function get_is_phone_matching($phone) {
		$approx_phone = substr($phone, -10);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->like("phone", "$approx_phone", 'before');
		return $this->db->count_all_results() > 0;
	}
	function get_is_email_exists($email) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("email", $email);
		return $this->db->count_all_results() > 0;
	}
	function get_is_duplicate ($values) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		foreach ($values as $key=>$value) {
				$this->db->where($key, $value);
		}
		return $this->db->count_all_results() > 0;
	}
	function get_by_api_ts($api_ts) {
		$this->db->where('api_ts', $api_ts);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
			return $query->row();
		return NULL;
	}

	function list_countries () {
		$this->db->from($this->table_name);
		$this->db->select('country');

		$this->db->group_by("country");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->country;
		}

		$query->free_result();
		return $records;

	}


	function count_by_data_source_id($data_source_id="", $date_ymd="") {
			$this->db->from($this->table_name);

			if($data_source_id) {
				$this->db->where(	'data_source_id', $data_source_id);
			}
			if($date_ymd) {
				$this->db->where(	'date(created)', $date_ymd);
			}



			return $this->db->count_all_results();
	}
	function count_new_potential_leads($completion_status_filter="") {
			$this->db->select('enquiries.id');
			$this->db->from($this->table_name);
			$this->db->join('enquiry_notes', 'enquiries.id = enquiry_notes.enquiry_id', 'left');
			$this->db->where("enquiry_notes.id",null);
			$this->db->where("enquiries.agent_action",'');
			if($completion_status_filter == self::FILTER_COMPLETED) {
				$this->db->where(	'is_completed', VALUE_YES);
			}
			else if($completion_status_filter == self::FILTER_NOT_COMPLETED) {
				$this->db->where(	'is_completed', VALUE_NO);
			}

			return $this->db->count_all_results();
	}
	function _get_search_criteria ($search_text_arg) {
		$search_text = $this->db->escape_like_str($search_text_arg);
		return " ((enquiries.contact_name like '%$search_text%') or " .
				"(enquiries.email like '%$search_text%') or " .
				"(enquiries.vrm like '%$search_text%') or " .
				"(enquiries.phone like '%$search_text%') or " .
				"(enquiries.company like '%$search_text%') or " .
				"(enquiries.postcode like '%$search_text%') or " .
				"(CAST(enquiries.customer_id as CHAR) ='$search_text'))";
	}

	function search_by_term ($term) {
		$this->db->select('contact_name, email, phone, company, id');
		$this->db->from($this->table_name);
		$search_text = " ((enquiries.contact_name like '%$term%') or " .
				"(enquiries.email like '%$term%') or " .
				"(enquiries.phone like '%$term%') or " .
				"(CAST(enquiries.id as CHAR) ='$term') or ".
				"(enquiries.company like '%$term%') )";
		$this->db->where(	$search_text, NULL, false);
		$sort_col = 'enquiries.contact_name';
		$sort_order = 'asc';
		$this->db->order_by($sort_col, $sort_order);
		$this->db->limit(10);
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;

	}
	function count_records($search_text="",  $criteria='', $completion_status_filter="") {
			$this->db->from($this->table_name);
			if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
			}
			if($completion_status_filter == self::FILTER_COMPLETED) {
				$this->db->where(	'is_completed', VALUE_YES);
			}
			else if($completion_status_filter == self::FILTER_NOT_COMPLETED) {
				$this->db->where(	'is_completed', VALUE_NO);
			}
			if($criteria) {
					$this->db->where($criteria);
			}


			return $this->db->count_all_results();
		}

	function list_records($offset = 0, $per_page = '', $sort_col = 'api_ts', $sort_order = 'desc', $search_text="", $cols=array(), $criteria="", $completion_status_filter="") {
		$this->db->select('enquiries.*, users.first_name as agent_name');
		$this->db->from($this->table_name);
		$this->db->join('users', 'enquiries.user_id = users.id', 'left');

		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}
		if($search_text) {
			$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
		}
		if($completion_status_filter == self::FILTER_COMPLETED) {
			$this->db->where(	'is_completed', VALUE_YES);
		}
		else if($completion_status_filter == self::FILTER_NOT_COMPLETED) {
			$this->db->where(	'is_completed', VALUE_NO);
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
	function count_lapsed_records( $before_next_stage_ts = 0,  $criteria='') {
			$this->db->from($this->table_name);

			$this->db->where('enquiries.lapsed_stage_ts <=', $before_next_stage_ts);
			$this->db->where('enquiries.customer_id', 0);
			$this->db->where('enquiries.skipped_ts', 0);


			if($criteria) {
					$this->db->where($criteria);
			}


			return $this->db->count_all_results();
		}

	function list_records_lapsed($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc',   $before_next_stage_ts = 0,  $criteria='') {
		$this->db->from($this->table_name);
		$this->db->select("enquiries.*, max(campaign_messages.sent_ts) as latest_message_ts");
		$this->db->join('enquiry_messages', 'enquiries.id = enquiry_messages.enquiry_id', 'left');
		$this->db->join('campaign_messages', 'enquiry_messages.message_id = campaign_messages.id', 'left');

		$this->db->group_by('enquiries.id');

		$this->db->where('enquiries.lapsed_stage_ts <=', $before_next_stage_ts);
		$this->db->where('enquiries.customer_id', 0);
		$this->db->where('enquiries.skipped_ts', 0);



		if($criteria) {
				$this->db->where($criteria);
		}

		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by( "$sort_col $sort_order, enquiries.id desc");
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
/* End of file Enquiries.php */
/* Location: ./application/models/Enquiries.php */
