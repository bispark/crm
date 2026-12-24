<?php
/*
* Created on June 10, 2026
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');


class Collection_request_stats extends CI_Model {



	private $table_name = 'collection_request_stats';




	function __construct() {
		parent :: __construct();

		$ci = & get_instance();
		$this->table_name = $ci->config->item('db_table_prefix', 'common') . $this->table_name;
	}
	function create()
	{
		$data = array('created' => date('Y-m-d H:i:s'));
		if ($this->db->insert($this->table_name, $data)) {
			return $this->db->insert_id();
		}
		return NULL;
	}

	function count_by_date($date_ymd) {
		$this->db->from($this->table_name);

		$this->db->where('date(created)', $date_ymd);

		return $this->db->count_all_results();

	}



}

/* End of file Collection_request_stats.php */
