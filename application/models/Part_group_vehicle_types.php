<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on April 22, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Part_group_vehicle_types extends CI_Model {

	private $table_name = 'part_group_vehicle_types';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($part_group_id, $vehicle_type)
	{
		$o = $this->get_by_part_group_id_vehicle_type($part_group_id, $vehicle_type);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array('part_group_id' => $part_group_id, 'vehicle_type' => $vehicle_type))) {
				return $this->db->insert_id();
			}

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
	function get_by_part_group_id_vehicle_type($part_group_id, $vehicle_type) {
		$this->db->where('part_group_id', $part_group_id);
		$this->db->where('vehicle_type', $vehicle_type);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->part_group_id;
		}

		return NULL;

	}
	function get_vehicle_types_by_part_group_id($part_group_id) {
		$this->db->from($this->table_name);
		$this->db->where('part_group_id', $part_group_id);
		$this->db->order_by('vehicle_type', 'asc');

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->vehicle_type;
		}

		$query->free_result();
		return $records;

	}



	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function delete_by_part_group_id($part_group_id) {

		$this->db->where('part_group_id', $part_group_id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}






}
/* End of file Part_group_vehicle_types.php */
/* Location: ./application/models/Part_group_vehicle_types.php */
