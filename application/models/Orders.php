<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');

/*
* Created on June 18, 2023
*
* Bispark Software Services
* www.bispark.com
*/

class Orders extends CI_Model {

	const JOB_LOCATION_NONE = 1;
	const JOB_LOCATION_UPSTAIRS = 2;
	const JOB_LOCATION_DOWNSTAIRS = 3;

	private $table_name = 'orders';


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

	function increase_label_count($id) {
		$this->db->where('id', $id);
		$this->db->set('n_labels_generated', "n_labels_generated+1", FALSE);
		$this->db->update($this->table_name);
		return 0;
	}


	function get_latest_api_ts() {
		$this->db->select("max(api_ts) as max_api_ts");
		$this->db->from($this->table_name);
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
	function get_minimum_api_ts () {
		$this->db->select("min(api_ts) as min_api_ts");
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row->min_api_ts))  {
				return $row->min_api_ts;
			}
		}
		return 0;
	}

	function get_latest_closed_order($customer_id, $cols=array()) {
		if(!empty($cols)) {
			$this->db->select(@implode(', ', $cols));
		}

		$this->db->from($this->table_name);
		$this->db->where("customer_id", $customer_id);
		$this->db->where("is_closed", VALUE_YES);
		//$this->db->order_by("api_ts", "desc");
		//30.04.2024
		$this->db->order_by("closed_ts", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return NULL;
	}

	function get_latest_closed_order_service_type($customer_id) {
		$this->db->select("service_type");
		$this->db->from($this->table_name);
		$this->db->where("customer_id", $customer_id);
		$this->db->where("is_closed", VALUE_YES);
		//$this->db->order_by("api_ts", "desc");
		//30.04.2024
		$this->db->order_by("closed_ts", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->service_type;
		}
		return '';
	}


	function get_latest_order_closed_ts($customer_id) {
		//$this->db->select("api_ts");
		$this->db->select("closed_ts");
		$this->db->from($this->table_name);
		$this->db->where("customer_id", $customer_id);
		$this->db->where("is_closed", VALUE_YES);
		//	$this->db->order_by("api_ts", "desc");
		//30.04.2024
		$this->db->order_by("closed_ts", "desc");
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->closed_ts;
		}
		return 0;
	}
	function get_customer_id($order_id) {
		$this->db->from($this->table_name);
		$this->db->select('customer_id');

		$this->db->where("id", $order_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->customer_id;
		}
		return false;
	}

	function get_internal_reference($order_id) {
		$this->db->from($this->table_name);
		$this->db->select('internal_reference');

		$this->db->where("id", $order_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->internal_reference;
		}
		return '';
	}

	function get_order_closed_ts($order_id) {
		$this->db->from($this->table_name);
		$this->db->select('closed_ts');

		$this->db->where("id", $order_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->closed_ts;
		}
		return 0;
	}

	function get_customer_details($order_id) {
		$this->db->from($this->table_name);
		$this->db->select('orders.customer_id, customers.company,  customers.first_name, customers.last_name');

		$this->db->join('customers', 'orders.customer_id = customers.id');

		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return false;
	}
	function get_is_collection_arranged($order_id) {
		$this->db->from($this->table_name);
		$this->db->select('collection_arranged');

		$this->db->where("id", $order_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->collection_arranged == VALUE_YES;
		}
		return false;
	}


	function get_order_ids($customer_id) {
		$this->db->from($this->table_name);
		$this->db->select('id');

		$this->db->where("customer_id", $customer_id);


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;

	}


	function get_is_id_exists($order_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $order_id);
		return $this->db->count_all_results() > 0;
	}
	/*function get_is_order_open($order_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $order_id);
		$this->db->where("is_closed", VALUE_NO);
		return $this->db->count_all_results() > 0;
	}*/

	function get_has_multiple_technicians($order_id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $order_id);
		$this->db->where("engineer_id <>", 0);
		$this->db->where("engineer2_id <>", 0);
		return $this->db->count_all_results() > 0;
	}

	function get_status_name ($order_id) {
		$this->db->from($this->table_name);
		$this->db->select('status_name');

		$this->db->where("id", $order_id);

		$this->db->limit(1);

		$status_name = "";
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$status_name =  $query->row()->status_name;
		}

		return $status_name;
	}

	function get_agent_order_stats( $ts_from = "", $ts_to = "") {
		$this->db->select('orders.ordered_by_user_id as user_id,  count(orders.id) as order_count');
		$this->db->from($this->table_name);
		//$this->db->join('users', 'call_plus_forms.user_id = users.id');
		if($ts_from) {
			$this->db->where('orders.order_ts >=', $ts_from);
		}
		if($ts_to) {
			$this->db->where('orders.order_ts <=', $ts_to);
		}
		$this->db->where("orders.ordered_by_user_id <>", 0);
		$this->db->where("orders.is_draft <>", VALUE_YES);

		$this->db->group_by("orders.ordered_by_user_id");
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}


	function count_open_customer_orders_from_ts($customer_id, $ts_from) {
		$this->db->from($this->table_name);
		$this->db->where("customer_id", $customer_id);
		$this->db->where("order_ts >=", $ts_from);



		$this->db->where("is_closed <>", VALUE_YES);
		$this->db->where("is_draft <>", VALUE_YES);

		return $this->db->count_all_results();
	}


	function count_open($customer_id="") {
		$this->db->from($this->table_name);
		if($customer_id) {
			$this->db->where("customer_id", $customer_id);
		}

		$this->db->where("is_closed <>", VALUE_YES);
		$this->db->where("is_draft <>", VALUE_YES);

		return $this->db->count_all_results();
	}

	function get_latest_engineer_completed_order_id($engineer_id) {
		$this->db->from($this->table_name);
		$this->db->select('id');
		$this->db->where(" (engineer_id = '$engineer_id' OR engineer2_id = '$engineer_id') ");
		$this->db->where("job_completion_ts >", 0);

		$this->db->order_by("job_completion_ts", 'desc');
		$this->db->limit(1);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->id;
		}
		return NULL;
	}

	function count_engineer_inprogress_order_ids($engineer_id) {
		$this->db->from($this->table_name);
		$criteria_1 = "orders.engineer_id = '".$engineer_id."' AND orders.engineer_inprogress = '".VALUE_YES."' ";
		$criteria_2 = "orders.engineer2_id = '".$engineer_id."' AND orders.engineer2_inprogress = '".VALUE_YES."' ";
		$this->db->where("( ($criteria_1) OR ($criteria_2) ) ");

		$this->db->where('orders.job_completion_ts' , 0);
		$this->db->where("orders.is_closed <>", VALUE_YES);
		$this->db->where("orders.is_draft <>", VALUE_YES);

		return $this->db->count_all_results();
	}

	function count_engineer_incomplete_order_ids($engineer_id) {
		$this->db->from($this->table_name);
		$this->db->where(" (orders.engineer_id = '$engineer_id' OR orders.engineer2_id = '$engineer_id') ");

		$this->db->where('orders.job_completion_ts' , 0);
		$this->db->where("orders.is_closed <>", VALUE_YES);
		$this->db->where("orders.is_draft <>", VALUE_YES);

		return $this->db->count_all_results();

	}

	function count_order_ids_engineer_completed($engineer_id, $ts_from="", $ts_to="") {

		$this->db->from($this->table_name);
		$this->db->where(" (engineer_id = '$engineer_id' OR engineer2_id = '$engineer_id') ");
		if($ts_from) {
			$this->db->where("job_completion_ts >=", $ts_from);
		}

		if($ts_to) {
			$this->db->where("job_completion_ts <", $ts_to);
		}


		return $this->db->count_all_results();
	}



	function list_order_ids_engineer_completed($engineer_id, $ts_from="", $ts_to="") {

		$this->db->from($this->table_name);
		$this->db->select('id');
		//$this->db->where("engineer_id", $engineer_id);
		$this->db->where(" (engineer_id = '$engineer_id' OR engineer2_id = '$engineer_id') ");
		if($ts_from) {
			$this->db->where("job_completion_ts >=", $ts_from);
		}

		if($ts_to) {
			$this->db->where("job_completion_ts <", $ts_to);
		}


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;

	}


	function list_engineer_order_ids($engineer_id, $ts_from, $ts_to,  $status_names = array()) {
		$this->db->select("id");
		$this->db->from($this->table_name);

		//$this->db->where('orders.engineer_id' , $engineer_id);
		$this->db->where(" (orders.engineer_id = '$engineer_id' OR orders.engineer2_id = '$engineer_id') ");

		$this->db->where('orders.job_completion_ts >=' , $ts_from);
		$this->db->where('orders.job_completion_ts <' , $ts_to);
		if(!empty($status_names)) {
			$this->db->where_in("orders.status_name", $status_names);
		}

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;

	}


	function list_engineer_ids_by_status_and_job_completion_date ($ts_from, $ts_to,  $status_names = array()) {
		$this->db->select("orders.engineer_id, orders.engineer2_id");
		$this->db->from($this->table_name);


		$this->db->where('orders.job_completion_ts >=' , $ts_from);
		$this->db->where('orders.job_completion_ts <' , $ts_to);
		if(!empty($status_names)) {
			$this->db->where_in("orders.status_name", $status_names);
		}

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}


	function count_warranties_by_engineer_id($engineer_id, $ts_from="", $ts_to="") {
		$this->db->from($this->table_name);
		//$this->db->where("warranty_reference_1 >", 0);
		//	$this->db->or_where("warranty_reference_2 >", 0);

		$this->db->where(" (warranty_reference_1 > 0 OR warranty_reference_2 > 0) ");
		$this->db->where("engineer_id", $engineer_id);

		if($ts_from) {
			$this->db->where("job_completion_ts >=", $ts_from);
		}

		if($ts_to) {
			$this->db->where("job_completion_ts <", $ts_to);
		}

		return $this->db->count_all_results();
	}


	function count_warranties_by_order_ids($order_ids) {
		$this->db->from($this->table_name);
		$this->db->where_in("warranty_reference_1", $order_ids);
		$this->db->or_where_in("warranty_reference_2", $order_ids);

		return $this->db->count_all_results();
	}




	function list_incomplete_orders_with_details($ts_from, $ts_to,  $sort_col="orders.created", $sort_order="desc", $status_names = array(), $engineer_ids = array()) {
		$this->db->from($this->table_name);
		$this->db->select('orders.id, orders.engineer_inprogress, orders.engineer2_inprogress, orders.status_name,  orders.engineer2_id, users.first_name as engineer_first_name, users.last_name as engineer_last_name,  customers.id as customer_id, customers.company,  customers.first_name as customer_first_name, customers.last_name as customer_last_name, orders.status_name, orders.inside_ts');

		$this->db->join('customers', 'orders.customer_id = customers.id');
		$this->db->join('users', 'orders.engineer_id = users.id', 'left');
		$this->db->where("orders.job_completion_ts", 0);
		$this->db->where("orders.is_closed <>", VALUE_YES);
		$this->db->where("orders.is_draft <>", VALUE_YES);
		//changed to inside_ts on 11/09/2026
		//$this->db->where("orders.order_ts >=", $ts_from);
		//	$this->db->where("orders.order_ts <", $ts_to);

		$this->db->where("orders.inside_ts >=", $ts_from);
		$this->db->where("orders.inside_ts <", $ts_to);
		if(!empty($status_names)) {
			$this->db->where_in("orders.status_name", $status_names);
		}
		if(!empty($engineer_ids)) {
			$engineer_ids_str = "('".@implode("','",$engineer_ids )."')";
			$this->db->where(" (orders.engineer_id in $engineer_ids_str OR orders.engineer2_id in $engineer_ids_str) ");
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



	//////////////

	function count_customers_by_closed_ts($ts_from, $ts_to ="") {
		$this->db->from($this->table_name);
		$this->db->select('count(distinct customer_id ) as customer_count');
		$this->db->where("is_closed", VALUE_YES);
		$this->db->where("is_draft <>", VALUE_YES);
		$this->db->where('closed_ts >=', $ts_from);
		if($ts_to) {
			$this->db->where('closed_ts <=', $ts_to);
		}

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->customer_count;
		}
		return 0;


	}

	function list_weekly_customer_stats($offset = 0, $per_page = '', $sort_col = 'year_week', $sort_order = 'desc') {
		$this->db->from($this->table_name);
		$this->db->select('YEARWEEK(FROM_UNIXTIME(closed_ts), 1) as year_week,  count(distinct customer_id ) as customer_count');
		$this->db->group_by("year_week");
		$this->db->where("is_draft <>", VALUE_YES);
		$this->db->where("is_closed", VALUE_YES);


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
	function count_weekly_customer_stats() {
		$this->db->from($this->table_name);
		$this->db->select('YEARWEEK(FROM_UNIXTIME(closed_ts), 1) as year_week');
		$this->db->group_by("year_week");
		$this->db->where("is_draft <>", VALUE_YES);
		$this->db->where("is_closed", VALUE_YES);


		return $this->db->count_all_results();
	}


	function count_closed($customer_id, $reg_number="") {
		$this->db->from($this->table_name);
		$this->db->where("customer_id", $customer_id);
		$this->db->where("is_closed", VALUE_YES);
		$this->db->where("is_draft <>", VALUE_YES);
		if($reg_number) {
			$this->db->where("reg_number", $reg_number);
		}

		return $this->db->count_all_results();
	}

	function list_completed_order_ids() {
		$this->db->select("id");
		$this->db->from($this->table_name);
		$this->db->where("is_closed", VALUE_YES);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;
	}

	function list_engineer_current_order_ids($user_id) {
		$this->db->from($this->table_name);
		$this->db->select('id');
		$this->db->where("is_closed <>", VALUE_YES);
		$this->db->where("is_draft <>", VALUE_YES);

		$this->db->group_start();
		$this->db->where("engineer_id", $user_id);
		$this->db->or_where("engineer2_id", $user_id);
		$this->db->group_end();



		$this->db->order_by("api_ts", "desc");
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;

	}

	function list_open_orders_pending_assignment($cols=array()) {
		$this->db->from($this->table_name);
		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}


		$this->db->where("is_closed <>", VALUE_YES);
		$this->db->where("is_draft <>", VALUE_YES);
		$this->db->where("engineer_id", 0);
		$this->db->where("engineer2_id", 0);


		$this->db->order_by("api_ts", "desc");
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;

	}

	function list_open_order_ids($customer_id='', $status_names = array(), $criteria="") {
		$this->db->from($this->table_name);
		$this->db->select('id');
		$this->db->where("is_closed <>", VALUE_YES);
		$this->db->where("is_draft <>", VALUE_YES);
		if($customer_id) {
			$this->db->where("customer_id", $customer_id);
		}
		if(!empty($status_names)) {

			$this->db->where_in("orders.status_name", $status_names);
		}
		if($criteria) {
			$this->db->where($criteria);
		}

		$this->db->order_by("api_ts", "desc");
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->id;
		}

		$query->free_result();
		return $records;

	}
	function list_service_types($customer_id) {
		$this->db->from($this->table_name);
		$this->db->select('service_type');
		$this->db->where("is_closed", VALUE_YES);
		$this->db->where("customer_id", $customer_id);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->service_type;
		}

		$query->free_result();
		return $records;
	}



	function list_closed_dates_and_service_types($customer_id) {
		$this->db->from($this->table_name);
		//	$this->db->select('id, api_ts, service_type, total_price');
		//30.04.2024
		$this->db->select('id, closed_ts, service_type, total_price');
		$this->db->where("is_closed", VALUE_YES);
		$this->db->where("customer_id", $customer_id);



		$this->db->where_in("service_type", array('','Repair', 'New',  'BER / U/S', 'Outright',"Warranty", "No Fault Found", "Warranty - Accepted", "Warranty - Rejected", 'Exchange','Inspection Charge', "Credited"));
		//$this->db->order_by("api_ts", "desc");
		//30.04.2024
		$this->db->order_by("closed_ts", "desc");
		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}

	function list_oldest_closed_order_customer_ids( $closed_date_before_ts='', $message_status_array=array(), $welcome_stage_zero_customers_only=false){
		$this->db->from($this->table_name);
		$this->db->select('orders.customer_id');
		$this->db->group_by('orders.customer_id');
		$this->db->join('customers', 'orders.customer_id = customers.id');

		$this->db->where("orders.is_closed", VALUE_YES);
		if($closed_date_before_ts) {
			//$this->db->where("orders.api_ts <", $closed_date_before_ts);
			//30.04.2024
			$this->db->where("orders.closed_ts <", $closed_date_before_ts);
		}
		if(!empty($message_status_array)) {
			$this->db->where_in("customers.welcome_email_status", $message_status_array);
			$this->db->where_in("customers.welcome_mms_status", $message_status_array);
		}

		if($welcome_stage_zero_customers_only) {
			$this->db->where("customers.welcome_stage", Customers::WELCOME_STAGE_0);
		}




		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->customer_id;
		}

		$query->free_result();
		return $records;
	}


	//first order
	function list_oldest_closed_orders($offset = 0, $per_page = '', $sort_col = 'min_closed_ts', $sort_order = 'desc', $closed_date_before_ts='', $email_status_array=array()){
		$this->db->from($this->table_name);

		//30.04.2024
		$this->db->select('min(orders.closed_ts) as min_closed_ts, orders.customer_id,  customers.company as customer_company, customers.first_name as customer_first_name,
		customers.last_name as customer_last_name, customers.customer_type as customer_type, customers.account_type as customer_account_type, customers.email as customer_email,
		customers.billing_country as customer_billing_country,  customers.shipping_country as customer_shipping_country, customers.welcome_email_status as customer_welcome_email_status');



		$this->db->group_by('orders.customer_id');
		$this->db->join('customers', 'orders.customer_id = customers.id');

		$this->db->where("orders.is_closed", VALUE_YES);
		if($closed_date_before_ts) {
			//$this->db->where("orders.api_ts <", $closed_date_before_ts);
			//30.04.2024
			$this->db->where("orders.closed_ts <", $closed_date_before_ts);
		}
		if(!empty($email_status_array)) {
			$this->db->where_in("customers.welcome_email_status", $email_status_array);
		}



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

	function count_oldest_closed_orders($closed_date_before_ts='', $email_status_array=array()) {
		$this->db->from($this->table_name);
		//$this->db->select('min(orders.api_ts) as min_api_ts');
		//30.04.2024
		$this->db->select('min(orders.closed_ts) as min_closed_ts');

		$this->db->join('customers', 'orders.customer_id = customers.id');
		$this->db->group_by('orders.customer_id');

		$this->db->where("orders.is_closed", VALUE_YES);
		if($closed_date_before_ts) {
			//$this->db->where("orders.api_ts <", $closed_date_before_ts);
			//30.04.2024
			$this->db->where("orders.closed_ts <", $closed_date_before_ts);
		}
		if(!empty($email_status_array)) {
			$this->db->where_in("customers.welcome_email_status", $email_status_array);
		}

		return $this->db->count_all_results();

	}



	//latest order
	function list_latest_closed_orders($offset = 0, $per_page = '', $sort_col = 'max_closed_ts', $sort_order = 'desc') {
		$this->db->from($this->table_name);
		//$this->db->select('max(orders.api_ts) as max_api_ts, orders.customer_id, customers.company as customer_company, customers.account_type as customer_account_type, customers.total_spend as customer_total_spend');
		//30.04.2024
		$this->db->select('max(orders.closed_ts) as max_closed_ts, orders.customer_id, customers.company as customer_company, customers.account_type as customer_account_type, customers.total_spend as customer_total_spend');


		$this->db->group_by('orders.customer_id');
		$this->db->join('customers', 'orders.customer_id = customers.id');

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

	function count_latest_closed_orders() {
		$this->db->from($this->table_name);
		//$this->db->select('max(orders.api_ts) as max_api_ts');
		//30.04.2024
		$this->db->select('max(orders.closed_ts) as max_closed_ts');

		$this->db->group_by('orders.customer_id');

		$this->db->where("orders.is_closed", VALUE_YES);

		return $this->db->count_all_results();

	}


	function get_tracking_tag_count_assoc ($status_ids) {
		$this->db->from($this->table_name);
		$this->db->select('trackings.tag as tracking_tag, count(trackings.tag) as count');
		$this->db->join('shipments', 'orders.id = shipments.order_id');
		$this->db->join('trackings', 'shipments.tracking_number = trackings.tracking_number');
		if(!empty($status_ids)) {
			$this->db->where_in("orders.status_id",$status_ids);
		}

		//added on 22.09.2026
		$this->db->where("shipments.is_excluded", VALUE_NO);

		$this->db->group_by("trackings.tag");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[$row->tracking_tag] = $row->count;
		}

		$query->free_result();
		return $records;

	}


	function get_status_name_count_assoc ($status_ids) {
		$this->db->from($this->table_name);
		$this->db->select('orders.status_name, count(orders.status_name) as count');
		$this->db->join('shipments', 'orders.id = shipments.order_id');
		if(!empty($status_ids)) {
			$this->db->where_in("orders.status_id",$status_ids);
		}
		//added on 22.09.2026
		$this->db->where("shipments.is_excluded", VALUE_NO);

		$this->db->group_by("orders.status_name");



		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[$row->status_name] = $row->count;
		}

		$query->free_result();
		return $records;

	}

	function get_internal_references ($status_ids) {
		$this->db->from($this->table_name);
		$this->db->join('shipments', 'orders.id = shipments.order_id', 'left');

		$this->db->where("shipments.is_excluded", VALUE_NO);
		$this->db->select('distinct(orders.internal_reference)');

		if(!empty($status_ids)) {
			$this->db->where_in("orders.status_id",$status_ids);
		}

		$this->db->order_by('orders.internal_reference', 'asc');

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->internal_reference;
		}

		$query->free_result();
		return $records;

	}




	function count_by_status_id($status_ids) {
		$this->db->from($this->table_name);
		$this->db->where_in("status_id", $status_ids);

		return $this->db->count_all_results();
	}

	function count_by_status_names($status_names) {
		$this->db->from($this->table_name);
		if(!empty($status_names)) {
			$this->db->where_in("status_name", $status_names);
			$this->db->where("is_closed <>", VALUE_YES);
			$this->db->where("is_draft <>", VALUE_YES);
		}

		return $this->db->count_all_results();
	}

	function _get_search_criteria ($search_text_arg) {
		$search_text = $this->db->escape_like_str($search_text_arg);
		return " ((customers.company like '%$search_text%') or " .
		"(shipments.tracking_number like '%$search_text%') or " .
		//	"(orders.internal_reference like '%$search_text%') or " .

		"(CAST(orders.id as CHAR) like '%$search_text%'))";
	}



	function count_collection_trackings($status_ids=array(), $filter_tracking_tag="",  $filter_status_names = array(), $filter_internal_reference = "", $filter_search_text = "") {
		$this->db->from($this->table_name);
		$this->db->join('shipments', 'orders.id = shipments.order_id', 'left');
		$this->db->join('trackings', 'shipments.tracking_number = trackings.tracking_number',  'left');
		$this->db->join('customers', 'orders.customer_id = customers.id');

		$this->db->where("shipments.is_excluded", VALUE_NO);

		if($filter_search_text) {
			$this->db->where(	$this->_get_search_criteria($filter_search_text), NULL, false);
		}

		if(!empty($status_ids)) {
			$this->db->where_in("orders.status_id",$status_ids);
		}
		if($filter_tracking_tag) {
			$this->db->where("trackings.tag",$filter_tracking_tag);
		}
		if(!empty($filter_status_names)) {
			$this->db->where_in("orders.status_name",$filter_status_names);
		}
		if($filter_internal_reference) {
			$this->db->where("orders.internal_reference",$filter_internal_reference);
		}



		return $this->db->count_all_results();

	}

	function list_collection_trackings($offset = 0, $per_page = '', $sort_col = 'trackings.api_ts', $sort_order = 'desc', $status_ids=array(), $filter_tracking_tag="",  $filter_status_names = array(), $filter_internal_reference = "", $filter_search_text = "") {
		$this->db->from($this->table_name);
		$this->db->select('orders.id as order_id, orders.status_name as order_status_name,  orders.collection_arranged, orders.status_id as order_status_id, orders.internal_reference as order_internal_reference,
		shipments.tracking_number as shipment_tracking_number,
		trackings.tag as tracking_tag, trackings.api_ts as tracking_api_ts,
		customers.id as customer_id, customers.first_name, customers.last_name, customers.company,

		customers.shipping_address1 ,customers.shipping_address2,customers.shipping_address3,
		customers.shipping_city,customers.shipping_state,customers.shipping_zip,customers.shipping_country,
		customers.email_reference_90
		');


		$this->db->join('shipments', 'orders.id = shipments.order_id', 'left');
		$this->db->join('trackings', 'shipments.tracking_number = trackings.tracking_number', 'left');
		$this->db->join('customers', 'orders.customer_id = customers.id');

		$this->db->where("shipments.is_excluded", VALUE_NO);

		if($filter_search_text) {
			$this->db->where(	$this->_get_search_criteria($filter_search_text), NULL, false);
		}

		if(!empty($status_ids)) {
			$this->db->where_in("orders.status_id",$status_ids);
		}

		if($filter_tracking_tag) {
			$this->db->where("trackings.tag",$filter_tracking_tag);
		}

		if(!empty($filter_status_names)) {
			$this->db->where_in("orders.status_name",$filter_status_names);
		}
		if($filter_internal_reference) {
			$this->db->where("orders.internal_reference",$filter_internal_reference);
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

	function count_by_warranty_reference ($ts_from, $ts_to, $has_warranty_reference = false, $only_open_orders = false) {
		$this->db->from($this->table_name);
		$this->db->where('inside_ts >=' , $ts_from);
		$this->db->where('inside_ts <' , $ts_to);
		if($has_warranty_reference) {
			$this->db->where(" (warranty_reference_1 > 0 OR warranty_reference_2 > 0) ");
		}
		if($only_open_orders) {
			$this->db->where("orders.is_closed <>", VALUE_YES);
			$this->db->where("orders.is_draft <>", VALUE_YES);
		}

		return $this->db->count_all_results();

	}

	function count_completed_orders($ts_from, $ts_to) {
		$this->db->from($this->table_name);
		$this->db->where('job_completion_ts >=' , $ts_from);
		$this->db->where('job_completion_ts <' , $ts_to);

		return $this->db->count_all_results();
	}


	function get_latest_closed_order_by_customer_id_part_number($customer_id, $part_number) {
		$this->db->from($this->table_name);
		$this->db->select('orders.id');
		$this->db->join('items', 'orders.id = items.order_id', 'left');
		$this->db->where('orders.customer_id', $customer_id);
		$this->db->where('upper(items.part_number)', strtoupper($part_number));
		$this->db->where("orders.is_closed", VALUE_YES);
		$this->db->order_by('closed_ts', 'desc');

		$this->db->limit(1);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return  $query->row();
		}
		return  NULL;
	}

	function get_job_location_by_part_numbers($part_numbers, $exclude_name_patterns) {
		$this->db->from($this->table_name);
		$this->db->select('orders.job_location');
		$this->db->join('items', 'orders.id = items.order_id', 'left');
		$this->db->where('orders.job_location <> ', Orders::JOB_LOCATION_NONE);
		$this->db->where_in('items.part_number', $part_numbers);

		if(!empty($exclude_name_patterns)) {
			foreach ($exclude_name_patterns as $exclude_name_pattern) {
				$this->db->not_like('lower(items.part_number)', $exclude_name_pattern);
				$this->db->not_like('lower(items.code)', $exclude_name_pattern);
				$this->db->not_like('lower(items.name)', $exclude_name_pattern);
			}
		}
		$this->db->limit(1);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row->job_location))  {
				return $row->job_location;
			}
		}
		return Orders::JOB_LOCATION_NONE;

	}
	/*
	function list_open_order_ids () {
	$this->db->from($this->table_name);
	$this->db->select("orders.id");
	$this->db->where("orders.is_closed <>", VALUE_YES);
	$this->db->where("orders.is_draft <>", VALUE_YES);
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
	$records[] = $row->id;
}


$query->free_result();
return $records;
} */


