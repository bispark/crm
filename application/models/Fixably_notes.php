<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on June 18, 2023
*
* Bispark Software Services
* www.bispark.com
*/

class Fixably_notes extends CI_Model {

	private $table_name = 'fixably_notes';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create($data)
	{
		//no such field $data['created'] = date('Y-m-d H:i:s');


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




	function get_latest_api_ts() {
		$this->db->select("api_ts");
		$this->db->from($this->table_name);
		$this->db->order_by("api_ts", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->api_ts;
		}
		return 0;
	}

	function get_latest_order_note_by_team_id($order_id, $team_id) {
		$this->db->from($this->table_name);
		$this->db->select("fixably_notes.*");
		$this->db->join('users', 'fixably_notes.created_by_user_id = users.id', 'left');
		$this->db->where('fixably_notes.order_id', $order_id);
		$this->db->where('users.team_id', $team_id);

		$this->db->order_by("fixably_notes.api_ts", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return  $query->row();
		}
		return NULL;
	}

	function get_latest_order_note_by_customer($order_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('created_by_user_id', 0);

		$this->db->order_by("fixably_notes.api_ts", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return  $query->row();
		}
		return NULL;
	}

	function get_first_issue($order_id) {
		$this->db->select("text");
		$this->db->from($this->table_name);
		$this->db->where('type', 'ISSUE');
		$this->db->where('order_id', $order_id);
		$this->db->order_by("api_ts", "asc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->text;
		}
		return 0;
	}

	function count_order_notes_by_type($order_id, $note_type) {
		$this->db->from($this->table_name);
		$this->db->where('lower(type)', strtolower($note_type));
		$this->db->where('order_id', $order_id);

		return $this->db->count_all_results();

	}

	function get_agent_note_stats($note_type, $ts_from = "", $ts_to = "") {
			$this->db->select('created_by_user_id as user_id,   count(id) as note_count');
			$this->db->from($this->table_name);
			$this->db->where('lower(type)', strtolower($note_type));
			if($ts_from) {
				$this->db->where('api_ts >=', $ts_from);
			}
			if($ts_to) {
				$this->db->where('api_ts <=', $ts_to);
			}
			$this->db->where("created_by_user_id <>", 0);

			$this->db->group_by("created_by_user_id");
			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row;
			}

			$query->free_result();
			return $records;
	}

	function list_notes_for_order($order_id, $types=array(), $limit='') {
		$this->db->from($this->table_name);
		$this->db->select("fixably_notes.*, users.team_id");
		$this->db->join('users', 'fixably_notes.created_by_user_id = users.id', 'left');

		if(!empty($types)) {
				$this->db->where_in('fixably_notes.type', $types);
		}

		$this->db->where('fixably_notes.order_id', $order_id);
		$this->db->order_by("fixably_notes.api_ts", "desc");
		if($limit) {
			$this->db->limit($limit);
		}

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function tmp_list_created_user_ids( ) {
		$this->db->select('id, created_by_user_id');
		$this->db->from($this->table_name);




		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}



}
/* End of file Fixably_notes.php */
/* Location: ./application/models/Fixably_notes.php */
