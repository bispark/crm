<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Catalog_flow_templates extends CI_Model {


	private $table_name = 'catalog_flow_templates';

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

	function get_is_priority_exists($catalog_flow_id, $priority) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('catalog_flow_id', $catalog_flow_id);
		$this->db->where('priority', $priority);
		return $this->db->count_all_results() > 0;
	}




	function get_by_pk_catalog_template_joined ($id) {
		$this->db->from($this->table_name);
		$this->db->select('catalog_flow_templates.*, catalog_flows.name as catalog_flow_name, catalog_templates.name as template_name, catalog_templates.vehicle_make_id as template_vehicle_make_id');
		$this->db->join('catalog_flows', 'catalog_flow_templates.catalog_flow_id = catalog_flows.id');

		$this->db->join('catalog_templates', 'catalog_flow_templates.catalog_template_id = catalog_templates.id');


		$this->db->where('catalog_flow_templates.id', $id);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}




	function count_records($catalog_flow_id = "", $criteria="") {
		$this->db->from($this->table_name);
		if($catalog_flow_id) {
			$this->db->where('catalog_flow_id', $catalog_flow_id);
		}
		if($criteria) {
				$this->db->where($criteria);
		}

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'priority', $sort_order = 'asc', $catalog_flow_id="", $criteria="") {
		$this->db->from($this->table_name);
		$this->db->select('catalog_flow_templates.*, catalog_flows.name as catalog_flow_name, catalog_templates.name as template_name, catalog_templates.vehicle_make_id as template_vehicle_make_id');
		$this->db->join('catalog_flows', 'catalog_flow_templates.catalog_flow_id = catalog_flows.id');

		$this->db->join('catalog_templates', 'catalog_flow_templates.catalog_template_id = catalog_templates.id');


		if($catalog_flow_id) {
			$this->db->where('catalog_flow_id', $catalog_flow_id);
		}
		if($criteria) {
				$this->db->where($criteria);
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
/*
	function TMP_list_records_by_catalog_template_id($catalog_template_id) {
		$this->db->from($this->table_name);

		$this->db->where('catalog_template_id', $catalog_template_id);
		$this->db->order_by('priority', 'asc');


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
/* End of file Catalog_flow_templates.php */
/* Location: ./application/models/Catalog_flow_templates.php */