function count_open_orders_by_status($status_names = array(), $engineer_ids = array(), $customer_id="",  $job_location="", $order_ids=array()) {
	$this->db->from($this->table_name);
	$this->db->join('users', 'orders.engineer_id = users.id', 'left');
	$this->db->where("orders.is_closed <>", VALUE_YES);
	$this->db->where("orders.is_draft <>", VALUE_YES);
	//	$this->db->where("orders.job_completion_ts", 0);
	$this->db->where("(orders.job_completion_ts <= 0 OR orders.status_name='inspection' OR orders.status_name='Awaiting payment')");
	if(!empty($status_names)) {
		$this->db->where_in("orders.status_name", $status_names);
	}
	if($customer_id) {
		$this->db->where("orders.customer_id", $customer_id);
	}

	if(!empty($engineer_ids)) {
		$engineer_ids_str = "('".@implode("','",$engineer_ids )."')";
		$this->db->where(" (orders.engineer_id in $engineer_ids_str OR orders.engineer2_id in $engineer_ids_str) ");
	}

	if($job_location) {
		$this->db->where("orders.job_location", $job_location);
	}

	if(!empty($order_ids)) {
		$this->db->where_in("orders.id", $order_ids);
	}


	return $this->db->count_all_results();
}


function list_open_orders_by_status($offset = 0, $per_page = '', $sort_col = 'orders.created', $sort_order = 'desc', $status_names = array(), $engineer_ids = array(), $customer_id="", $job_location="", $order_ids=array()) {
	$this->db->from($this->table_name);
	$this->db->select("orders.id,  orders.job_location, orders.n_labels_generated, orders.engineer_inprogress, orders.job_assigned_ts, orders.engineer2_inprogress, orders.job_assigned2_ts, orders.engineer_id, orders.engineer2_id, orders.latest_fixably_note_ts, orders.warranty_reference_1, orders.warranty_reference_2, users.first_name, users.last_name, orders.inside_ts, orders.status_name, orders.service_type");


	$this->db->join('users', 'orders.engineer_id = users.id', 'left');
	$this->db->where("orders.is_closed <>", VALUE_YES);
	$this->db->where("orders.is_draft <>", VALUE_YES);
	//	$this->db->where("orders.job_completion_ts", 0);
	//26.01.2025 - if a job is inspection queue, job completion timestamp can be ignored
	//21.02.2025 - if a job is awaiting payment, job completion timestamp can be ignored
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

	if(!empty($order_ids)) {
		$this->db->where_in("orders.id", $order_ids);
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

function list_recent_closed_orders_for_customer($customer_id, $limit = 3, $cols=array()) {
	$this->db->from($this->table_name);
	if(!empty($cols)) {
		$this->db->select(@implode(", ", $cols));
	}


	$this->db->where('customer_id', $customer_id);
	$this->db->where("is_closed", VALUE_YES);


	$this->db->limit($limit);
	$this->db->order_by('closed_ts', 'desc');



	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;
}


function get_latest_engineer_completed_ts ($engineer_id) {
	$this->db->from($this->table_name);
	$this->db->select("max(job_completion_ts) as max_job_completion_ts");
	$this->db->where("engineer_id", $engineer_id);

	$this->db->limit(1);
	$query = $this->db->get();
	if ($query->num_rows() == 1) {
		$row =  $query->row();
		if(!is_null($row->max_job_completion_ts))  {
			return $row->max_job_completion_ts;
		}
	}
	return 0;
}


function list_engineer_ids_having_jobs_not_ended () {
	$this->db->from($this->table_name);
	$this->db->select("DISTINCT (engineer_id)");
	$this->db->like("status_name", 'progress');
	$this->db->where("engineer_inprogress", VALUE_YES);
	$this->db->where("orders.is_closed <>", VALUE_YES);
	$this->db->where("orders.is_draft <>", VALUE_YES);
	$this->db->where("orders.job_completion_ts", 0);


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->engineer_id;
	}
	$query->free_result();
	return $records;
}
function list_engineer2_ids_having_jobs_not_ended () {
	$this->db->from($this->table_name);
	$this->db->select("DISTINCT (engineer2_id)");
	$this->db->like("status_name", 'progress');
	$this->db->where("engineer2_inprogress", VALUE_YES);
	$this->db->where("orders.is_closed <>", VALUE_YES);
	$this->db->where("orders.is_draft <>", VALUE_YES);
	$this->db->where("orders.job_completion_ts", 0);



	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->engineer2_id;
	}
	$query->free_result();
	return $records;
}





function count_records($filter=array()) {
	$this->db->from($this->table_name);
	if(!empty($filter)) {
		foreach ($filter as $k=>$v) {
			$this->db->where($k, $v);
		}
	}

	return $this->db->count_all_results();
}

function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $filter=array(), $cols=array()) {
	$this->db->from($this->table_name);
	if(!empty($filter)) {
		foreach ($filter as $k=>$v) {
			$this->db->where($k, $v);
		}
	}


	if(!empty($cols)) {
		$this->db->select(@implode(", ", $cols));
	}
	//	$this->db->where("next_contact_date >", '1970-01-01');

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
/* End of file orders.php */
/* Location: ./application/models/orders.php */
