<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 28, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Repair_requests extends CI_Model {

	 const PENDING = 2;
	 const COMPLETED = 4;

	 const FORM_TYPE_NONE = 1;
	 const FORM_TYPE_ONLINE = 2;
	 const FORM_TYPE_OFFLINE = 3;
	 const FORM_TYPE_ALREADY_COMPLETED = 4;

	const INSURANCE_TYPE_NONE = 1;
	const INSURANCE_TYPE_500 = 2;
	const INSURANCE_TYPE_1000 = 3;

	const CAMPAIGN_MESSAGE_CUSTOM_KEY = 'repair_request_id';

	 private $table_name = 'repair_requests';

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

	 function get_by_order_id($order_id, $cols = array()) {
 		$this->db->where('order_id', $order_id);

 		if(!empty($cols)) {
 			$this->db->select(@implode(", ", $cols));
 		}

		$this->db->limit(1);

 		$query = $this->db->get($this->table_name);
 		if ($query->num_rows() == 1) {
				return $query->row();
		}

 		return NULL;
 	}
	function get_by_uid($uid, $cols = array()) {
	 $this->db->where('uid', $uid);

	 if(!empty($cols)) {
		 $this->db->select(@implode(", ", $cols));
	 }

	 $this->db->limit(1);

	 $query = $this->db->get($this->table_name);
	 if ($query->num_rows() == 1) {
			 return $query->row();
	 }

	 return NULL;
 }
 function get_is_uid_exists($uid) {
	 $this->db->from($this->table_name);
	 $this->db->limit(1);
	 $this->db->where("uid", $uid);
	 return $this->db->count_all_results() > 0;
 }

 function get_campaign_message_by_order_id($order_id) {
	 $this->db->from($this->table_name);
	 $this->db->select('campaign_messages.*');
	 $this->db->where("repair_requests.order_id", $order_id);
	 $this->db->join('campaign_messages', 'repair_requests.campaign_message_id = campaign_messages.id');
	 $this->db->limit(1);

	 $query = $this->db->get();
	 if ($query->num_rows() == 1) {
			 return $query->row();
	 }
	 return NULL;
 }
 function get_campaign_message_sent_ts($uid) {
	 $this->db->from($this->table_name);

	 $this->db->select('campaign_messages.sent_ts');
	 $this->db->where("repair_requests.uid", $uid);
	 $this->db->join('campaign_messages', 'repair_requests.campaign_message_id = campaign_messages.id');
	 $this->db->limit(1);

	 $query = $this->db->get();
	 if ($query->num_rows() == 1) {
			 return $query->row()->sent_ts;
	 }
	 return 0;
 }

 function TMP_list_records() {
	 $this->db->from($this->table_name);
	 



	 $query = $this->db->get();

	 $records = array ();
	 foreach ($query->result() as $row) {
		 $records[] = $row;
	 }

	 $query->free_result();
	 return $records;
 }



 }
/* End of file Repair_requests.php */
/* Location: ./application/models/Repair_requests.php */
