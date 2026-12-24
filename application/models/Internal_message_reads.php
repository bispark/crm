<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 04, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Internal_message_reads extends CI_Model {

	private $table_name = 'internal_message_reads';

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


	function get_is_read($internal_message_id, $user_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("internal_message_id", $internal_message_id);
		$this->db->where("user_id", $user_id);
		return $this->db->count_all_results() > 0;
	}

	function list_read_user_ids ($internal_message_id) {
			$this->db->select('user_id');
			$this->db->from($this->table_name);
			$this->db->where("internal_message_id", $internal_message_id);


			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row->user_id;
			}

			$query->free_result();
			return $records;

	}
	function list_read_user_message_ids($for_user_id, $ts_after, $to_user_id) {
		$this->db->select('internal_message_reads.internal_message_id');
		$this->db->from($this->table_name);
		$this->db->distinct();

		$this->db->join('internal_messages', "internal_message_reads.internal_message_id =  internal_messages.id");
		$this->db->where('internal_messages.user_id', $for_user_id);
		$this->db->where('internal_messages.to_user_id', $to_user_id);
		$this->db->where('internal_message_reads.read_ts >=',$ts_after);


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->internal_message_id;
		}

		$query->free_result();
		return $records;
	}
	function list_read_group_message_ids($for_user_id, $ts_after, $to_group_id) {
		$this->db->select('internal_message_reads.internal_message_id');
		$this->db->from($this->table_name);
		$this->db->distinct();

		$this->db->join('internal_messages', "internal_message_reads.internal_message_id =  internal_messages.id");
		$this->db->where('internal_messages.user_id', $for_user_id);
		$this->db->where('internal_messages.to_group_id', $to_group_id);
		$this->db->where('internal_message_reads.read_ts >=',$ts_after);


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->internal_message_id;
		}

		$query->free_result();
		return $records;
	}



}
/* End of file internal_message_reads.php */
/* Location: ./application/models/internal_message_reads.php */
