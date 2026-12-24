<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 30, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Core_product_spares_shipment_parts extends CI_Model {

	private $table_name = 'core_product_spares_shipment_parts';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($core_product_id, $spares_shipment_part_id)
	{
		$o = $this->get_by_core_product_id_spares_shipment_part_id($core_product_id, $spares_shipment_part_id);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array('core_product_id' => $core_product_id, 'spares_shipment_part_id' => $spares_shipment_part_id))) {
				return $this->db->insert_id();
			}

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
	function get_core_product_id_by_spares_shipment_part_id($spares_shipment_part_id) {
		$this->db->where('spares_shipment_part_id', $spares_shipment_part_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->core_product_id;
		}

		return NULL;

	}
	function get_by_core_product_id_spares_shipment_part_id($core_product_id, $spares_shipment_part_id) {
		$this->db->where('core_product_id', $core_product_id);
		$this->db->where('spares_shipment_part_id', $spares_shipment_part_id);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}



	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}





}
/* End of file core_product_spares_shipment_parts.php */
/* Location: ./application/models/core_product_spares_shipment_parts.php */
