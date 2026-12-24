<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on June 18, 2023
*
* Bispark Software Services
* www.bispark.com
*/

class Items extends CI_Model {

	private $table_name = 'items';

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
			//return $this->db->insert_id();
			//here id is defined
			return $data['id'];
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

	function update_by_part_number($part_number, $data) {
		$this->db->where('part_number', $part_number);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}
	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}



	function get_latest_api_ts() {
		$this->db->select("api_ts");
		$this->db->from($this->table_name);
		$this->db->order_by("api_ts", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->api_ts;
		}
		return 0;
	}

	function get_order_id($id) {
		$this->db->from($this->table_name);
		$this->db->select('order_id');
		$this->db->where('id', $id);

		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->order_id;
		}
		return false;
	}
	function get_part_numbers_by_vehicle_type($vehicle_types) {
		$this->db->select("distinct(part_number)");
		$this->db->from($this->table_name);
		$this->db->where_in("vehicle_type", $vehicle_types);
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->part_number;
		}
		return $records;
	}
	function get_part_vehicle_type_assoc($part_numbers) {
		$this->db->select("part_number, vehicle_type");
		$this->db->from($this->table_name);
		$this->db->where_in("part_number", $part_numbers);
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[$row->part_number] = $row->vehicle_type;
		}
		return $records;
	}


	function list_ins_items_created_after_ts($from_ts) {
		$this->db->from($this->table_name);
		$this->db->where('created >=', date('Y-m-d H:i:s', $from_ts) );
		$this->db->like('UPPER(part_number)', 'INS-');


		$this->db->order_by('id', 'desc');


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function get_ins_item_by_order_id($order_id) {
		$this->db->from($this->table_name);
		$this->db->where('order_id', $order_id);
		$this->db->like('UPPER(part_number)', 'INS-');
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return  NULL;
	}
	function list_primary_groups_by_vehicle_type_reg_year_for_analysis ($vehicle_type, $reg_year, $excluded_part_numbers = array()) {
		$this->db->from($this->table_name);
		$this->db->select('distinct(parts.primary_group_id) as part_group_id, part_groups.name as part_group_name');
		$this->db->join('orders', 'items.order_id = orders.id');
		//$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", 'left');
		$this->db->join('parts', "items.part_number = parts.part_number", 'left');
		$this->db->join('part_groups', "parts.primary_group_id = part_groups.id", 'left');
		//	$this->db->like('LOWER(vehicle_details.make)', strtolower($vehicle_type));
		$this->db->like('LOWER(parts.vehicle_type)', strtolower($vehicle_type));
		//	$this->db->where('vehicle_details.year',$reg_year);
		if(!empty($excluded_part_numbers)) {
			$this->db->where_not_in("items.part_number", $excluded_part_numbers);
		}
		$this->db->not_like('items.part_number', 'INS');
		$this->db->where('parts.primary_group_id <> ', 0);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;

	}

	function list_items_for_analysis($vehicle_types = array(), $part_numbers = array(), $excluded_part_numbers = array()) {
		$this->db->from($this->table_name);
		//vehicle_details.make as reg_data_vehicle_type,
		$this->db->select('items.part_number,       vehicle_details.year as reg_data_year, sum(items.quantity) as year_total');
		$this->db->join('orders', 'items.order_id = orders.id');
		/*OR orders.chassis_number = vehicle_details.vrn*/
		$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", 'left');

		if(!empty($vehicle_types)) {
			$this->db->group_start();
			foreach($vehicle_types as $vehicle_type) {
				$this->db->or_like('LOWER(vehicle_details.make)', strtolower($vehicle_type));
			}
			$this->db->group_end();
		}
		if(!empty($part_numbers)) {
			$this->db->where_in('items.part_number', $part_numbers);
		}

		if(!empty($excluded_part_numbers)) {
			$this->db->where_not_in("items.part_number", $excluded_part_numbers);
		}


		$this->db->where ('orders.reg_number<>', '');
		$this->db->where ('LOWER(orders.service_type)', 'repair');
		$this->db->not_like('items.part_number', 'INS');


		$this->db->group_by('items.part_number, reg_data_year');
		$this->db->order_by('items.part_number asc, reg_data_year asc');



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function list_items_for_analysis_grouped_by_reg_year_for_order_closed_year($order_closed_year,$vehicle_types = array(), $part_numbers = array(), $excluded_part_numbers = array()) {
		$this->db->from($this->table_name);
		$this->db->select('vehicle_details.year as reg_data_year, sum(items.quantity) as year_total');
		$this->db->join('orders', 'items.order_id = orders.id');
		$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", 'left');

		if(!empty($vehicle_types)) {
			$this->db->group_start();
			foreach($vehicle_types as $vehicle_type) {
				$this->db->or_like('LOWER(vehicle_details.make)', strtolower($vehicle_type));
			}
			$this->db->group_end();
		}
		if(!empty($part_numbers)) {
			$this->db->where_in('items.part_number', $part_numbers);
		}

		if(!empty($excluded_part_numbers)) {
			$this->db->where_not_in("items.part_number", $excluded_part_numbers);
		}

		$this->db->where ("FROM_UNIXTIME(orders.closed_ts, '%Y') =  $order_closed_year");

		$this->db->where ('orders.reg_number<>', '');
		$this->db->where ('LOWER(orders.service_type)', 'repair');
		$this->db->not_like('items.part_number', 'INS');


		$this->db->group_by('reg_data_year');
		$this->db->order_by('reg_data_year asc');



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function list_items_for_analysis_grouped_by_part_number_for_order_closed_years($order_closed_years,$vehicle_type="", $year ="", $excluded_part_numbers = array()) {
		$this->db->from($this->table_name);
		$this->db->select('items.part_number, sum(items.quantity) as year_total');
		$this->db->join('orders', 'items.order_id = orders.id');
		$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", 'left');

		/*if(!empty($vehicle_types)) {
		$this->db->group_start();
		foreach($vehicle_types as $vehicle_type) {
		$this->db->or_like('LOWER(vehicle_details.make)', strtolower($vehicle_type));
	}
	$this->db->group_end();
}*/

if($vehicle_type) {
	$this->db->like('LOWER(vehicle_details.make)', strtolower($vehicle_type));
}
if($year) {
	$this->db->where('vehicle_details.year', $year);
}




$this->db->group_start();
foreach($order_closed_years as $order_closed_year) {
	$this->db->or_where("FROM_UNIXTIME(orders.closed_ts, '%Y') =  $order_closed_year");
}
$this->db->group_end();

$this->db->where ('orders.reg_number<>', '');
$this->db->where ('LOWER(orders.service_type)', 'repair');
$this->db->not_like('items.part_number', 'INS');
if(!empty($excluded_part_numbers)) {
	$this->db->where_not_in("items.part_number", $excluded_part_numbers);
}


$this->db->group_by('items.part_number');
$this->db->order_by('items.part_number asc');



$query = $this->db->get();

$records = array ();
foreach ($query->result() as $row) {
	$records[] = $row;
}

$query->free_result();
return $records;
}

function list_open_order_ids_with_part_number_pattern($sort_col, $sort_order, $part_number_pattern, $status_names = array(), $engineer_ids = array(), $customer_id="", $job_location="", $exact_part_number="") {
	$this->db->from($this->table_name);
	$this->db->select('items.order_id');
	$this->db->join('orders', 'items.order_id = orders.id');
	if($part_number_pattern) {
			$this->db->like("LOWER(items.part_number)", strtolower($part_number_pattern));
	}
	if($exact_part_number) {
			$this->db->where("LOWER(items.part_number)", strtolower($exact_part_number));
	}

	$this->db->where("orders.is_closed <>", VALUE_YES);
	$this->db->where("orders.is_draft <>", VALUE_YES);
	$this->db->where("(orders.job_completion_ts <= 0 OR orders.status_name='inspection' OR orders.status_name='Awaiting payment')");
	if(!empty($status_names)) {
		$this->db->where_in("orders.status_name", $status_names);
	}
	if(!empty($engineer_ids)) {
		$engineer_ids_str = "('".@implode("','",$engineer_ids )."')";
		$this->db->where(" (orders.engineer_id in $engineer_ids_str OR orders.engineer2_id in $engineer_ids_str) ");
	}

	if($customer_id) {
		$this->db->where("orders.customer_id", $customer_id);
	}

	if($job_location) {
		$this->db->where("orders.job_location", $job_location);
	}

	if ($sort_col != '' && $sort_order != '') {
		$this->db->order_by($sort_col, $sort_order);
	}

	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->order_id;
	}

	$query->free_result();
	return $records;

}

function list_items_unassigned_completed_orders($ts_from, $ts_to, $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->select('items.part_number, items.name, items.total_price0, items.quantity, orders.id as order_id, orders.warranty_reference_1, orders.warranty_reference_2');
	$this->db->join('orders', 'items.order_id = orders.id');

	// $this->db->where(' orders.engineer_id',$engineer_id);
	$this->db->where(" (orders.engineer_id = '0' AND orders.engineer2_id = '0') ");
	$this->db->where('orders.job_completion_ts >=',$ts_from);
	$this->db->where('orders.job_completion_ts <',$ts_to);

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}


	$this->db->order_by('orders.id', 'asc');


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;
}


function list_items_engineer_completed($engineer_id, $ts_from, $ts_to, $exclude_name_patterns=array() ) {
	$this->db->from($this->table_name);
	$this->db->select('items.part_number, items.name, items.total_price0, items.quantity, orders.id as order_id, orders.warranty_reference_1, orders.warranty_reference_2');
	$this->db->join('orders', 'items.order_id = orders.id');

	// $this->db->where(' orders.engineer_id',$engineer_id);
	$this->db->where(" (orders.engineer_id = '$engineer_id' OR orders.engineer2_id = '$engineer_id') ");
	$this->db->where('orders.job_completion_ts >=',$ts_from);
	$this->db->where('orders.job_completion_ts <',$ts_to);
	/*if($exclude_low_price_parts) {
	$this->db->where('items.total_price0 >',40);
}*/

if(!empty($exclude_name_patterns)) {
	foreach ($exclude_name_patterns as $exclude_name_pattern) {
		$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
		$this->db->not_like('lower(items.code)', $exclude_name_pattern);
		$this->db->not_like('lower(items.name)', $exclude_name_pattern);
	}
}

$this->db->order_by('orders.id', 'asc');


$query = $this->db->get();

$records = array ();
foreach ($query->result() as $row) {
	$records[] = $row;
}

$query->free_result();
return $records;
}


function list_part_numbers_by_engineer_id($engineer_id, $order_ids = array(),  $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->distinct();
	$this->db->select('items.part_number,items.name');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->where('orders.engineer_id',$engineer_id);
	if(!empty($order_ids)) {
		$this->db->where_in('items.order_id',$order_ids);
	}


	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;
}

function count_parts_by_order_ids_part_number($order_ids, $part_number, $is_warranty_count = false) {
	$this->db->from($this->table_name);
	$this->db->select('sum(items.quantity) as part_quantity');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->where('items.part_number',$part_number);

	$this->db->where_in ('items.order_id',$order_ids);

	if($is_warranty_count) {
		$this->db->where(" (orders.warranty_reference_1 > 0 OR orders.warranty_reference_2 > 0) ");

	}
	else { //repairs
		$this->db->where("orders.warranty_reference_1", 0);
		$this->db->where("orders.warranty_reference_2", 0);
	}



	$this->db->limit(1);
	$query = $this->db->get();
	if ($query->num_rows() == 1) {
		$row =  $query->row();
		return $row->part_quantity;
	}
	return 0;
}

function list_order_part_numbers_and_quantity($order_id, $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->select('items.part_number, sum(items.quantity) as total_quantity');
	$this->db->where('items.order_id',$order_id);



	//if($exclude_name_pattern) {
	//$this->db->not_like('items.name', $exclude_name_pattern);
	//}

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}

	$this->db->group_by('items.part_number');
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;

}

