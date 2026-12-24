<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on January 12, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Call_logs extends CI_Model {


	private $table_name = 'call_logs';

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

	function update_customer_id_by_phone_approx($phone, $customer_id) {
		//$approx_phone = substr($phone, -10);
		$approx_phone = substr(get_all_spaces_removed($phone), -10);
		$this->db->from($this->table_name);

		//$this->db->like("contact_phone", "$approx_phone", 'before');
		$this->db->like("REPLACE(contact_phone, ' ', '')", "$approx_phone", 'before');
		$this->db->update($this->table_name, array('customer_id'=>$customer_id));
		return TRUE;

	}

/*
	function get_latest_call_created ($phone) {
		$approx_phone = $phone ? substr(get_all_spaces_removed($phone), -10) : '';
		if($approx_phone) {
			$this->db->select("created");
			$this->db->like("REPLACE(contact_phone, ' ', '')", "$approx_phone", 'before');


			$this->db->from($this->table_name);
			$this->db->order_by('created', 'desc');

			$this->db->limit(1);

			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row))  {
					return $row->created;
				}
			}

		}
		return '';
	}
	*/

	function get_latest_call_created ($phone1, $phone2="", $ts_before="") {
		$approx_phone1 = $phone1 ? substr(get_all_spaces_removed($phone1), -10) : '';
		$approx_phone2 = $phone2 ? substr(get_all_spaces_removed($phone2), -10) : '';
		if($approx_phone1 || $approx_phone2) {
			$this->db->select("created");

			$this->db->group_start();
			$this->db->like("REPLACE(contact_phone, ' ', '')", "$approx_phone1", 'before');
			if($approx_phone2) {
				$this->db->or_like("REPLACE(contact_phone, ' ', '')", "$approx_phone2", 'before');
			}
			$this->db->group_end();

			if($ts_before) {
				$this->db->where("UNIX_TIMESTAMP(created) < $ts_before");
			}


			$this->db->from($this->table_name);
			$this->db->order_by('created', 'desc');

			$this->db->limit(1);

			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row))  {
					return $row->created;
				}
			}

		}
		return '';
	}

	function count_calls_since_ts($phone1, $phone2="", $ts_after="") {
		$approx_phone1 = $phone1 ? substr(get_all_spaces_removed($phone1), -10) : '';
		$approx_phone2 = $phone2 ? substr(get_all_spaces_removed($phone2), -10) : '';
		if($approx_phone1 || $approx_phone2) {
			$this->db->from($this->table_name);
			$this->db->group_start();
			$this->db->like("REPLACE(contact_phone, ' ', '')", "$approx_phone1", 'before');
			if($approx_phone2) {
				$this->db->or_like("REPLACE(contact_phone, ' ', '')", "$approx_phone2", 'before');
			}
			$this->db->group_end();

			if($ts_after) {
				$this->db->where("UNIX_TIMESTAMP(created) > $ts_after");
			}

			return $this->db->count_all_results();

		}




		return 0;
	}

	function get_by_phone_approx($phone1, $phone2="", $ts_before="") {
			$approx_phone1 = $phone1 ? substr(get_all_spaces_removed($phone1), -10) : '';
			$approx_phone2 = $phone2 ? substr(get_all_spaces_removed($phone2), -10) : '';
			if($approx_phone1 || $approx_phone2) {
				$this->db->select("summary, created");
				$this->db->group_start();
			 	$this->db->like("REPLACE(contact_phone, ' ', '')", "$approx_phone1", 'before');
				if($approx_phone2) {
					$this->db->or_like("REPLACE(contact_phone, ' ', '')", "$approx_phone2", 'before');
				}
				$this->db->group_end();
				if($ts_before) {
					$this->db->where("UNIX_TIMESTAMP(created) < $ts_before");
				}

				$this->db->from($this->table_name);
				$this->db->order_by('created', 'desc');

				$this->db->limit(1);

				$query = $this->db->get();
				if ($query->num_rows() == 1) {
					$row =  $query->row();
					if(!is_null($row))  {
						return $row;
					}
				}

			}

		return null;
	}

	function get_call_summary($id) {
		$this->db->select("summary");
		$this->db->where("id", $id);

		$this->db->from($this->table_name);
		$this->db->limit(1);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->summary;
			}
		}

		return '';
	}



	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function set_deleted($id) {

		$this->db->where('id', $id);
		$this->db->update($this->table_name,  array("is_deleted" => VALUE_YES));

		return TRUE;
	}


	function get_latest_api_ts() {
			$this->db->select("max(api_ts) as max_api_ts");
			$this->db->from($this->table_name);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row->max_api_ts))  {
					return $row->max_api_ts;
				}
			}
		return 0;
	}

	function get_call_id_by_note_id($note_id) {
			$this->db->select("id");
			$this->db->from($this->table_name);
			$this->db->where('note_id', $note_id);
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

	function get_note_id($id) {
			$this->db->select("note_id");
			$this->db->from($this->table_name);
			$this->db->where('id', $id);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row =  $query->row();
				if(!is_null($row->note_id))  {
					return $row->note_id;
				}
			}
		return NULL;
	}
	function get_is_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $id);
		return $this->db->count_all_results() > 0;
	}

	function get_phone_call_stats($ts_from = "", $ts_to = "") {
		//users.first_name as agent_first_name, users.last_name as agent_last_name,
			$this->db->select('call_logs.user_id,  call_logs.type as direction,  count(call_logs.id) as n_calls, sum(call_logs.talking_time) as total_duration');
			$this->db->from($this->table_name);
			//$this->db->join('users', 'call_logs.user_id = users.id');

			if($ts_from) {
				$this->db->where('call_logs.api_ts >=', $ts_from);
			}
			if($ts_to) {
				$this->db->where('call_logs.api_ts <=', $ts_to);
			}

			$this->db->where_in('call_logs.type', array('incoming', 'outgoing'));




			$this->db->group_by("call_logs.user_id, call_logs.type");
			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row;
			}

			$query->free_result();
			return $records;
	}


	function _get_search_criteria ($search_text_arg) {
		$search_text = $this->db->escape_like_str($search_text_arg);
		return " ((users.first_name like '%$search_text%') or " .
				"(users.last_name like '%$search_text%') or " .
				"(contact_phone like '%$search_text%') or " .
				"(summary like '%$search_text%') or " .
				"(contact_name like '%$search_text%'))";
	}

	function count_records($search_text="",  $user_id = "", $call_id="", $from_ts="", $to_ts="", $exclude_deleted= false) {
			$this->db->from($this->table_name);
			$this->db->join('users', 'call_logs.user_id = users.id');
			$this->db->join('customers', 'call_logs.customer_id = customers.id', 'left');


			if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
			}

			if($from_ts) {
				$this->db->where('call_logs.api_ts >=', $from_ts);
			}
			if($to_ts) {
				$this->db->where('call_logs.api_ts <', $to_ts);
			}
			if($user_id) {
				$this->db->where('call_logs.user_id', $user_id);
			}

			if($call_id) {
				$this->db->where('call_logs.id', $call_id);
			}

			if($exclude_deleted) {
				$this->db->where('call_logs.is_deleted', VALUE_NO);
			}

			return $this->db->count_all_results();
		}


		function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $search_text="", $user_id = "", $call_id="", $from_ts="", $to_ts="", $exclude_deleted= false) {
			$this->db->from($this->table_name);
			$this->db->select('call_logs.*,  users.first_name as agent_first_name, users.last_name as agent_last_name, customers.company as customer_company');
 		 	$this->db->join('users', 'call_logs.user_id = users.id');
			$this->db->join('customers', 'call_logs.customer_id = customers.id', 'left');


			if($search_text) {
				$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
			}

			if($from_ts) {
				$this->db->where('call_logs.api_ts >=', $from_ts);
			}
			if($to_ts) {
				$this->db->where('call_logs.api_ts <', $to_ts);
			}
			if($user_id) {
				$this->db->where('call_logs.user_id', $user_id);
			}
			if($call_id) {
				$this->db->where('call_logs.id', $call_id);
			}

			if($exclude_deleted) {
				$this->db->where('call_logs.is_deleted', VALUE_NO);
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

		//for t.php

		function list_ids () {
			$this->db->from($this->table_name);
			$this->db->select('id');

			$this->db->where('talking_time', 0);
	    $this->db->order_by('id', 'desc');

			//$this->db->limit(2);

			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row;
			}

			$query->free_result();
			return $records;

		}




}
/* End of file call_logs.php */
/* Location: ./application/models/call_logs.php */
