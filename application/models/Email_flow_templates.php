<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on March 27, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Email_flow_templates extends CI_Model {


	private $table_name = 'email_flow_templates';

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

	function get_is_priority_exists($email_flow_id, $priority) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('email_flow_id', $email_flow_id);
		$this->db->where('priority', $priority);
		return $this->db->count_all_results() > 0;
	}
/*
	function get_max_priority_value($email_flow_id) {
		$this->db->from($this->table_name);
		$this->db->select("max(priority) as max_priority");
		$this->db->where('email_flow_id', $email_flow_id);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row()->max_priority;
		}

		return 0;
	}*/



	function get_by_pk_message_template_joined ($id) {
		$this->db->from($this->table_name);
		$this->db->select('email_flow_templates.*, email_flows.name as email_flow_name, message_templates.name as template_name,  message_templates.context_id as template_context_id,  message_templates.vehicle_make_id as template_vehicle_make_id');
		$this->db->join('email_flows', 'email_flow_templates.email_flow_id = email_flows.id');

		$this->db->join('message_templates', 'email_flow_templates.message_template_id = message_templates.id');


		$this->db->where('email_flow_templates.id', $id);

		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}


	function count_records($email_flow_id = "", $criteria="") {
		$this->db->from($this->table_name);
		if($email_flow_id) {
			$this->db->where('email_flow_id', $email_flow_id);
		}
		if($criteria) {
				$this->db->where($criteria);
		}

		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'priority', $sort_order = 'asc', $email_flow_id="", $criteria="") {
		$this->db->from($this->table_name);
		$this->db->select('email_flow_templates.*, email_flows.name as email_flow_name, message_templates.name as template_name,  message_templates.context_id as template_context_id,  message_templates.vehicle_make_id as template_vehicle_make_id');
		$this->db->join('email_flows', 'email_flow_templates.email_flow_id = email_flows.id');

		$this->db->join('message_templates', 'email_flow_templates.message_template_id = message_templates.id');


		if($email_flow_id) {
			$this->db->where('email_flow_id', $email_flow_id);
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
/* End of file Email_flow_templates.php */
/* Location: ./application/models/Email_flow_templates.php */
