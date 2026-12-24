<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 20, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Unsubscriptions extends CI_Model {



	private $table_name = 'unsubscriptions';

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
	function delete_by_email($email) {

		$this->db->where('email', $email);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}
	function delete_by_subscription_resume_date($date_ymd) {

		$this->db->where('subscription_resume_date <=', $date_ymd);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}




		function get_by_email($email) {
			$this->db->where('email', $email);

			$query = $this->db->get($this->table_name);
			if ($query->num_rows() == 1) {
				return $query->row();
			}

			return NULL;
		}

	function get_is_email_exists($email) {
	 $this->db->from($this->table_name);
	 $this->db->limit(1);
	 $this->db->where("email", $email);
	 return $this->db->count_all_results() > 0;
	}


	function list_unsubscribed() {
		$this->db->from($this->table_name);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;
	}
	function count_enquiry_records() {
			$this->db->from($this->table_name);
			$this->db->join('enquiries', 'unsubscriptions.email = enquiries.email');
			return $this->db->count_all_results();
		}
		function list_enquiry_records($offset = 0, $per_page = '', $sort_col = 'unsubscriptions.created', $sort_order = 'desc') {
			$this->db->from($this->table_name);
			$this->db->select("unix_timestamp(unsubscriptions.created) as unsubscription_ts, unsubscriptions.other_name, unsubscriptions.other_email, unsubscriptions.subscription_resume_date, enquiries.*");
			$this->db->join('enquiries', 'unsubscriptions.email = enquiries.email');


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

	function count_customer_records() {
			$this->db->from($this->table_name);
			$this->db->join('customers', 'unsubscriptions.email = customers.email');
			return $this->db->count_all_results();
		}


		function list_customer_records($offset = 0, $per_page = '', $sort_col = 'unsubscriptions.created', $sort_order = 'desc') {
			$this->db->from($this->table_name);
			$this->db->select("unix_timestamp(unsubscriptions.created) as unsubscription_ts, unsubscriptions.other_name, unsubscriptions.other_email, unsubscriptions.subscription_resume_date, customers.*");
			$this->db->join('customers', 'unsubscriptions.email = customers.email');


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

		function list_unsubscribed_enquiry_ids () {
			$this->db->from($this->table_name);
			$this->db->select("enquiries.id");
			$this->db->join('enquiries', 'unsubscriptions.email = enquiries.email');

			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row->id;
			}

			$query->free_result();
			return $records;

		}

		function list_unsubscribed_customer_ids () {
			$this->db->from($this->table_name);
			$this->db->select("customers.id");
			$this->db->join('customers', 'unsubscriptions.email = customers.email');




			$query = $this->db->get();

			$records = array ();
			foreach ($query->result() as $row) {
				$records[] = $row->id;
			}

			$query->free_result();
			return $records;

		}



}
/* End of file unsubscriptions.php */
/* Location: ./application/models/unsubscriptions.php */
