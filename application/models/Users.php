<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');

/*
 * Created on May 20, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Users extends CI_Model {


	const ADMIN_ROLE = 1;

	const AGENT_ROLE = 2;

	const ENGINEER_ROLE = 3;

	const MANAGER_ROLE = 4;

	const SENIOR_ENGINEER_ROLE = 5;
	/////////////////

	const TEAM_GENERAL = 1;

	const TEAM_ENGINEER = 2;

	const TEAM_SALES = 3;

	const TEAM_DISPATCH = 4;

	private $table_name = 'users';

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
	function get_by_pk($user_id, $cols = array()) {
		$this->db->where('id', $user_id);

		if(!empty($cols)) {
			$this->db->select(@implode(", ", $cols));
		}

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1)
			return $query->row();
		return NULL;
	}



	function get_by_email($email) {
		$this->db->where('email', $email);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}

		return NULL;
	}
/*
	function get_is_id_exists($id) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('id', $id);
		return $this->db->count_all_results() > 0;
	}
	*/


	function get_is_email_exists($email) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('LOWER(email)=', strtolower($email));
		return $this->db->count_all_results() > 0;
	}


	function get_email($id) {
		$this->db->select('email');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->email;
		}

		return false;
	}

	function get_last_login_ts($id) {
		$this->db->select('last_login_ts');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->last_login_ts;
		}

		return false;
	}
	/*
	function get_last_login_ymdhis($id) {
		$this->db->select('last_login_ts');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return date('Y-m-d H:i:s', $query->row()->last_login_ts);
		}

		return '';
	}*/



