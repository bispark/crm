<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on February 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Availabilities extends CI_Model {

	const HOLIDAY = 1;
  const HOLIDAY_AM = 2;
  const HOLIDAY_PM = 3;
	const PROJECT_WORK = 4;
	const CWP_WORK = 5;
	const TRAINING = 6;
	const R_AND_D = 7;
	const OTHER = 8;
	const SICK = 9;



	private $table_name = 'availabilities';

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

	function create_or_update($user_id, $date_ymd,  $hours, $status_id, $reason) {
		$id = $this->get_availability_id($user_id, $date_ymd);
		if(!$id) {
			if ($this->db->insert($this->table_name, array('user_id' => $user_id, 'date'=>$date_ymd, 'hours'=>$hours, 'status_id' => $status_id, 'reason'=>$reason))) {
				return $this->db->insert_id();
			}


		}
		else {
			$this->update($id, array('hours'=>$hours, 'status_id' => $status_id));
			return $id;
		}

	}
	function get_hours($user_id, $date_ymd) {
		$this->db->select("hours");
		$this->db->from($this->table_name);
		$this->db->where("user_id", $user_id);
		$this->db->where("date", $date_ymd);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->hours;
		}
	return 0;
	}

	function get_by_user_id_date($user_id, $date_ymd) {
		$this->db->from($this->table_name);
		$this->db->where("user_id", $user_id);
		$this->db->where("date", $date_ymd);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return NULL;
	}

	function get_availability_id($user_id, $date_ymd) {
		$this->db->from($this->table_name);
		$this->db->where("user_id", $user_id);
		$this->db->where("date", $date_ymd);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			return $row->id;
		}
		return false;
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



	function count_records( $user_id, $include_date_ymd_from = "", $include_date_ymd_to = "") {
		$this->db->from($this->table_name);
		$this->db->where('user_id', $user_id);

		if($include_date_ymd_from) {
				$this->db->where("date >=", $include_date_ymd_from);
		}

		if($include_date_ymd_to) {
				$this->db->where("date <=", $include_date_ymd_to);
		}



		return $this->db->count_all_results();
	}


	function list_records($offset, $per_page, $sort_col, $sort_order, $user_id, $include_date_ymd_from = "", $include_date_ymd_to = "") {
		$this->db->from($this->table_name);
		$this->db->where('user_id', $user_id);

		if($include_date_ymd_from) {
				$this->db->where("date >=", $include_date_ymd_from);
		}

		if($include_date_ymd_to) {
				$this->db->where("date <=", $include_date_ymd_to);
		}

		$this->db->order_by($sort_col, $sort_order);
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
/* End of file Availabilities.php */
/* Location: ./application/models/availabilities.php */
