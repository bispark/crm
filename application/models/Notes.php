<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on May 30, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Notes extends CI_Model {

	 const TYPE_NONE = 0;

	 const TYPE_CAMPAIGN = 1;

	 private $table_name = 'notes';

	 private $ci;

	 function __construct() {
		 parent :: __construct();

		 $this->ci = & get_instance();
		 $this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	 }
	 function create($data)
	 {
		 if(!isset($data['created'])) {
			 $data['created'] = date('Y-m-d H:i:s');
		 }



		 if ($this->db->insert($this->table_name, $data)) {
			 return $this->db->insert_id();
		 }
		 return NULL;
	 }
	 function get_by_pk($id) {
		 $this->db->where('id', $id);
		 $this->db->select("notes.*");
		 $this->db->select("UNIX_TIMESTAMP(modified) AS note_modified_unix_ts", FALSE);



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

	 function get_latest_ts($customer_id) {
		 $this->db->select("UNIX_TIMESTAMP(modified) as modified");
		 $this->db->from($this->table_name);
		 $this->db->where("customer_id", $customer_id);
		 $this->db->where('note_type <>', Notes::TYPE_CAMPAIGN);
		 $this->db->order_by("modified", "desc");
		 $this->db->limit(1);
		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 $row =  $query->row();
			 return $row->modified;
		 }
		 return 0;

	 }
	 function count_by_ts($ts_from, $ts_to="", $note_types=array(),  $callback_required_only=false) {
		 $this->db->from($this->table_name);
		 if(!empty($note_types)) {
			 $this->db->where_in('note_type', $note_types);
		 }
		 if($callback_required_only) {
			  $this->db->where('callback_required', VALUE_YES);
		 }


		 $this->db->where('UNIX_TIMESTAMP(created) >=', $ts_from);
		 if($ts_to) {
			 $this->db->where('UNIX_TIMESTAMP(created)  <=', $ts_to);
		 }


		 return $this->db->count_all_results();

	 }

	 function list_notes_matching_text($pattern) {
		 $this->db->from($this->table_name);
		 $this->db->select("id, text");

		 $this->db->like("text", $pattern);
		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row;
		 }

		 $query->free_result();
		 return $records;
	 }

	 function list_note_stats_by_date($offset = 0, $per_page = '', $sort_col = 'note_date', $sort_order = 'desc',  $note_types=array(), $callback_required_only=false) {
		 $this->db->from($this->table_name);
		 $this->db->select("DATE(created) as note_date,  count(*) as note_count");
		 $this->db->group_by("note_date");
		 if($callback_required_only) {
			  $this->db->where('callback_required', VALUE_YES);
		 }
		 if(!empty($note_types)) {
			 $this->db->where_in('note_type', $note_types);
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
	 function count_note_stats_by_date($note_types=array(), $callback_required_only=false) {
		 $this->db->from($this->table_name);
		 $this->db->select("DATE(created) as note_date");

		 $this->db->group_by("note_date");
		 if($callback_required_only) {
			  $this->db->where('callback_required', VALUE_YES);
		 }
		 if(!empty($note_types)) {
			 $this->db->where_in('note_type', $note_types);
		 }


		return $this->db->count_all_results();
	 }
/*
	 function get_latest_call_ts ($customer_id) {
		 $this->db->from($this->table_name);
		 $this->db->select("max(welcome_call_ts) as max_welcome_call_ts, max(lapsed_call_ts) as max_lapsed_call_ts, max(marketing_call_ts) as max_marketing_call_ts, max(cloudtalk_call_ts) as max_cloudtalk_call_ts");
		 $this->db->where("customer_id", $customer_id);
		 $this->db->limit(1);
		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 return $query->row();
		 }
		 return 0;
	 }

	 function count_calls_since_ts($customer_id,  $ts=0) {
		 $this->db->from($this->table_name);
		 $this->db->where('customer_id', $customer_id);
		 if($ts > 0) {
			 $this->db->where(" (welcome_call_ts >= $ts) OR (lapsed_call_ts >= $ts) OR (marketing_call_ts >= $ts) OR (cloudtalk_call_ts >= $ts)");
		 }



		 return $this->db->count_all_results();
	 } */

	 function list_pending_call_notes( $offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc',  $customer_id="", $callback_type_col="") {
		 $this->db->from($this->table_name);
		 $this->db->select('notes.*, users.first_name, users.last_name, users.avatar, customers.first_name as customer_first_name, customers.last_name as customer_last_name, customers.company as customer_company, customers.account_type as customer_account_type, customers.total_spend as customer_total_spend');
		 $this->db->join('users', 'notes.user_id = users.id');
		 $this->db->join('customers', 'notes.customer_id = customers.id');
		 if($callback_type_col) {
			 $this->db->where("notes.$callback_type_col", VALUE_YES);
		 }




	 if($customer_id) {
		 $this->db->where("notes.customer_id", $customer_id);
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





 function count_records($callback_required="", $customer_id="", $criteria="") {
	 $this->db->from($this->table_name);
	 if($callback_required) {
		 $this->db->where("notes.callback_required", $callback_required);
	 }
	 if($customer_id) {
		 $this->db->where("notes.customer_id", $customer_id);
	 }
	 if($criteria) {
		 $this->db->where($criteria);
	 }


	 return $this->db->count_all_results();
 }



 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $callback_required="", $customer_id="", $criteria="") {
	 $this->db->from($this->table_name);
	 $this->db->select('notes.*, users.first_name, users.last_name, users.avatar, customers.id as customer_id,  customers.email as customer_email, customers.first_name as customer_first_name, customers.last_name as customer_last_name, customers.company as customer_company, customers.phone as customer_phone, customers.phone2 as customer_phone2, customers.account_type as customer_account_type, customers.total_spend as customer_total_spend');
	 $this->db->select("UNIX_TIMESTAMP(notes.modified) AS note_modified_unix_ts", FALSE);

	 $this->db->join('users', 'notes.user_id = users.id');
	 $this->db->join('customers', 'notes.customer_id = customers.id');
	 if($callback_required) {
		 $this->db->where("notes.callback_required", $callback_required);
	 }
	 if($customer_id) {
		 $this->db->where("notes.customer_id", $customer_id);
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

 function TMP_list_campaign_type_notes() {
	 $this->db->from($this->table_name);
	 $this->db->where('note_type', self::TYPE_CAMPAIGN);




	 $query = $this->db->get();

	 $records = array ();
	 foreach ($query->result() as $row) {
		 $records[] = $row;
	 }

	 $query->free_result();
	 return $records;
 }


}
/* End of file notes.php */
/* Location: ./application/models/notes.php */
