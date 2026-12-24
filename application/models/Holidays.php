<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on October 04, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Holidays extends CI_Model {



	private $table_name = 'holidays';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exits($date_ymd) {
		if(!$this->get_is_date_exists($date_ymd))
		if ($this->db->insert($this->table_name, array('date'=>$date_ymd))) {
			return $this->db->insert_id();
		}
		return NULL;
	}


	function get_is_date_exists($date_ymd) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('date', strtolower($date_ymd));
		return $this->db->count_all_results() > 0;
	}


	function delete($date_ymd) {

		$this->db->where('date', $date_ymd);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}
	function delete_by_year_month($year, $month) {

		$this->db->where('YEAR(date)', $year);
		$this->db->where('MONTH(date)', $month);

		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}
	function get_by_year_month($year, $month) {
		$this->db->from($this->table_name);
		$this->db->select('date');

		$this->db->where('YEAR(date)', $year);
		$this->db->where('MONTH(date)', $month);

		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row->date;
		}

		$query->free_result();
		return $records;

	}





}
/* End of file holidays.php */
/* Location: ./application/models/holidays.php */
