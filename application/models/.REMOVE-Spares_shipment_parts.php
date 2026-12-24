<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 29, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Spares_shipment_parts extends CI_Model {

	private $table_name = 'spares_shipment_parts';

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
		$this->db->select("spares_shipment_parts.*,  parts.name as part_name, parts.part_number");
		$this->db->join('parts', 'spares_shipment_parts.part_id = parts.id', 'left');
		$this->db->where('spares_shipment_parts.id', $id);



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
	function update_by_spares_shipment_id($spares_shipment_id, $data) {
		$this->db->where('spares_shipment_id', $spares_shipment_id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}

*/


	function count_records($spares_shipment_id="") {
		$this->db->from($this->table_name);

		if($spares_shipment_id) {
			$this->db->where("spares_shipment_parts.spares_shipment_id", $spares_shipment_id);
		}

		return $this->db->count_all_results();
	}



	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $spares_shipment_id="") {
		$this->db->select("spares_shipment_parts.*, core_product_groups.name as core_product_group_name, parts.name as part_name, parts.part_number");
		$this->db->from($this->table_name);
		$this->db->join('parts', 'spares_shipment_parts.part_id = parts.id', 'left');
		$this->db->join('core_product_groups', 'spares_shipment_parts.core_product_group_id = core_product_groups.id', 'left');



		if($spares_shipment_id) {
			$this->db->where("spares_shipment_parts.spares_shipment_id", $spares_shipment_id);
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
/* End of file spares_shipment_parts.php */
/* Location: ./application/models/spares_shipment_parts.php */
