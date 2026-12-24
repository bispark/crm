<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on November 21, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Short_urls extends CI_Model {

	private $table_name = 'short_urls';

	private $ci;

	function __construct() {
		parent :: __construct();

		$this->ci = & get_instance();
		$this->table_name = $this->ci->config->item('db_table_prefix', 'common') . $this->table_name;


	}
	function create_if_not_exists($url)
	{
		$o = $this->get_by_url($url);
		if(is_null($o)) {
			if ($this->db->insert($this->table_name, array( 'url' => $url, 'created' => date('Y-m-d H:i:s')))) {
				return $this->db->insert_id();
			}

		}
		return !is_null($o) ? $o->id : NULL;
	}
	function get_by_pk($id) {
		$this->db->where('id', $id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
				return $query->row();
		}

		return NULL;
	}
	function get_url_by_id($id) {
		$this->db->select('url');
		$this->db->where('id', $id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			$row =  $query->row();
			if(!is_null($row))  {
				return $row->url;
			}
			
		}

		return '';
	}
	function get_by_url($url) {
		$this->db->where('url', $url);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;

	}


	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}




}
/* End of file short_urls.php */
/* Location: ./application/models/Short_urls.php */
