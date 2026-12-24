<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 22, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Core_products extends CI_Model {

	const PURCHASE_CONDITION_NA = 1;

	const PURCHASE_CONDITION_NEW = 2;

	const PURCHASE_CONDITION_USED_WORKING = 3;

	const PURCHASE_CONDITION_USED_NON_WORKING = 4;


	private $table_name = 'core_products';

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
		$this->db->select("core_products.*,  parts.name as part_name, parts.code as part_code");
		$this->db->join('parts', 'core_products.part_id = parts.id', 'left');
		$this->db->where('core_products.id', $id);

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

/*
	function get_by_spares_shipment_part_id($spares_shipment_part_id, $cols = array()) {
		$this->db->from($this->table_name);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}
		$this->db->where("spares_shipment_part_id", $spares_shipment_part_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
	*/

/*
	function get_core_product_id_by_part_number($part_number) {
		$this->db->select("core_products.id");
		$this->db->from($this->table_name);
		$this->db->where("parts.part_number", $part_number);
		$this->db->join('parts', 'core_products.part_id = parts.id', 'left');
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->id;
		}
		return false;
	}


	function get_part_number($core_product_id) {
		$this->db->select("parts.part_number");
		$this->db->from($this->table_name);
		$this->db->join('parts', 'core_products.part_id = parts.id', 'left');
		$this->db->where("core_products.id", $core_product_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->part_number;
		}
	return NULL;
	}

	function get_is_part_id_exists($part_id) {
		$this->db->from($this->table_name);
		$this->db->where("part_id", $part_id);
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}
*/

function get_is_completed($id) {
	$this->db->select("is_completed");
	$this->db->from($this->table_name);
	$this->db->where("id", $id);
	$this->db->limit(1);
	$query = $this->db->get();
	if ($query->num_rows() == 1) {
		$row =  $query->row();
		return $row->is_completed == VALUE_YES;
	}
 return false;
}

	function get_is_core_product_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->where("id", $id);
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}




	function get_is_part_number_exists($part_number) {
		$this->db->select('core_products.id');
		$this->db->from($this->table_name);
		$this->db->join('parts', 'core_products.part_id = parts.id', 'left');
		$this->db->where("parts.part_number", $part_number);
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}




	function count_records($filter_core_product_group_id="", $is_completed='',  $spares_shipment_id="", $criteria="") {
		$this->db->from($this->table_name);
		if($filter_core_product_group_id) {
			$this->db->where('core_products.core_product_group_id', $filter_core_product_group_id);
		}
		if($is_completed) {
			$this->db->where('core_products.is_completed', $is_completed);
		}

		if($spares_shipment_id) {
			$this->db->where('core_products.spares_shipment_id', $spares_shipment_id);
		}
		if($criteria) {
			$this->db->where($criteria);
		}
		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'core_products.id', $sort_order = 'desc', $filter_core_product_group_id="", $is_completed='', $spares_shipment_id="",  $criteria="") {
		$this->db->select("core_products.*, core_product_groups.name as core_product_group_name, parts.name as part_name, parts.code as part_code");
		$this->db->from($this->table_name);
		$this->db->join('parts', 'core_products.part_id = parts.id', 'left');
		$this->db->join('core_product_groups', 'core_products.core_product_group_id = core_product_groups.id', 'left');


		if($filter_core_product_group_id) {
			$this->db->where('core_products.core_product_group_id', $filter_core_product_group_id);
		}
		if($is_completed) {
			$this->db->where('core_products.is_completed', $is_completed);
		}
			if($spares_shipment_id) {
				$this->db->where('core_products.spares_shipment_id', $spares_shipment_id);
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


}
/* End of file Core_products.php */
/* Location: ./application/models/Core_products.php */
