<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on July 02, 2025
*
* Bispark Software Services
* www.bispark.com
*/

class Internal_messages extends CI_Model {

	private $table_name = 'internal_messages';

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
	function get_by_pk($id, $cols=array()) {
		$this->db->where('id', $id);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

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

	function get_original_file_names ($id) {
		$this->db->select('original_file_names');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->original_file_names;
		}

		return '';
	}


	function count_unread_user_messages($for_user_id, $from_user_id="") {


		$this->db->from($this->table_name);
		$this->db->join('internal_message_reads', "internal_messages.to_user_id = internal_message_reads.user_id AND internal_messages.id =  internal_message_reads.internal_message_id", 'left');

		$this->db->where('internal_messages.to_user_id', $for_user_id);
		if($from_user_id) {
			$this->db->where('internal_messages.user_id', $from_user_id);
		}
		$this->db->where( "internal_message_reads.id is NULL", null, false);
		return $this->db->count_all_results();

	}
	function count_user_group_messages($for_user_id, $group_ids) {
		$this->db->from($this->table_name);
		$this->db->where_in('to_group_id', $group_ids);
		$this->db->where('user_id <>', $for_user_id);
		return $this->db->count_all_results();
	}
	function count_read_group_messages($for_user_id, $group_ids) {
		$this->db->from($this->table_name);
		$this->db->join('internal_message_reads', "internal_messages.id =  internal_message_reads.internal_message_id", 'left');

		$this->db->where_in('internal_messages.to_group_id', $group_ids);
		$this->db->where('internal_message_reads.user_id', $for_user_id);
		return $this->db->count_all_results();
	}
	/*
	function count_unread_group_messages($for_user_id, $group_id) {
		$this->db->from($this->table_name);
		$this->db->join('internal_message_reads', "internal_messages.id =  internal_message_reads.internal_message_id", 'left');

		$this->db->where('internal_messages.to_group_id', $group_id);
		//$this->db->where('internal_message_reads.user_id', $for_user_id);
		$this->db->where( "internal_message_reads.id is NULL", null, false);
		return $this->db->count_all_results();

	}*/
	function get_latest_any_message ($for_user_id, $for_group_ids, $since_ts) {
		$this->db->from($this->table_name);
		//not my message
		$this->db->where('user_id <>', $for_user_id);
		$cond_1 = "to_user_id = '$for_user_id'";
		$cond_2 ="";
		if(!empty($for_group_ids)) {
			$for_group_ids_str = "'".@implode("','", $for_group_ids)."'";
			$cond_2 = "to_group_id in ($for_group_ids_str) ";
		}
		$criteria = $cond_2 ? "($cond_1 OR  $cond_2)" : $cond_1;
		$this->db->where($criteria);
		$this->db->where('sent_ts >', $since_ts);
		$this->db->order_by('internal_messages.sent_ts', 'desc');
		$this->db->limit(1);

		$query = $this->db->get();

		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;

	}

