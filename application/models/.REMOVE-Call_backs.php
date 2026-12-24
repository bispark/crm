<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on July 28, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Call_backs extends CI_Model {



	private $table_name = 'contacts';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}

	function create_if_not_exists($email)
	{
		$id = $this->get_contact_id($email);
		if(!$id) {
			if ($this->db->insert($this->table_name, array('email' => $email, 'created'=>date('Y-m-d H:i:s')))) {
				return $this->db->insert_id();
			}

		}
		else {
			return $id;
		}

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

	function get_contact_id($email) {
		$this->db->from($this->table_name);
		$this->db->where("email", $email);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->id;
		}
		return false;
	}
	function get_is_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where("id", $id);
		return $this->db->count_all_results() > 0;
	}


	function get_company($id){
		$this->db->select("company");
		$this->db->where("id", $id);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->company;
			}
		}
		return '';
	}

		function get_contact_id_by_phone($phone) {
				$this->db->select("id");
				$this->db->where("phone", $phone);
				$this->db->from($this->table_name);
				$this->db->limit(1);
				$query = $this->db->get();
				if ($query->num_rows() == 1) {
					$row =  $query->row();
					if(!is_null($row))  {
						return $row->id;
					}
				}
			return NULL;
		}
		function get_contact_id_by_phone_approx($phone) {
				$approx_phone = substr(get_all_spaces_removed($phone), -10);
				$this->db->select("id");
			 	$this->db->like("REPLACE(phone, ' ', '')", "$approx_phone", 'before');
				$this->db->from($this->table_name);
				$this->db->limit(1);
				$query = $this->db->get();
				if ($query->num_rows() == 1) {
					$row =  $query->row();
					if(!is_null($row))  {
						return $row->id;
					}
				}
			return NULL;
		}



	function get_email($contact_id) {
		$this->db->select("email");
		$this->db->from($this->table_name);
		$this->db->where("id", $contact_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->email;
		}
	return '';
	}

	function get_is_email_exists($email) {
		$this->db->from($this->table_name);
		$this->db->where("email", $email);
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}

	function get_is_email_exists_by_phone_approx($phone) {
		$this->db->from($this->table_name);
		$approx_phone = substr(get_all_spaces_removed($phone), -10);
		$this->db->like("REPLACE(phone, ' ', '')", "$approx_phone", 'before');
		$this->db->where("email <>", '');
		$this->db->limit(1);

		return $this->db->count_all_results() > 0;
	}

	function get_is_phone_matching($phone) {
		$approx_phone = substr($phone, -10);
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->like("phone", "$approx_phone", 'before');
		return $this->db->count_all_results() > 0;
	}

	function count_records() {
		$this->db->from($this->table_name);


		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc') {
		$this->db->from($this->table_name);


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
/* End of file contacts.php */
/* Location: ./application/models/contacts.php */
