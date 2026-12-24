<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Service_type_ai_analysis extends CI_Model {



	private $table_name = 'service_type_ai_analysis';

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
	function get_by_pk($id, $cols = array()) {
		$this->db->where('id', $id);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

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



	function count_records($part_group_type_id = "") {
		$this->db->from($this->table_name);
		if($part_group_type_id) {
			$this->db->where('part_group_type_id', $part_group_type_id);
		}

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $part_group_type_id = "") {
		$max_text_length = 300;
		$this->db->from($this->table_name);
		$this->db->select("id, created, service_type, part_group_type_id, year, LEFT(query, $max_text_length) as query_short, LEFT(response, $max_text_length) as response_short");

		if($part_group_type_id) {
			$this->db->where('part_group_type_id', $part_group_type_id);
		}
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


}
/* End of file Service_type_ai_analysis.php */
/* Location: ./application/models/Service_type_ai_analysis.php */
