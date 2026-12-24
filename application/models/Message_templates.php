<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 20, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Message_templates extends CI_Model {


	const CONTEXT_TYPE_ANY = 1;
	const CONTEXT_VEHICLE_SPECIFIC = 2;
	const CONTEXT_ECU = 3;
	const CONTEXT_TRANSMISSION = 4;
	const CONTEXT_ICL_MULTIMEDIA = 5;
	const CONTEXT_ADBLUE = 6;



  const CALL_PLUS_TYPE_NONE = 1;
	const CALL_PLUS_TYPE_REVIEW = 2;
	const CALL_PLUS_TYPE_EMAIL = 3;
	const CALL_PLUS_TYPE_REPAIR = 4;
	const CALL_PLUS_TYPE_WARRANTY = 5;


	private $table_name = 'message_templates';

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



	function get_by_name($name) {
		$this->db->where('name', $name);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_is_name_exists($name) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(name)=', strtolower($name));
		return $this->db->count_all_results() > 0;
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

	function get_excluded_id() {
		$this->db->select("id");
		$this->db->from($this->table_name);
		$this->db->where("exclude", VALUE_YES);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->id;
		}
		return NULL;

	}

	function list_categories() {
			$this->db->select("distinct(category)");
			$this->db->from($this->table_name);
			$this->db->order_by('category', 'asc');
			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row->category;
			}
		return $records;
	}

	function count_records($category = "",  $type_id='' , $call_plus_type_id='') {
		$this->db->from($this->table_name);

		$this->db->where("exclude", VALUE_NO);

		if($category) {
			$this->db->where("category", $category);
		}
		if($type_id) {
			$this->db->where("type_id", $type_id);
		}
		if($call_plus_type_id) {
			$this->db->where("call_plus_type_id", $call_plus_type_id);
		}
		return $this->db->count_all_results();
	}


	function list_records( $sort_col = 'name', $sort_order = 'asc', $category = "", $cols = array(), $type_id='', $call_plus_type_id='') {
		$this->db->from($this->table_name);
		$this->db->where("exclude", VALUE_NO);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

		if($category) {
			$this->db->where("category", $category);
		}
		if($type_id) {
			$this->db->where("type_id", $type_id);
		}

		if($call_plus_type_id) {
			$this->db->where("call_plus_type_id", $call_plus_type_id);
		}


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
/* End of file Message_templates.php */
/* Location: ./application/models/Message_templates.php */