/*
	function get_availability_hours($id) {
		$this->db->select('availability_hours');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->availability_hours;
		}

		return 0;
	}*/

	function get_role($id) {
		$this->db->select('role');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->role;
		}

		return false;
	}

	function get_avatar ($id) {
		$this->db->select('avatar');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->avatar;
		}

		return '';
	}

	function get_id_by_first_name_last_name_email($first_name, $last_name="", $email="") {
		$this->db->select('id');
		if($email) {
				$this->db->where('email', $email);
		}
		else  {
			$this->db->where('first_name', $first_name);
			if($last_name) {
					$this->db->where('last_name', $last_name);
			}
		}

		$this->db->limit(1);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->id;
		}

		return false;
	}


	function get_first_name($id) {
		$this->db->select('first_name');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row()->first_name;
		}

		return false;
	}

	function get_full_name($id) {
		$this->db->select('first_name, last_name');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			$row = $query->row();
			return $row->first_name. " ".$row->last_name;
		}

		return false;
	}

	function get_allowed_im_receiver_ids($id) {
		$this->db->select('allowed_im_receiver_ids');
		$this->db->where('id', $id);
		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			$row = $query->row();
			return $row->allowed_im_receiver_ids;
		}

		return '';
	}





	function set_password_key($user_id, $new_pass_key) {
		$this->db->set('new_password_key', $new_pass_key);
		$this->db->set('new_password_requested', date('Y-m-d H:i:s'));
		$this->db->where('id', $user_id);

		$this->db->update($this->table_name);
		return $this->db->affected_rows() > 0;
	}

	function can_reset_password($user_id, $new_pass_key, $expire_period = 900) {
		$this->db->select('id', FALSE);
		$this->db->where('id', $user_id);
		$this->db->where('new_password_key', $new_pass_key);
		//SELECT uNIX_TIMESTAMP(new_password_requested) FROM `users` WHERE id = 1;
	//	var_dump(1684700354 - (time() - $expire_period));
	//	exit();

		$this->db->where('UNIX_TIMESTAMP(new_password_requested) >', time() - $expire_period);

		$query = $this->db->get($this->table_name);
		return $query->num_rows() == 1;
	}

	function reset_password($user_id, $new_pass, $new_pass_key, $expire_period = 900) {
		$this->db->set('password', $new_pass);
		$this->db->set('new_password_key', NULL);
		$this->db->set('new_password_requested', NULL);
		$this->db->where('id', $user_id);
		$this->db->where('new_password_key', $new_pass_key);
		$this->db->where('UNIX_TIMESTAMP(new_password_requested) >=', time() - $expire_period);

		$this->db->update($this->table_name);
		return TRUE; //bispark

	}
	function change_password($user_id, $new_pass) {
		$this->db->set('password', $new_pass);
		$this->db->where('id', $user_id);

		$this->db->update($this->table_name);
		//return $this->db->affected_rows() > 0;
		return TRUE;
	}



	function update($user_id, $data) {
		$this->db->where('id', $user_id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}
	function delete($user_id) {

		$this->db->where('id', $user_id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}

	function list_engineers($sort_col = "first_name", $sort_order = "asc") {
		$this->db->from($this->table_name);
		$this->db->select("id, first_name, last_name");
		$this->db->where( "(users.first_name not like '%mailchimp%' ) ");
		$this->db->where_in( "users.role", array(self::ENGINEER_ROLE, self::SENIOR_ENGINEER_ROLE));
		$this->db->where("users.is_active", VALUE_YES);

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


	function list_campaign_senders() {
		$this->db->from($this->table_name);
		$this->db->select("id, first_name, last_name");
		$this->db->where( "(users.first_name not like '%mailchimp%' ) ");
		$this->db->where_in( "users.role", array(Users::ADMIN_ROLE, Users::AGENT_ROLE, Users::MANAGER_ROLE));
		$this->db->where("is_active", VALUE_YES);
		$this->db->order_by("first_name", "asc");


		$query = $this->db->get();

		$records = array ();
		foreach ($query->result() as $row) {
			$records[] = $row;
		}

		$query->free_result();
		return $records;

	}


function list_active_user_names() {
	$this->db->from($this->table_name);
	$this->db->select("first_name, last_name");
	$this->db->where( "(users.first_name not like '%mailchimp%' ) ");
	$this->db->where("is_active", VALUE_YES);
	$this->db->order_by("first_name", "asc");


	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row->first_name. " ".$row->last_name;
	}

	$query->free_result();
	return $records;

}
function get_is_active ($id) {
	$this->db->from($this->table_name);
	$this->db->limit(1);
	$this->db->where('id', $id);
	$this->db->where("is_active", VALUE_YES);
	return $this->db->count_all_results() > 0;
}
function get_allow_im ($id) {
	$this->db->from($this->table_name);
	$this->db->limit(1);
	$this->db->where('id', $id);
	$this->db->where("allow_im", VALUE_YES);
	return $this->db->count_all_results() > 0;
}
function get_allow_goods_inward ($id) {
	$this->db->from($this->table_name);
	$this->db->limit(1);
	$this->db->where('id', $id);
	$this->db->where("allow_goods_inward", VALUE_YES);
	return $this->db->count_all_results() > 0;
}



function _engineers_role_available_criteria($date_ymd,  $exclude_emails =array()) {
	$this->db->join('availabilities', "users.id = availabilities.user_id AND availabilities.date =  '$date_ymd'", 'left');
	//$this->db->where( "users.role", self::ENGINEER_ROLE);
	$this->db->where_in( "users.role", array(self::ENGINEER_ROLE, self::SENIOR_ENGINEER_ROLE));

	if(!empty($exclude_emails)) {
		$this->db->where_not_in('users.email', $exclude_emails);
	}


}

function count_engineer_roles_available( $date_ymd, $exclude_emails =array()) {
	$this->db->from($this->table_name);

 $this->_engineers_role_available_criteria($date_ymd, $exclude_emails);


	return $this->db->count_all_results();
}

function list_engineer_roles_available($date_ymd, $offset = 0, $per_page = '',  $sort_col = 'availability.hours', $sort_order = 'desc' , $exclude_emails =array() ) {
	$this->db->from($this->table_name);
	$this->db->select('users.id as engineer_id,  users.role,  users.first_name, users.last_name, users.availability_days,  users.availability_hours as default_availability_hours, availabilities.hours as defined_availability_hours, availabilities.status_id as availability_status_id');

	$this->_engineers_role_available_criteria($date_ymd, $exclude_emails);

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
function list_users($ids, $cols) {
	$this->db->from($this->table_name);
	$this->db->where_in('id', $ids);

	if(!empty($cols)) {
		$this->db->select(@implode(", ", $cols));
	}
	$query = $this->db->get();

	$records = array ();
	foreach ($query->result() as $row) {
		$records[] = $row;
	}

	$query->free_result();
	return $records;


}


function list_active_im_users ($for_user_id, $exclude_emails =array(), $from_ts ='', $offset = 0, $per_page = '',  $sort_col = 'latest_im_ts', $sort_order = 'desc' ) {

	$this->db->from($this->table_name);
	$this->db->select(' users.id, users.avatar, users.first_name, users.last_name, users.allowed_im_receiver_ids, max(internal_messages.sent_ts) as latest_im_ts');

	$this->db->join('internal_messages', "(users.id = internal_messages.to_user_id AND internal_messages.user_id = $for_user_id) OR (users.id = internal_messages.user_id AND internal_messages.to_user_id = $for_user_id)", 'left');
	$this->db->where('users.is_active', VALUE_YES);
	$this->db->where('users.allow_im', VALUE_YES);
	if(!empty($exclude_emails)) {
		$this->db->where_not_in('users.email', $exclude_emails);
	}
	if($from_ts) {
			$this->db->where('internal_messages.sent_ts >= ', $from_ts);
	}
	$this->db->where('users.id <>', $for_user_id);


	$this->db->group_by('users.id');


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



	function count_records( $exclude_name="", $only_active=false, $only_im_allowed = false) {
		$this->db->from($this->table_name);
		if($only_active) {
				$this->db->where('is_active', VALUE_YES);
		}
		if($only_im_allowed) {
				$this->db->where('allow_im', VALUE_YES);
		}
		if($exclude_name) {
				$this->db->where( "(users.first_name not like '%".$exclude_name."%' ) ");
		}


		return $this->db->count_all_results();
	}


	function list_records($offset = 0, $per_page = '', $sort_col = 'created', $sort_order = 'desc', $exclude_name="", $only_active=false, $only_im_allowed = false ) {
		$this->db->from($this->table_name);

		if($exclude_name) {
				$this->db->where( "(users.first_name not like '%".$exclude_name."%' ) ");
		}
		if($only_active) {
				$this->db->where('is_active', VALUE_YES);
		}
		if($only_im_allowed) {
				$this->db->where('allow_im', VALUE_YES);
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
/*
	function tmp_delete($user_id, $created_ymd) {

		$this->db->where('id', $user_id);
		$this->db->where('date(created)', $created_ymd);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0) ;
	}
	*/


}
/* End of file users.php */
/* Location: ./application/models/users.php */
