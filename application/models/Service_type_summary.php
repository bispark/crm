<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 02, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Service_type_summary extends CI_Model {

	 private $table_name = 'service_type_summary';

	 private $ci;

	 function __construct() {
		 parent :: __construct();

		 $this->ci = & get_instance();
		 $this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	 }
	 function create($data) {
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


	 function get_by_service_type_part_group_id_year($service_type, $part_group_id, $year) {
		 $this->db->where('service_type', $service_type);
		 $this->db->where('part_group_id', $part_group_id);
		 $this->db->where('year', $year);
		 $this->db->limit(1);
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

	 function truncate () {
 		$this->db->query("DELETE  from ".$this->table_name." where 1");
 	 }

	 function count_year_records () {
		$this->db->select('distinct year');
	 	$this->db->from($this->table_name);
	 	return $this->db->count_all_results();
	 }

	 function list_records($part_group_name_sort_order,  $service_type, $year, $type_id="") {
		 $this->db->from($this->table_name);
	 	$this->db->select("service_type_summary.*, part_groups.name as part_group_name");

	 	$this->db->join('part_groups', 'service_type_summary.part_group_id = part_groups.id', 'left');
		$this->db->where("service_type_summary.service_type", $service_type);
	 	$this->db->where("service_type_summary.year", $year);
		if($type_id) {
				$this->db->where("part_groups.type_id", $type_id);
		}


		$this->db->order_by('part_groups.name', $part_group_name_sort_order);

	 	$query = $this->db->get();

	 	$records = array ();
	 	foreach ($query->result() as $row) {
	 		$records[] = $row;
	 	}

	 	$query->free_result();
	 	return $records;
	 }

 }
 /* End of file service_type_summary.php */
 /* Location: ./application/models/service_type_summary.php */
