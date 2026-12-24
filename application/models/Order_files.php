<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on July 09, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Order_files extends CI_Model {


	const UPLOAD_BY_WEB = 1;
	const UPLOAD_BY_EMAIL = 2;

	private $table_name = 'order_files';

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
	function count_by_order_id_file_name($order_id, $file_name) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->where('file_name', $file_name);

		return $this->db->count_all_results();
	}

	function count_by_order_id_file_name_match_without_extension($order_id, $file_name_without_extension) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->like('file_name', $file_name_without_extension, 'after');

		return $this->db->count_all_results();
	}

	function get_latest_api_ts($upload_method = self::UPLOAD_BY_EMAIL) {
		$this->db->select("max(api_ts) as max_api_ts");
		$this->db->from($this->table_name);
		$this->db->where('upload_method', $upload_method);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row->max_api_ts))  {
				return $row->max_api_ts;
			}
		}
		return 0;
	}


	function count_records() {
		$this->db->from($this->table_name);

		return $this->db->count_all_results();
	}

	function list_records($offset = 0, $per_page = '', $sort_col = 'api_ts', $sort_order = 'desc') {

		$this->db->from($this->table_name);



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
/* End of file Order_files.php */
/* Location: ./application/models/Order_files.php */
