<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 30, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Call_plus_forms extends CI_Model {

	const CALL_TYPE_COLLECTION_REPAIR = 1;
	const CALL_TYPE_COLLECTION_WARRANTY = 2;
	const CALL_TYPE_ENQUIRY_12V = 3;
	const CALL_TYPE_ENQUIRY_24V = 4;
	const CALL_TYPE_CURRENT_JOB = 5;
	const CALL_TYPE_OTHER = 6;
	const CALL_TYPE_MISSED_OPPORTUNITY = 7;
	const CALL_TYPE_CUSTOMER_DROP_OFF = 8;
	const CALL_TYPE_CHASING_CREDIT = 9;
	const CALL_TYPE_PREVIOUS_JOB = 10;
	const CALL_TYPE_TRANSFER = 11;



	private $table_name = 'call_plus_forms';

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
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return NULL;
	}
	function get_by_call_id($call_id) {
		$this->db->where('call_id', $call_id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
	function get_call_id_by_uuid($call_uuid) {
		$this->db->select("call_id");

		$this->db->where('call_uuid', $call_uuid);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->call_id;
		}

		return 0;
	}

	function get_by_call_uuid($call_uuid) {
		$this->db->where('call_uuid', $call_uuid);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
	function get_closed_form_call_uuid_by_call_id($call_id) {
		$this->db->from($this->table_name);
		$this->db->select("call_uuid");

		$this->db->where("call_id", $call_id);
		$this->db->where("is_pending", VALUE_NO);
		$this->db->limit(1);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->call_uuid;
			}
		}
	return NULL;
	}


	function get_is_my_call_plus_form($call_uuid, $user_id) {
		$this->db->from($this->table_name);

		$this->db->where("call_uuid", $call_uuid);
		$this->db->where("user_id", $user_id);
		return $this->db->count_all_results() > 1;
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

	function get_camapign_reach_ymdhis_utc_by_customer_id($customer_id) {
		$this->db->from($this->table_name);
		$this->db->select("created");

		$this->db->where("customer_id", $customer_id);
		$this->db->where("is_pending", VALUE_NO);
		$this->db->where("campaigns_reached <>", '');

		$this->db->order_by('created', 'desc');
		$this->db->limit(1);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->created;
			}
		}
	return NULL;
	}

	function get_is_second_or_subsequent_call($customer_id) {
		$this->db->from($this->table_name);

		$this->db->where("customer_id", $customer_id);
		return $this->db->count_all_results() > 1;
	}

	function get_agent_action_item_stats($fields_modified,  $date_ymd="") {
			$this->db->select('call_plus_forms.user_id, count(fields_modified) as action_item_count');
			$this->db->from($this->table_name);
		//	$this->db->join('users', 'call_plus_forms.user_id = users.id');
			if($date_ymd) {
				$this->db->where(	'date(call_plus_forms.created)', $date_ymd);
			}
			if(!empty($fields_modified)) {
				$this->db->group_start();
				foreach($fields_modified as $field_modified) {
					$this->db->or_like("call_plus_forms.fields_modified", $field_modified);
				}
				$this->db->group_end();
			}

			$this->db->group_by("call_plus_forms.user_id");
			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row;
			}

			$query->free_result();
			return $records;
	}

	function get_agent_campaign_confirm_stats($date_ymd="") {
			$this->db->select('call_plus_forms.user_id,  count(fields_modified) as action_item_count');
			$this->db->from($this->table_name);
			//$this->db->join('users', 'call_plus_forms.user_id = users.id');
			if($date_ymd) {
				$this->db->where(	'date(call_plus_forms.created)', $date_ymd);
			}
			$this->db->group_start();
			$arr = array('email_confirmed', 'catalog_confirmed','short_message_confirmed','review_confirmed','call_confirmed',
			'email_not_confirmed', 'catalog_not_confirmed', 'short_message_not_confirmed', 'review_not_confirmed','call_not_confirmed');
			foreach($arr as $val) {
				$this->db->or_like("call_plus_forms.campaigns_reached", $val);
			}
			$this->db->group_end();

			$this->db->group_by("call_plus_forms.user_id");
			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row;
			}

			$query->free_result();
			return $records;
	}

	function get_agent_call_type_stats( $date_ymd="") {
			$this->db->select('call_plus_forms.user_id, call_plus_forms.call_type_id, count(call_plus_forms.call_type_id) as call_type_count');
			$this->db->from($this->table_name);

			if($date_ymd) {
				$this->db->where(	'date(call_plus_forms.created)', $date_ymd);
			}


			$this->db->group_by("call_plus_forms.user_id, call_plus_forms.call_type_id");
			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row;
			}

			$query->free_result();
			return $records;
	}

	function count_call_types($date_ymd="") {
		$this->db->select('call_type_id, count(call_type_id) as call_type_count');
		$this->db->from($this->table_name);
		if($date_ymd) {
			$this->db->where(	'date(created)', $date_ymd);
		}

		$this->db->group_by("call_type_id");
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}




	function list_agents() {
		$this->db->select('call_plus_forms.user_id as agent_id, users.first_name as agent_first_name, users.last_name as agent_last_name');

		$this->db->join('users', 'call_plus_forms.user_id = users.id');

		$this->db->from($this->table_name);
		$this->db->group_by('call_plus_forms.user_id');
		$this->db->order_by('users.first_name', 'asc');



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;

	}

	function _get_search_criteria ($search_text_arg) {
		$search_text = strtolower($this->db->escape_like_str($search_text_arg));
		return  " (( LOWER(call_plus_forms.first_name) like '%$search_text%') or " .
		"( LOWER(call_plus_forms.last_name) like '%$search_text%') or " .
		"( LOWER(call_plus_forms.email) like '%$search_text%') or " .
		"(call_plus_forms.phone like '%$search_text%') or " .
		"(call_plus_forms.phone2 like '%$search_text%') or " .
		"( LOWER(call_plus_forms.company) like '%$search_text%') or " .
		"(CAST(call_plus_forms.customer_id as CHAR) ='$search_text'))";
	}




	function count_records($user_id="", $filter_date_ymd="", $pending_status_yes_no="", $search_text="") {
		$this->db->from($this->table_name);
		if($user_id) {
			$this->db->where('user_id', $user_id);
		}
		if($filter_date_ymd) {
			$this->db->where('date(created)', $filter_date_ymd);
		}
		if($pending_status_yes_no) {
			$this->db->where('call_plus_forms.is_pending', $pending_status_yes_no);
		}

		if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
		}

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $user_id="", $filter_date_ymd="", $pending_status_yes_no ="", $call_type_id="", $search_text="") {
		$this->db->select('call_plus_forms.id, call_plus_forms.user_id,
		call_plus_forms.fields_modified,
		call_plus_forms.campaigns_reached,
		call_plus_forms.reg_followup_action_id,
		call_plus_forms.call_type_id, call_plus_forms.call_id, call_plus_forms.call_uuid, call_plus_forms.email, call_plus_forms.phone, call_plus_forms.first_name, call_plus_forms.last_name, call_plus_forms.job_title, call_plus_forms.company,call_plus_forms.is_new_customer, call_plus_forms.is_pending, call_plus_forms.created, users.first_name as agent_first_name, users.last_name as agent_last_name');

		$this->db->join('users', 'call_plus_forms.user_id = users.id');

		$this->db->from($this->table_name);
		if($user_id) {
			$this->db->where('call_plus_forms.user_id', $user_id);
		}
		if($filter_date_ymd) {
			$this->db->where('date(call_plus_forms.created)', $filter_date_ymd);
		}
		if($pending_status_yes_no) {
			$this->db->where('call_plus_forms.is_pending', $pending_status_yes_no);
		}

		if($call_type_id) {
			$this->db->where('call_plus_forms.call_type_id', $call_type_id);
		}

		if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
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

	function list_tmp() {
		$this->db->from($this->table_name);

		$this->db->order_by('id', 'asc');



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}
}
/* End of file call_plus_forms.php */
/* Location: ./application/models/call_plus_forms.php */
