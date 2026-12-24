<?php
/*
* Created on February 15, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');


class Inprogress_time_slots extends CI_Model {




	private $table_name = 'inprogress_time_slots';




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

	function delete_by_order_id($order_id) {

		$this->db->where('order_id', $order_id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0);
	}

	function get_inprogress_record($order_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('end_ts', 0);

		$this->db->limit(1);

		$query = $this->db->get();

		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

/*
	function get_records_by_order_id_engineer_id($order_id, $engineer_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('engineer_id', $engineer_id);

		$query = $this->db->get();
		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}
		$query->free_result();
		return $records;
	}
	function get_records_by_order_id_engineer2_id($order_id, $engineer2_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('engineer2_id', $engineer2_id);

		$query = $this->db->get();
		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}
		$query->free_result();
		return $records;
	}
*/

	function list_durations_by_order_ids_as_assoc($order_ids) {
		$this->db->select("order_id, sum(end_ts - start_ts) as duration");
		$this->db->from($this->table_name);
		if(!empty($order_ids)) {
			$this->db->where_in('order_id', $order_ids);
		}

		$this->db->where('end_ts >', 0);
		$this->db->where('end_ts > start_ts');

		$this->db->group_by('order_id');

		$query = $this->db->get();


		$records = array ();
		foreach ($query->result() as $row) {
			$records[$row->order_id] = $row->duration;
		}

		$query->free_result();
		return $records;
	}


}

/* End of file inprogress_time_slots.php */
