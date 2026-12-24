<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on April 10, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Worksheet_cells extends CI_Model {


	private $table_name = 'worksheet_cells';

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


	function get_by_row_index_column_id($row_index, $worksheet_column_id) {
		$this->db->where('worksheet_column_id', $worksheet_column_id);
		$this->db->where('row_index', $row_index);



		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}

	function get_value($row_index, $worksheet_column_id) {
		$this->db->select('value');

		$this->db->where('row_index', $row_index);
		$this->db->where('worksheet_column_id', $worksheet_column_id);



		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->value;
		}

		return '';
	}


	function get_maximum_row_index($worksheet_id) {
		$this->db->select('max(worksheet_cells.row_index) as max_row_index');
		$this->db->join('worksheet_columns', 'worksheet_cells.worksheet_column_id = worksheet_columns.id');
		$this->db->join('worksheets', 'worksheet_columns.worksheet_id = worksheets.id');

		$this->db->where('worksheets.id', $worksheet_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->max_row_index;
		}

		return 0;
	}

/*
	function _set_list_cells_criteria($sheet_id) {
		$this->db->join('sheet_columns', 'sheet_cells.sheet_column_id = sheet_columns.id');
		$this->db->join('sheets', 'sheet_columns.sheet_id = sheets.id');

		$this->db->where('sheets.id', $sheet_id);

	}

	function count_records($sheet_id) {
		$this->db->from($this->table_name);

		$this->_set_list_cells_criteria($sheet_id);
		return $this->db->count_all_results();
	}



	function list_records($sheet_id, $offset = 0, $per_page = '', $sort_col = 'row_index', $sort_order = 'asc') {
		$this->db->from($this->table_name);
		$this->db->select('sheet_cells.row_index, sheet_cells.value');

		$this->_set_list_cells_criteria($sheet_id);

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


*/


}
/* End of file Worksheet_cells.php */
/* Location: ./application/models/Worksheet_cells.php */
