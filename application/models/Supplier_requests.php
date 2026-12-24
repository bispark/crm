<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on January 09, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Supplier_requests extends CI_Model {

	 const DRAFT = 1;
	 const PENDING = 2;
	 const PROCESSING = 3;
	 const SENT = 4;
	 const ERROR = 5;
	 const QUOTED_CUSTOMER = 6;
	 const ORDERED = 7;
	 const ORDERED_FROM_ANOTHER = 8;
	 const NOT_REQURED = 9;



	 private $table_name = 'supplier_requests';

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
	 function get_by_supplier_id_core_request_id($supplier_id, $core_request_id) {
		 $this->db->where('core_request_id', $core_request_id);
		 $this->db->where('supplier_id', $supplier_id);
		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1)
		 return $query->row();
		 return NULL;
	 }
	 function get_status_id ($id) {
	 	$this->db->select('status_id');
	 	$this->db->where('id', $id);
	 	$query = $this->db->get($this->table_name);
	 	if ($query->num_rows() == 1) {
	 		return $query->row()->status_id;
	 	}

	 	return 0;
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



	 function get_has_supplier_requests( $core_request_id) {
		 $this->db->from($this->table_name);
		 $this->db->where("core_request_id", $core_request_id);

		 return $this->db->count_all_results() > 0;
	 }

	 function count_records( $customer_id="", $status_id="") {
		 $this->db->from($this->table_name);
		 $this->db->join('core_requests', 'supplier_requests.core_request_id = core_requests.id');
		 $this->db->join('customers', 'core_requests.customer_id = customers.id');

		 if($customer_id) {
			 $this->db->where("core_requests.customer_id", $customer_id);
		 }
		 if($status_id) {
			 $this->db->where("supplier_requests.status_id", $status_id);
		 }
		 return $this->db->count_all_results();
	 }


	 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $customer_id ="", $status_id="") {
		 $this->db->from($this->table_name);
		 $this->db->select('supplier_requests.id,supplier_requests.core_request_id, supplier_requests.content,
		 supplier_requests.created, supplier_requests.modified, supplier_requests.status_id,supplier_requests.price,
		 supplier_requests.courier,supplier_requests.tracking_number,supplier_requests.supplier_id, supplier_requests.status_id, supplier_requests.to_name,
		 supplier_requests.to_email, core_requests.make, core_requests.model,
		 core_requests.customer_id, core_requests.chassis_number,core_requests.file_name,
		 core_requests.from_name, core_requests.from_email, core_requests.reply_to_name,
		 core_requests.reply_to_email, core_requests.job_number,  core_requests.part_number,
		 core_requests.subject, core_requests.part_description, core_requests.quantity, core_requests.note,
		 customers.first_name, customers.last_name,customers.company
		 ');
		 $this->db->join('core_requests', 'supplier_requests.core_request_id = core_requests.id');
		 $this->db->join('customers', 'core_requests.customer_id = customers.id');

		 if($customer_id) {
			 $this->db->where("core_requests.customer_id", $customer_id);
		 }
		 if($status_id) {
			 $this->db->where("supplier_requests.status_id", $status_id);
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
/* End of file supplier_requests.php */
/* Location: ./application/models/supplier_requests.php */
