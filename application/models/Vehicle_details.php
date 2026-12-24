<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on April 11, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Vehicle_details extends CI_Model {

	const REG_FOLLOWUP_BY_CUSTOMER_ID = 1;

	const REG_FOLLOWUP_BY_LEAD_INFO = 2;

	const REG_FOLLOWUP_SEND_EMAIL = 10;
	const REG_FOLLOWUP_COMPLETE = 11;
	const REG_FOLLOWUP_NA = 12;
	const REG_FOLLOWUP_SEND_MMS = 13;
	const REG_FOLLOWUP_SEND_WHATSAPP = 14;

	private $table_name = 'vehicle_details';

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


	function get_by_vin($vin) {
		$this->db->where('vin', $vin);
		$this->db->limit(1);


		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
			return $query->row();
		return NULL;
	}
	function get_by_vrm($vrm) {
		$this->db->where('vrm', $vrm);
		$this->db->limit(1);


		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
			return $query->row();
		return NULL;
	}
	/*
	function get_is_vin_exists($str) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(vin)=', strtolower($str));
		return $this->db->count_all_results() > 0;
	}
	*/
	function get_is_vrm_exists($str) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(vrm)=', strtolower($str));
		return $this->db->count_all_results() > 0;
	}

	function get_vin_vrm_records($makes=array(), $model="", $year="") {
		$this->db->from($this->table_name);

		$this->db->select("vin, vrm");
		if(!empty($makes)) {
			$this->db->where_in('make', $makes);
		}


		if($model) {
			$this->db->where('model', $model);
		}
		if($year) {
			$this->db->where('year', $year);
		}


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;

	}

	function get_distinct_cols ($col_name, $sort_order="asc") {
		$this->db->from($this->table_name);
		$this->db->distinct();
		$this->db->select("$col_name");
		if ($sort_order != '') {
			$this->db->order_by($col_name, $sort_order);
		}
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->{$col_name};
		}

		$query->free_result();
		return $records;

	}


	function list_recent_modified_records_pending_update( $hrs=24, $cols=array()) {
		$this->db->from($this->table_name);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}
		$this->db->where('UNIX_TIMESTAMP(modified) >=', time() - $hrs*24*60*60);
		$this->db->where('make', '');
		$this->db->where('model', '');
		$this->db->where('year', '');
		$this->db->where('attempts', 0);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}


}
/* End of file vehicle_details.php */
/* Location: ./application/models/vehicle_details.php */
