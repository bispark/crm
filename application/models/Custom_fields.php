<?php
/*
 * Created on October 28, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

if (!defined('BASEPATH'))
	exit ('No direct script access allowed');


class Custom_fields extends CI_Model {

	const FLEET_NAME_PREFIX = 'fleet';


	const NAME_CUSTOMER_TYPE = "customer-type";
	const NAME_LEAD = "lead";
	const NAME_ACCOUNT_TYPE = "internal-a-c-type";

	const NAME_CALL_PLUS_INSTRUCTION_1 = 'call_plus_instruction_1';
	const NAME_CALL_PLUS_INSTRUCTION_2 = 'call_plus_instruction_2';
	const NAME_CALL_PLUS_INSTRUCTION_3 = 'call_plus_instruction_3';


	private $table_name = 'custom_fields';

	function __construct() {
		parent :: __construct();

		$ci = & get_instance();
		$this->table_name = $ci->config->item('db_table_prefix', 'common') . $this->table_name;
	}

	function get_value($name) {

		$record = $this->get_by_name($name);
		if(is_null($record)) {
			$this->create(array('name'=>$name, 'label'=>$name, 'value'=>''));
			return '';
		}

		return $record->value;
	}
	function set_value($name, $label, $value) {

		$record = $this->get_by_name($name);
		if(is_null($record)) {
			$this->create(array('name'=>$name, 'label'=>$label, 'value'=>$value));
		}
		else {
			$this->update($record->id, array('label'=>$label, 'value'=>$value));
		}


	}


	function create($data) {
		$data['created'] = date('Y-m-d H:i:s');

		if ($this->db->insert($this->table_name, $data)) {
			return $this->db->insert_id();
		}
		return NULL;
	}


	function update($id, $data) {
		$this->db->where('id', $id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}

	function get_by_pk($id) {
		$this->db->where('id', $id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return NULL;
	}
	function get_by_name($name) {

		$this->db->where('name', $name);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return NULL;
	}
	function get_is_name_exists($str) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('name', $str);
		return $this->db->count_all_results() > 0;
	}

	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0);
	}

	function list_names($name_pattern="", $sort_col = "id", $sort_order="asc") {
		$this->db->from($this->table_name);
		$this->db->select("name");
		if($name_pattern) {
			$this->db->like("name", "$name_pattern", 'before');
			$this->db->or_like("name", "$name_pattern", 'before');
		}



		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
		}

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->name;
		}

		$query->free_result();
		return $records;
	}

	function list_records($name_pattern, $sort_col = "id", $sort_order="asc") {
		$this->db->from($this->table_name);
		$this->db->like("name", "$name_pattern", 'before');
		$this->db->or_like("name", "$name_pattern", 'before');


		if ($sort_col != '' && $sort_order != '') {
			$this->db->order_by($sort_col, $sort_order);
		}

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

}

/* End of file custom_fields.php */
