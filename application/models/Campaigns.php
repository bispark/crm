<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on February 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Campaigns extends CI_Model {


/*
	 const PENDING = 2;
	 const PROCESSING = 3;
	 const COMPLETED = 4;


	 const TYPE_GENERAL = 1;
	 const TYPE_WELCOME = 2;
	 const TYPE_ONE_ONE = 3;
	 const TYPE_LAPSED_CUSTOMER = 4;
	 const TYPE_FOLLOWUP = 5;
	 const TYPE_LAPSED_ENQUIRY = 6;
	 */





	 private $table_name = 'campaigns';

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
	 function get_by_pk($id,  $cols = array()) {
		 $this->db->where('id', $id);
		 if(!empty($cols)) {
			 $this->db->select(@implode(", ", $cols));
		 }


		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1)
		 return $query->row();
		 return NULL;
	 }

	 function get_status_id($id) {
		 $this->db->select("status_id");
		 $this->db->from($this->table_name);
		 $this->db->where("id", $id);
		 $this->db->limit(1);
		 $query = $this->db->get();
		 if ($query->num_rows() == 1) {
			 $row =  $query->row();
			 return $row->status_id;
		 }
		 return '';

	 }

	 function get_is_name_exists($name) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		 $this->db->where('LOWER(name)=', strtolower($name));
		 return $this->db->count_all_results() > 0;
	 }

	 function get_is_template_used($template_id) {
		 $this->db->from($this->table_name);
		 $this->db->limit(1);
		 $this->db->where('message_template_id', $template_id);
		 return $this->db->count_all_results() > 0;
	 }
	 function get_user_id ($id) {
		 $this->db->select('user_id');
		 $this->db->where('id', $id);
		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->user_id;
		 }

		 return false;
	 }


	 function get_type_id ($id) {
		 $this->db->select('type_id');
		 $this->db->where('id', $id);
		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->type_id;
		 }

		 return false;
	 }


	 function get_one_one_campaign_id ($user_id, $from_email) {
		 $this->db->select('id');
		 $this->db->where('user_id', $user_id);
		 $this->db->where('from_email', $from_email);
		 $this->db->where('type_id', CAMPAIGN_TYPE_ONE_ONE);
		 $this->db->limit(1);
		 $query = $this->db->get($this->table_name);
		 if ($query->num_rows() == 1) {
			 return $query->row()->id;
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

	 function list_scheduled_campaign_ids_by_date($ymd) {
		 $this->db->from($this->table_name);
		 $this->db->select('id');
		 $this->db->where('DATE(schedule_date)', $ymd);
		 $this->db->where('status_id', MESSAGE_STATUS_PENDING);
		 $query = $this->db->get();

		 $records = array ();
		 foreach ($query->result() as $row) {
			 $records[] = $row->id;
		 }

		 $query->free_result();
		 return $records;
	 }



	 function count_records( $type_ids = array()) {
		 $this->db->from($this->table_name);
		 if(!empty( $type_ids )) {
			 $this->db->where_in('type_id', $type_ids);
		 }


		 return $this->db->count_all_results();
	 }


	 function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $type_ids = array()) {
		 $this->db->from($this->table_name);


		 $this->db->select('campaigns.*, users.first_name, users.last_name, message_templates.name as template_name');
		 $this->db->join('users', 'campaigns.user_id = users.id');
		 $this->db->join('message_templates', 'campaigns.message_template_id = message_templates.id');

		 if(!empty( $type_ids )) {
			 $this->db->where_in('campaigns.type_id', $type_ids);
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
/* End of file campaigns.php */
/* Location: ./application/models/campaigns.php */
