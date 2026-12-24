<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on June 17, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Live_calls extends CI_Model {



	private $table_name = 'live_calls';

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

	function get_by_phone($phone) {
		$this->db->where('phone', $phone);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_latest_started() {
		$this->db->from($this->table_name);
		$this->db->where('event', 'call started');
		$this->db->order_by('created', 'desc');
		$this->db->limit(1);
		$query = $this->db->get();

		//tocheck query = false?
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_latest_answered() {
		$this->db->from($this->table_name);
		$this->db->where('event', 'call answered');
		$this->db->order_by('created', 'desc');
		$this->db->limit(1);
		$query = $this->db->get();


		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}



	function get_by_call_uuid($call_uuid) {
		$this->db->where('call_uuid', $call_uuid);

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

function cleanup($elapsed_secs=3000) {
		$this->db->from($this->table_name);


		$this->db->where('UNIX_TIMESTAMP(modified) <', time() - $elapsed_secs);
		$this->db->or_where('event', 'call ended');

		//$this->db->where('event', 'call ended');

		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function get_is_phone_exists ($phone) {
		$this->db->from($this->table_name);
		$this->db->where('phone', $phone);

		return $this->db->count_all_results() > 0;

	}
	function get_is_call_uuid_exists ($call_uuid) {
		$this->db->from($this->table_name);
		$this->db->where('call_uuid', $call_uuid);

		return $this->db->count_all_results() > 0;

	}

	function get_id_by_call_uuid ($call_uuid) {
		$this->db->where('call_uuid', $call_uuid);
		$this->db->select('id');

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->id;
		}

		return false;

	}





}
/* End of file Live_calls.php */
/* Location: ./application/models/live_calls.php */