	function get_latest_user_message_unread($for_user_id, $ts_after, $from_user_id="") {
		$this->db->from($this->table_name);
		$this->db->select('internal_messages.*');
		$this->db->join('internal_message_reads', "internal_messages.to_user_id = internal_message_reads.user_id AND internal_messages.id =  internal_message_reads.internal_message_id", 'left');

		$this->db->where('internal_messages.to_user_id', $for_user_id);
		if($from_user_id) {
			$this->db->where('internal_messages.user_id', $from_user_id);
		}

		if($ts_after) {
			$this->db->where('internal_messages.sent_ts >=', $ts_after);
		}
		$this->db->where( "internal_message_reads.id is NULL", null, false);
		$this->db->order_by('internal_messages.sent_ts', 'desc');
		$this->db->limit(1);

		$query = $this->db->get();


		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_latest_group_message_for_user($for_user_id, $ts_after, $group_id) {
		$this->db->from($this->table_name);
		$this->db->where('to_group_id', $group_id);
		//not fromself
		$this->db->where('user_id <>', $for_user_id);


		if($ts_after) {
			$this->db->where('sent_ts >=', $ts_after);
		}
		$this->db->order_by('internal_messages.sent_ts', 'desc');
		$this->db->limit(1);

		$query = $this->db->get();


		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function list_unread_user_message_ids($for_user_id, $from_user_id="") {
		$this->db->select('internal_messages.id');
		$this->db->from($this->table_name);
		$this->db->join('internal_message_reads', "internal_messages.to_user_id = internal_message_reads.user_id AND internal_messages.id =  internal_message_reads.internal_message_id", 'left');

		$this->db->where('internal_messages.to_user_id', $for_user_id);
		if($from_user_id) {
			$this->db->where('internal_messages.user_id', $from_user_id);
		}

		$this->db->where( "internal_message_reads.id is NULL", null, false);
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;
	}

	function list_group_message_ids($for_group_id, $for_group_user_id) {
		$this->db->select('internal_messages.id');
		$this->db->from($this->table_name);
		$this->db->where('internal_messages.to_group_id', $for_group_id);
		//not self created messages
		$this->db->where('internal_messages.user_id <>', $for_group_user_id);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;
	}


/*
	function list_unread_group_message_ids($for_group_id, $for_group_user_id) {
		$this->db->select('internal_messages.id');
		$this->db->from($this->table_name);

		$this->db->join('internal_message_reads', "internal_messages.id =  internal_message_reads.internal_message_id", 'left');

		$this->db->where('internal_messages.to_group_id', $for_group_id);
		//not self created messages
		$this->db->where('internal_messages.user_id <>', $for_group_user_id);

		//$this->db->where( "internal_message_reads.user_id <>", $for_group_user_id);

		$this->db->where( "internal_message_reads.id is NULL", null, false);
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;
	}*/


	function get_latest_message_between_users($user_id1, $user_id2) {
		$this->db->select('content, original_file_names, sent_ts');
		//content <> '' AND
		$this->db->where(" (user_id = $user_id1 AND to_user_id = $user_id2) OR (user_id = $user_id2 AND to_user_id = $user_id1)");

		$this->db->order_by("sent_ts", "desc");
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
	function get_latest_message_from_group($group_id) {
		$this->db->select('content, original_file_names, sent_ts');
		//content <> '' AND
		$this->db->where("to_group_id = $group_id");

		$this->db->order_by("sent_ts", "desc");
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;

	}

	function count_user_messages($user_id1, $user_id2) {
		$this->db->from($this->table_name);
		$this->db->where("(internal_messages.user_id = $user_id1 AND internal_messages.to_user_id = $user_id2) OR (internal_messages.user_id = $user_id2 AND internal_messages.to_user_id = $user_id1)");


		return $this->db->count_all_results();
	}

	function count_group_messages($to_group_id) {
		$this->db->from($this->table_name);
		$this->db->where("internal_messages.to_group_id", $to_group_id);
		return $this->db->count_all_results();
	}

	function list_user_messages($user_id1, $user_id2, $offset = 0, $per_page = '', $sort_col = 'sent_ts', $sort_order = 'asc' ) {
		$this->db->from($this->table_name);
		//$this->db->select('internal_messages.*, internal_message_reads.read_ts');
		//$this->db->join('internal_message_reads', "internal_messages.to_user_id = internal_message_reads.user_id AND internal_messages.id =  internal_message_reads.internal_message_id", 'left');


		$this->db->where("(user_id = $user_id1 AND to_user_id = $user_id2) OR (user_id = $user_id2 AND to_user_id = $user_id1)");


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


	function list_group_messages($to_group_id, $offset = 0, $per_page = '', $sort_col = 'sent_ts', $sort_order = 'asc' ) {
		$this->db->from($this->table_name);
	//	$this->db->select('internal_messages.*, internal_message_reads.read_ts');
		//$this->db->join('internal_message_reads', "internal_messages.id =  internal_message_reads.internal_message_id", 'left');

		$this->db->where("to_group_id", $to_group_id);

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

  //for timestamp update
	function list_zero_sent_ts_records() {
			$this->db->from($this->table_name);
			$this->db->where("internal_messages.sent_ts", 0);



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}


}
/* End of file internal_messages.php */
/* Location: ./application/models/internal_messages.php */
