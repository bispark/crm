<?php
/*
* Created on August 27, 2026
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');


class Inprogress_engineer12_time_slots extends CI_Model {




	private $table_name = 'inprogress_engineer12_time_slots';




	function __construct() {
		parent :: __construct();

		$ci = & get_instance();
		$this->table_name = $ci->config->item('db_table_prefix', 'common') . $this->table_name;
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

		return ($this->db->affected_rows() > 0);
	}



	function get_inprogress_record($order_id, $engineer12_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('end_ts', 0);

		$this->db->where('engineer12_id', $engineer12_id);

		$this->db->limit(1);

		$query = $this->db->get();

		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_latest_record($order_id, $engineer12_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('engineer12_id', $engineer12_id);
		$this->db->order_by('start_ts', 'desc');

		$this->db->limit(1);

		$query = $this->db->get();

		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_latest_paused_record( $engineer12_id) {
		$this->db->from($this->table_name);
		$this->db->where('engineer12_id', $engineer12_id);
		$this->db->where('end_ts >', 0);
		$this->db->order_by('end_ts', 'desc');

		$this->db->limit(1);

		$query = $this->db->get();

		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	//engineer12_id can be blank
	function update_inprogress_records($order_id, $engineer12_id, $data) {
		$this->db->where('order_id', $order_id);
		if($engineer12_id) {
			$this->db->where('engineer12_id', $engineer12_id);
		}
		$this->db->where('end_ts', 0);

	 $this->db->update($this->table_name, $data);

	 return TRUE;
	}

	function get_records_by_order_id_engineer12_id($order_id, $engineer12_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('engineer12_id', $engineer12_id);

		$query = $this->db->get();
		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}
		$query->free_result();
		return $records;
	}

}

/* End of file inprogress_engineer12_time_slots.php */