function list_order_part_names($order_id) {
	$this->db->from($this->table_name);
	$this->db->select('items.name');
	$this->db->where('items.order_id',$order_id);
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->name;
	}

	$query->free_result();
	return $records;

}

function list_order_part_numbers($order_id) {
	$this->db->from($this->table_name);
	$this->db->select('items.part_number');
	$this->db->where('items.order_id',$order_id);
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->part_number;
	}

	$query->free_result();
	return $records;

}


function list_order_part_numbers_name_and_quantity($order_id,  $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->select('items.part_number, items.name, sum(items.quantity) as total_quantity');

	$this->db->where('items.order_id',$order_id);

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}

	$this->db->group_by('items.part_number, items.name');
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;
}


function get_goods_in_by_ts($ts_from, $ts_to ="",  $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->select('sum(items.total_price0) as total_value, sum(items.quantity) as total_quantity');
	$this->db->join('orders', 'items.order_id = orders.id');

	//	$this->db->where("orders.is_closed", VALUE_NO);
	$this->db->where('orders.inside_ts >=', $ts_from);
	if($ts_to) {
		$this->db->where('orders.inside_ts <=', $ts_to);
		$this->db->where('unix_timestamp(items.created) <=', $ts_to);
	}

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}
	$this->db->limit(1);
	$query = $this->db->get();
	$ret = array ('total_value'=>0, 'total_quantity'=>0);
	if ($query->num_rows() == 1) {
		$row =  $query->row();
		if($row->total_value) {
			$ret['total_value'] = $row->total_value;
		}
		if($row->total_quantity) {
			$ret['total_quantity']  = $row->total_quantity;
		}

	}
	return $ret;

}

function get_goods_out_by_ts($ts_from, $ts_to ="", $category="",  $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->select('sum(items.total_price0) as total_value, sum(items.quantity) as total_quantity');
	$this->db->join('invoices', 'items.order_id = invoices.order_id');
	if($category) {
		//$this->db->join('products', 'items.part_number = products.part_number', 'left');
		//	$this->db->where('products.category', $category);
		$this->db->where("items.category", $category);
	}

	$this->db->where('unix_timestamp(invoices.created) >=', $ts_from);
	if($ts_to) {
		$this->db->where('unix_timestamp(invoices.created) <=', $ts_to);
	}
	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}
	$this->db->limit(1);
	$query = $this->db->get();
	$ret = array ('total_value'=>0, 'total_quantity'=>0);
	if ($query->num_rows() == 1) {
		$row =  $query->row();
		if($row->total_value) {
			$ret['total_value'] = $row->total_value;
		}
		if($row->total_quantity) {
			$ret['total_quantity'] = $row->total_quantity;
		}

	}
	return $ret;
}

function count_goods_in_by_ts($ts_from, $ts_to="", $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->join('orders', 'items.order_id = orders.id');
	//$this->db->where("orders.is_inside", VALUE_YES);
	$this->db->where('orders.inside_ts >=', $ts_from);
	if($ts_to) {
		$this->db->where('orders.inside_ts <=', $ts_to);
		$this->db->where('unix_timestamp(items.created) <=', $ts_to);
	}

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}
	return $this->db->count_all_results();
}
function count_goods_out_by_ts($ts_from, $ts_to="", $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->join('invoices', 'items.order_id = invoices.order_id');
	$this->db->where('unix_timestamp(invoices.created) >=', $ts_from);
	if($ts_to) {
		$this->db->where('unix_timestamp(invoices.created) <=', $ts_to);
	}

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
	}
	return $this->db->count_all_results();
}

function list_goods_in_by_ts($offset = 0, $per_page = '', $sort_col = 'items.part_number', $sort_order = 'desc', $ts_from="0", $ts_to="", $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->select('items.total_price0, items.total_price, items.quantity,items.name, items.part_number, orders.service_type');
	$this->db->join('orders', 'items.order_id = orders.id');


	$this->db->where('orders.inside_ts >=', $ts_from);
	if($ts_to) {
		$this->db->where('orders.inside_ts <=', $ts_to);
		$this->db->where('unix_timestamp(items.created) <=', $ts_to);
	}

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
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




function list_goods_out_by_ts($offset = 0, $per_page = '', $sort_col = 'items.part_number', $sort_order = 'desc', $ts_from="0", $ts_to="", $exclude_name_patterns=array()) {
	$this->db->from($this->table_name);
	$this->db->select('items.total_price0, items.total_price, items.quantity, items.part_number');
	$this->db->join('invoices', 'items.order_id = invoices.order_id');

	$this->db->where('unix_timestamp(invoices.created) >=', $ts_from);
	if($ts_to) {
		$this->db->where('unix_timestamp(invoices.created) <=', $ts_to);
	}

	if(!empty($exclude_name_patterns)) {
		foreach ($exclude_name_patterns as $exclude_name_pattern) {
			$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
			$this->db->not_like('lower(items.code)', $exclude_name_pattern);
			$this->db->not_like('lower(items.name)', $exclude_name_pattern);
		}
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


function get_latest_order_closed_ts_for_part_numbers($part_numbers, $reg_year="") {
	$this->db->from($this->table_name);
	$this->db->select('orders.closed_ts');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", 'left');

	$this->db->where_in("items.part_number", $part_numbers);
	if($reg_year) {
		$this->db->where("vehicle_details.year", $reg_year);
	}


	$this->db->order_by('orders.closed_ts', 'desc');

	$this->db->limit(1);
	$query = $this->db->get();

	if ($query->num_rows() == 1) {
		$row =  $query->row();
		return $row->closed_ts ? $row->closed_ts : 0;
	}
	return 0;

}


function get_customer_spend($customer_id, $ts_from="") {
	$this->db->from($this->table_name);
	$this->db->select('sum(items.total_price) as total_spend');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->where("orders.customer_id", $customer_id);
	if($ts_from) {
		$this->db->where("orders.api_ts >=", $ts_from);
	}
	$this->db->limit(1);
	$query = $this->db->get();

	if ($query->num_rows() == 1) {
		$row =  $query->row();
		return $row->total_spend ? $row->total_spend : 0;
	}
	return 0;

}
function get_customer_vehicle_types ($customer_id) {
	$this->db->from($this->table_name);
	$this->db->select('distinct(items.vehicle_type)');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->where("orders.customer_id", $customer_id);

	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->vehicle_type;
	}

	$query->free_result();
	return $records;
}
function list_vehicle_types_and_product_terms($customer_id, $order_id = "") {
	$this->db->from($this->table_name);
	$this->db->select('items.vehicle_type, items.product_term');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->where("orders.customer_id", $customer_id);
	if($order_id) {
		$this->db->where("orders.id", $order_id);
	}

	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;

}

function list_weekly_product_stats($offset = 0, $per_page = '', $sort_col = 'year_week', $sort_order = 'desc', $category="") {
	$this->db->from($this->table_name);
	$this->db->select('YEARWEEK(FROM_UNIXTIME(orders.closed_ts), 1) as year_week,  sum(items.total_price0) as total_value, sum(items.quantity) as total_quantity');
	$this->db->group_by("year_week");
	$this->db->join('orders', 'items.order_id = orders.id');
	if($category) {

		$this->db->where("items.category", $category);
	}
	$this->db->where("orders.is_closed", VALUE_YES);


	if ($per_page != '') {
		$this->db->limit($per_page, $offset);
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
function count_weekly_product_stats($category="") {
	$this->db->from($this->table_name);
	$this->db->select('YEARWEEK(FROM_UNIXTIME(orders.closed_ts), 1) as year_week');
	$this->db->group_by("year_week");
	$this->db->join('orders', 'items.order_id = orders.id');
	if($category) {
		$this->db->where("items.category", $category);
	}
	$this->db->where("orders.is_closed", VALUE_YES);


	return $this->db->count_all_results();
}




function get_exclude_value($id) {
	$this->db->select("exclude");
	$this->db->from($this->table_name);
	$this->db->where("id", $id);
	$this->db->limit(1);
	$query = $this->db->get();
	if ($query->num_rows() == 1) {
		$row =  $query->row();
		return $row->exclude;
	}
	return 0;
}

function _items_with_vehicle_details_query($customer_id="") {

	$this->db->select('products.name, products.description, items.part_number, items.order_id, orders.service_type, orders.closed_ts, vehicle_details.vin, vehicle_details.vrm, vehicle_details.make, vehicle_details.model, vehicle_details.year');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('products', 'items.part_number = products.part_number', 'left');
	//	$this->db->join('vehicle_details', ' ( orders.chassis_number <> \'\' AND orders.chassis_number = vehicle_details.vin  OR orders.reg_number <> \'\' AND orders.reg_number = vehicle_details.vrm ', 'left');
	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", 'left');


	if($customer_id) {
		$this->db->where("orders.customer_id", $customer_id);
	}

	$this->db->where("orders.is_closed", VALUE_YES);
}

function count_items_with_vehicle_details ( $customer_id="") {
	$this->db->from($this->table_name);
	$this->_items_with_vehicle_details_query($customer_id);
	return $this->db->count_all_results();

}

function list_items_with_vehicle_details ($offset = 0, $per_page = '', $sort_col = 'orders.closed_ts', $sort_order = 'asc', $customer_id="") {
	$this->db->from($this->table_name);
	$this->_items_with_vehicle_details_query($customer_id);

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


function list_items_by_customer_id ($customer_ids, $ts_from="", $ts_to="") {
	$this->db->from($this->table_name);
	$this->db->select('items.name as fixably_item_name,  items.category as fixably_item_category, products.name, products.category, items.part_number, items.vehicle_type, items.quantity, items.total_price, orders.customer_id');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('products', 'items.part_number = products.part_number', 'left');
	$this->db->where_in("orders.customer_id", $customer_ids);
	if($ts_from) {
		$this->db->where("orders.order_ts >=", $ts_from);
	}
	if($ts_to) {
		$this->db->where("orders.order_ts <=", $ts_to);
	}
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;
}

function get_leaflets_by_order_id($order_id) {
	$this->db->from($this->table_name);
	$this->db->select('part_number');
	$this->db->like("part_number", 'L-', 'after');
	$this->db->where("order_id", $order_id);
	$this->db->order_by('part_number', 'asc');
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->part_number;
	}

	$query->free_result();
	return $records;
}

function count_leaflets_by_order_id($order_id) {
	$this->db->from($this->table_name);
	$this->db->like("part_number", 'L-', 'after');
	$this->db->where("order_id", $order_id);

	return $this->db->count_all_results();
}


function count_by_part_number($part_number, $service_type="") {
	$this->db->from($this->table_name);
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->where("items.part_number", $part_number);
	if($service_type) {
		$this->db->where("orders.service_type", $service_type);
	}
	return $this->db->count_all_results();
}



function get_part_numbers_by_vrm($vrms) {
	$this->db->from($this->table_name);
	$this->db->distinct();
	$this->db->select('items.part_number');
	$this->db->join('orders', 'items.order_id = orders.id');
	if(!empty($vrms)) {
		$this->db->where_in('orders.reg_number', $vrms);
	}


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->part_number;
	}

	$query->free_result();
	return $records;

}
function get_max_min_price0 ($part_number) {
	$this->db->from($this->table_name);
	$this->db->select('max(items.total_price0) as max_total_price0, min(items.total_price0) as min_total_price0');
	$this->db->where('items.part_number', $part_number);

	$this->db->limit(1);
	$query = $this->db->get();

	$ret =array(0, 0);

	if ($query->num_rows() == 1) {
		$row =  $query->row();
		$ret[0] =  $row->min_total_price0;
		$ret[1] =  $row->max_total_price0;

	}
	return $ret;


}
function count_vehicle_makes_having_part_number($part_number)  {
	$this->db->from($this->table_name);
	$this->db->select("distinct(vehicle_details.make)");
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", "left");

	$this->db->where('items.part_number', $part_number);
	$this->db->where('vehicle_details.make <>', '');



	$query = $this->db->get();

	return $query->num_rows();

}


function list_make_model_year_by_part_number($part_number)  {
	$this->db->from($this->table_name);
	$this->db->distinct();
	$this->db->select('items.part_number, vehicle_details.make, vehicle_details.model,  vehicle_details.year');
	$this->db->join('orders', 'items.order_id = orders.id');
	//	$this->db->join('vehicle_details', ' ( orders.chassis_number <> \'\' AND orders.chassis_number = vehicle_details.vin  OR orders.reg_number <> \'\' AND orders.reg_number = vehicle_details.vrm ', 'left');

	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", "left");

	$this->db->where('items.part_number', $part_number);



	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;

}

//////////////////////
/*with exclude -  controllers/vehicle_data  */


function get_all_parts_by_make_model_year( $makes, $model, $year, $skip_excludes=false, $excluded_part_numbers=array()) {
	$this->db->from($this->table_name);
	$this->db->distinct();
	$this->db->select("products.part_number, products.name");
	$this->db->join('products', 'items.part_number = products.part_number', "left");
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", "left");


	if(!empty($makes)) {
		$this->db->where_in("vehicle_details.make", $makes);
	}

	$this->db->where("vehicle_details.model", $model);
	$this->db->where("vehicle_details.year", $year);
	if(!empty($excluded_part_numbers)) {
		$this->db->where_not_in("items.part_number", $excluded_part_numbers);
	}
	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;

}

function get_part_with_max_count_by_category_make_model_year($category, $makes, $model, $year, $skip_excludes=false, $excluded_part_numbers=array()) {
	$this->db->from($this->table_name);
	$this->db->select("sum(items.quantity) as total_quantity, products.part_number");
	$this->db->join('products', 'items.part_number = products.part_number', "left");
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", "left");

	$this->db->where("products.category", $category);
	if(!empty($makes)) {
		$this->db->where_in("vehicle_details.make", $makes);
	}
	if($model) {
		$this->db->where("vehicle_details.model", $model);
	}
	if($year) {
		$this->db->where("vehicle_details.year", $year);
	}


	if(!empty($excluded_part_numbers)) {
		$this->db->where_not_in("items.part_number", $excluded_part_numbers);
	}
	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}

	$this->db->group_by("products.part_number");
	$this->db->order_by("total_quantity", "desc");
	$this->db->limit(1);

	$query = $this->db->get();

	if ($query->num_rows() == 1) {
		return $query->row();
	}
	return NULL;

}

function count_distinct_parts($search_text="") {
	$this->db->from($this->table_name);
	$this->db->select("distinct(part_number)");
	if($search_text) {
		$search_text = $this->db->escape_like_str($search_text);
		$this->db->where("part_number like '%$search_text%'", NULL, false);
	}
	$query = $this->db->get();

	return $query->num_rows();
}

function list_distinct_parts($offset = 0, $per_page = '', $sort_col = 'part_number', $sort_order = 'asc', $search_text="") {
	$this->db->from($this->table_name);
	$this->db->select("distinct(part_number)");

	if($search_text) {
		$search_text = $this->db->escape_like_str($search_text);
		$this->db->where("part_number like '%$search_text%'", NULL, false);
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
function _part_number_query($skip_excludes, $excluded_part_numbers=array(), $search_text_arg="") {

	$this->db->distinct();
	$this->db->select('items.part_number, items.name, items.product_term, items.is_on_website, items.vehicle_type,  items.product_created_ts, parts_summary.min_price0,  parts_summary.max_price0, parts_summary.number_of_makes');
	$this->db->join('parts_summary', 'items.part_number = parts_summary.part_number');

	if($search_text_arg) {
		$search_text = $this->db->escape_like_str($search_text_arg);
		$criteria =  " ((items.part_number like '%$search_text%') or ".
		"(items.product_term like '%$search_text%') or " .
		"(items.vehicle_type like '%$search_text%') or " .
		"(items.name like '%$search_text%'))";

		$this->db->where(	$criteria, NULL, false);
	}


	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}
	if(!empty($excluded_part_numbers)) {
		$this->db->where_not_in("items.part_number", $excluded_part_numbers);
	}

}

function count_part_numbers_for_report($skip_excludes = false,  $excluded_part_numbers=array(), $search_text="") {
	$this->db->from($this->table_name);
	$this->_part_number_query($skip_excludes, $excluded_part_numbers, $search_text);

	return $this->db->count_all_results();
}

function list_part_numbers_for_report($offset = 0, $per_page = '', $sort_col = 'items.part_number', $sort_order = 'asc', $skip_excludes = false,  $excluded_part_numbers=array(), $search_text="") {
	$this->db->from($this->table_name);
	$this->_part_number_query($skip_excludes, $excluded_part_numbers, $search_text);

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

/*with exclude -  controllers/report - product_codes */

/*
function _product_code_query($skip_excludes, $excluded_part_numbers=array(), $search_text_arg="") {

	$this->db->distinct();
	$this->db->select('items.part_number, items.name, items.is_on_website,  items.product_created_ts,  vehicle_details.id as vehicle_details_id, vehicle_details.make, vehicle_details.model, vehicle_details.year');

	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", "left");
	$this->db->where('vehicle_details.make <> ', '');

	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}
	if(!empty($excluded_part_numbers)) {
		$this->db->where_not_in("items.part_number", $excluded_part_numbers);
	}

	if($search_text_arg) {
		$search_text = $this->db->escape_like_str($search_text_arg);
		$criteria =  " ((items.part_number like '%$search_text%') or ".
		"(items.name like '%$search_text%') or " .
		"(vehicle_details.year like '%$search_text%') or " .
		"(vehicle_details.model like '%$search_text%') or " .
		"(vehicle_details.make like '%$search_text%'))";

		$this->db->where(	$criteria, NULL, false);
	}

}
function count_product_codes($skip_excludes = false,  $excluded_part_numbers=array(), $search_text="") {
	$this->db->from($this->table_name);
	$this->_product_code_query($skip_excludes, $excluded_part_numbers, $search_text);

	return $this->db->count_all_results();
}

function list_product_codes($offset = 0, $per_page = '', $sort_col = 'items.part_number', $sort_order = 'asc', $skip_excludes = false,  $excluded_part_numbers=array(), $search_text="") {
	$this->db->from($this->table_name);
	$this->_product_code_query($skip_excludes, $excluded_part_numbers, $search_text);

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
function _get_search_criteria ($search_text_arg) {
	$search_text = $this->db->escape_like_str($search_text_arg);
	return " ((items.part_number like '%$search_text%') or ".

	"(orders.id like '%$search_text%') or " .
	"(vehicle_details.vin like '%$search_text%') or " .
	"(vehicle_details.vrm like '%$search_text%') or " .
	"(vehicle_details.make like '%$search_text%') or " .
	"(vehicle_details.model like '%$search_text%') or " .
	"(vehicle_details.year like '%$search_text%') )";
}
*/

/*with exclude -  controllers/order_item  */
function count_records($search_text="", $skip_excludes = false,  $excluded_part_numbers=array()) {
	$this->db->from($this->table_name);
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('customers', 'orders.customer_id = customers.id');
	$this->db->join('vehicle_details', "orders.reg_number <> '' AND orders.reg_number = vehicle_details.vrm");

	if($search_text) {
		$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
	}

	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}
	if(!empty($excluded_part_numbers)) {
		$this->db->where_not_in("items.part_number", $excluded_part_numbers);
	}
	return $this->db->count_all_results();
}


function list_records($offset = 0, $per_page = '', $sort_col = 'items.created', $sort_order = 'desc', $search_text="", $skip_excludes = false, $excluded_part_numbers=array()) {
	$this->db->from($this->table_name);
	$this->db->select('items.*,  orders.reg_number, orders.chassis_number, vehicle_details.make, vehicle_details.model, vehicle_details.vin, vehicle_details.vrm, vehicle_details.year, orders.service_type, orders.customer_id,customers.company as customer_company, customers.first_name as customer_first_name,
	customers.last_name as customer_last_name');
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('customers', 'orders.customer_id = customers.id');

	$this->db->join('vehicle_details', "orders.reg_number = vehicle_details.vrm", "left");

	if($search_text) {
		$this->db->where(	$this->_get_search_criteria($search_text), NULL, false);
	}
	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}
	if(!empty($excluded_part_numbers)) {
		$this->db->where_not_in("items.part_number", $excluded_part_numbers);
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


function list_part_groups_service_type_summary_by_week( $service_type, $year, $month, $part_group_type_id = Part_groups::TYPE_PRIMARY) {
	$this->db->from($this->table_name);
	$this->db->select("part_groups.name as part_group_name, part_groups.id as part_group_id, sum(items.quantity) as total_quantity, YEAR(FROM_UNIXTIME(orders.closed_ts)) AS order_year, MONTH(FROM_UNIXTIME(orders.closed_ts)) AS order_month");
	$this->db->select("WEEK(FROM_UNIXTIME(orders.closed_ts), 1) AS order_week");

	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('parts', 'items.part_number = parts.part_number', 'left');
	if($part_group_type_id == Part_groups::TYPE_PRIMARY) {
		$this->db->join('part_groups', 'parts.primary_group_id = part_groups.id', 'left');
	}
	else {
		$this->db->join('part_groups', 'parts.secondary_group_id = part_groups.id', 'left');
	}

	$this->db->where("orders.closed_ts >", 0);
	$this->db->where("part_groups.name <>", '');
	$this->db->where('orders.service_type', $service_type);
	$this->db->where('YEAR(FROM_UNIXTIME(orders.closed_ts))', $year);
	$this->db->where('MONTH(FROM_UNIXTIME(orders.closed_ts))', $month);



	$this->db->where("items.exclude <>", VALUE_YES);

	$group_by = "";
	if($part_group_type_id == Part_groups::TYPE_PRIMARY) {
		$group_by = "parts.primary_group_id";
	}
	else {
		$group_by = "parts.secondary_group_id";
	}
	$group_by = "$group_by, order_year, order_month, order_week";

	$this->db->group_by($group_by);

	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;

}


function list_part_groups_parts_summary_by_year_month( $service_type="", $year="", $month="",  $part_group_type_id="") {
	$this->db->from($this->table_name);
	$this->db->select("part_groups.name as part_group_name, part_groups.id as part_group_id, sum(items.quantity) as total_quantity, YEAR(FROM_UNIXTIME(orders.closed_ts)) AS order_year, MONTH(FROM_UNIXTIME(orders.closed_ts)) AS order_month");
/*	if( $month) {
		$this->db->select("WEEK(FROM_UNIXTIME(orders.closed_ts), 1) AS order_week");

	}*/
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('parts', 'items.part_number = parts.part_number', 'left');
//	$this->db->join('part_groups', 'parts.primary_group_id = part_groups.id', 'left');
	if($part_group_type_id == Part_groups::TYPE_PRIMARY) {
		$this->db->join('part_groups', 'parts.primary_group_id = part_groups.id', 'left');
	}
	else {
		$this->db->join('part_groups', 'parts.secondary_group_id = part_groups.id', 'left');
	}
	$this->db->where("orders.closed_ts >", 0);
	$this->db->where("part_groups.name <>", '');
	if($service_type) {
		$this->db->where('orders.service_type', $service_type);
	}
	if($year) {
		$this->db->where('YEAR(FROM_UNIXTIME(orders.closed_ts))', $year);
	}
	if($month) {
		$this->db->where('MONTH(FROM_UNIXTIME(orders.closed_ts))', $month);
	}



	$this->db->where("items.exclude <>", VALUE_YES);
	//$group_by = "parts.primary_group_id, order_year, order_month";

	$group_by = "";
	if($part_group_type_id == Part_groups::TYPE_PRIMARY) {
		$group_by = "parts.primary_group_id";
	}
	else {
		$group_by = "parts.secondary_group_id";
	}
	$group_by = "$group_by, order_year, order_month";

	$this->db->group_by($group_by);

	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;

}


function part_analysis_service_types () {
	return array("Repair",  "BER / U/S",  "Warranty - Accepted", "Warranty - Rejected",  "Exchange", "Outright", "New");
}
function _part_analysis_criteria($search_part_or_group_text = "", $from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false, $grouped_column="", $by_primary_group =false, $by_secondary_group = false) {
	$service_types = $this->part_analysis_service_types();
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('parts', 'items.part_number = parts.part_number', 'left');
	if($by_primary_group) {
		$this->db->join('part_groups', 'parts.primary_group_id = part_groups.id', 'left');
	}
	else if($by_secondary_group) {
		$this->db->join('part_groups', 'parts.secondary_group_id = part_groups.id', 'left');
	}




	$this->db->group_by("$grouped_column");
	$this->db->where_in('orders.service_type', $service_types);
	$this->db->where("orders.closed_ts >=", $from_closed_ts);
	if($to_closed_ts) {
		$this->db->where("orders.closed_ts <=", $to_closed_ts);
	}
	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}

	$this->db->where("$grouped_column <>", '');

	if($search_part_or_group_text) {
		$search_text = $this->db->escape_like_str($search_part_or_group_text);
		/*$criteria =  " ((items.part_number like '%$search_text%') or ".
		"($grouped_column like '%$search_text%'))";*/
		$criteria =  " ($grouped_column like '%$search_text%') ";


		$this->db->where(	$criteria, NULL, false);
	}

}

function list_orders_by_part_group_service_type($service_type, $from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false,  $master_part_number='', $primary_group_id = '', $secondary_group_id = '') {
	$this->db->from($this->table_name);
	$this->db->select("orders.id, orders.job_completion_ts, orders.closed_ts, orders.warranty_reference_1, orders.warranty_reference_2");
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('parts', 'items.part_number = parts.part_number', 'left');

	if($primary_group_id) {
		$this->db->where('parts.primary_group_id', $primary_group_id);
	}
	else if($secondary_group_id) {
		$this->db->where('parts.secondary_group_id', $secondary_group_id);
	}
	else if($master_part_number) {
		$this->db->where('parts.master_part_number', $master_part_number);
	}

	$this->db->where('orders.job_completion_ts > ', 0);
	$this->db->where('orders.service_type', $service_type);
	$this->db->where("orders.closed_ts >=", $from_closed_ts);
	if($to_closed_ts) {
		$this->db->where("orders.closed_ts <=", $to_closed_ts);
	}
	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;

}


function count_part_analysis($search_part_or_group_text = "", $from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false, $grouped_column="parts.master_part_number", $by_primary_group =false, $by_secondary_group = false) {
	$this->db->from($this->table_name);
	$this->db->select("$grouped_column");
	$this->_part_analysis_criteria($search_part_or_group_text, $from_closed_ts , $to_closed_ts, $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group);


	return $this->db->count_all_results();
}



function list_part_analysis($offset = 0, $per_page = '', $sort_col = '', $sort_order = '', $search_part_or_group_text = "", $from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false, $grouped_column='parts.master_part_number', $by_primary_group =false, $by_secondary_group = false) {
	$this->db->from($this->table_name);
	//$this->db->select("CONCAT('Prefix_', $grouped_column) AS new_column_alias");

	$this->db->select($grouped_column);
	//if($by_primary_group) {
	//	$this->db->select("part_groups.name as primary_group_name");
	//}

	if($grouped_column == "part_groups.name") {

		$this->db->select("part_groups.name as part_group_name");
	}

	/*count(orders.service_type) as total_count,*/
	$this->db->select(" sum(items.quantity) as total_quantity");


	$this->db->select("SUM(CASE WHEN orders.service_type = 'Warranty - Rejected' THEN items.quantity ELSE 0 END) AS warranty_rejected_quantity");
	$this->db->select("SUM(CASE WHEN orders.service_type = 'Warranty - Accepted' THEN items.quantity ELSE 0 END) AS warranty_accepted_quantity");
	$this->db->select("SUM(CASE WHEN orders.service_type = 'Exchange' THEN items.quantity ELSE 0 END) AS exchange_quantity");
	$this->db->select("SUM(CASE WHEN orders.service_type = 'Repair' THEN items.quantity ELSE 0 END) AS repair_quantity");
	$this->db->select("SUM(CASE WHEN orders.service_type = 'BER / U/S' THEN items.quantity ELSE 0 END) AS ber_u_s_quantity");
	$this->db->select("SUM(CASE WHEN orders.service_type = 'Outright' THEN items.quantity ELSE 0 END) AS outright_quantity");
	$this->db->select("SUM(CASE WHEN orders.service_type = 'New' THEN items.quantity ELSE 0 END) AS new_quantity");



	$this->_part_analysis_criteria($search_part_or_group_text, $from_closed_ts , $to_closed_ts, $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group);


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

/////////////////////////////////
function _part_analysis_for_parts_criteria ($from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false, $master_part_number = "", $primary_group_name = "", $secondary_group_name="", $service_type="") {
	$service_types = $service_type? array($service_type) : $this->part_analysis_service_types();
	$this->db->join('orders', 'items.order_id = orders.id');
	$this->db->join('customers', 'orders.customer_id = customers.id');
	$this->db->join('parts', 'items.part_number = parts.part_number', 'left');


	if($primary_group_name) {
		$this->db->join('part_groups', 'parts.primary_group_id = part_groups.id', 'left');
	}
	else if($secondary_group_name) {
		$this->db->join('part_groups', 'parts.secondary_group_id = part_groups.id', 'left');
	}

	$this->db->where_in('orders.service_type', $service_types);
	$this->db->where("orders.closed_ts >=", $from_closed_ts);
	if($to_closed_ts) {
		$this->db->where("orders.closed_ts <=", $to_closed_ts);
	}
	if($skip_excludes) {
		$this->db->where("items.exclude <>", VALUE_YES);
	}


	if($master_part_number) {
		$this->db->where('parts.master_part_number', $master_part_number);
	}
	if($primary_group_name) {
		$this->db->where('part_groups.name', $primary_group_name);
	}
	if($secondary_group_name) {
		$this->db->where('part_groups.name', $secondary_group_name);
	}
}


function count_part_analysis_for_parts( $from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false, $master_part_number = "", $primary_group_name = "", $secondary_group_name="", $service_type="") {
	$this->db->from($this->table_name);
	$this->_part_analysis_for_parts_criteria($from_closed_ts, $to_closed_ts, $skip_excludes, $master_part_number, $primary_group_name, $secondary_group_name, $service_type);


	return $this->db->count_all_results();
}


function list_part_analysis_for_parts($offset = 0, $per_page = '', $sort_col = '', $sort_order = '',  $from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false, $master_part_number = "", $primary_group_name = "", $secondary_group_name="", $service_type="") {
	$this->db->from($this->table_name);
	$this->db->select("items.part_number, items.quantity,  orders.id as order_id, orders.service_type, orders.engineer_id, orders.closed_ts, orders.engineer2_id, customers.company as customer_company");
	if($primary_group_name || $secondary_group_name) {
		$this->db->select("part_groups.name as part_group_name");
	}


	$this->_part_analysis_for_parts_criteria($from_closed_ts, $to_closed_ts, $skip_excludes, $master_part_number, $primary_group_name, $secondary_group_name, $service_type);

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


function TMP_list_records() {
	$this->db->from($this->table_name);
	$this->db->select("items.part_number, items.is_on_website");


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;
}

}
/* End of file items.php */
/* Location: ./application/models/items.php */
