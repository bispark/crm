<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on June 26, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Im extends Base_Controller {


	 function __construct()
	 {
		 parent::__construct();
		 check_logged_in();
		 $this->load->model('users');
		 $this->load->model('internal_messages');
		 $this->load->model('internal_message_groups');

		 $this->load->helper('im');
	 }

	  function index($im_type="", $selected_id="") {
			$data =get_page_data();
 		 	$data['selected_mi'] = 'im';



			$for_user_id = get_user_id();

			if(!$this->users->get_allow_im($for_user_id)) {

				set_flash_message("Internal messaging not allowed.");
				redirect ("dashboard");
			}
			$data['selected_user_id'] = $im_type == "user" ? $selected_id : '';
			$data['selected_group_id'] = $im_type == "group" ? $selected_id : '';

			$data['im_type'] = $im_type;
			if(!$data['im_type']) {

				$since_ts = 0;
				$for_group_ids =  $this->internal_message_groups->get_user_group_ids($for_user_id);
				$im = $this->internal_messages->get_latest_any_message($for_user_id, $for_group_ids, $since_ts);
				if(is_null($im)) {
					$data['im_type'] = "user";
				}
				else if($im->to_user_id){
					$data['im_type'] = "user";
					$data['selected_user_id'] = $im->to_user_id;
				}
				else if($im->to_group_id){
					$data['im_type'] = "group";
					$data['selected_group_id'] = $im->to_group_id;
				}

			}



			$data = $this->_setup_users($data, $for_user_id);
			if(empty($data['users'])) {

				set_flash_message("No active users found.");
				redirect ("dashboard");
			}

			$data = $this->_setup_groups($data, $for_user_id);


			$data['users_and_groups'] =  array_merge($data['users'], $data['groups']);
			usort($data['users_and_groups'], function($ug1, $ug2) {
				 $ts1 = $ug1->latest_im ?  $ug1->latest_im->sent_ts : 0;
				 $ts2 = $ug2->latest_im ?  $ug2->latest_im->sent_ts : 0;

				 return $ts1 >= $ts2 ? -1 : 1;
		 });

			if($data['im_type'] == 'user') {
				im_set_user_messages_read_bulk($for_user_id, $data['selected_user_id']);
				if($data['selected_user']) {
					$data['selected_user']->unread_count = 0;
				}

			}
			else {
				im_set_group_messages_read_bulk($data['selected_group_id'], $for_user_id);
				if($data['selected_group']) {
					$data['selected_group']->unread_count = 0;
				}
			}

		 $offset = 0;
		 $session_key = $this->_get_paginaion_session_key($data['im_type'], $data['selected_user_id'] ? $data['selected_user_id'] : $data['selected_group_id']);
 		 $per_page = $this->session->userdata($session_key);
 		 if(!$per_page) {
 			 $per_page = get_table_rows_per_page();
 		 }
 		 $this->session->set_userdata($session_key, $per_page);


 		 $sort_col = 'created';
 		 $sort_order = 'desc';

		 $data['messages'] = array();
		 $data["total_rows"] =0;
		 $data["selected_title"] ="";
		 if($data['selected_user_id']) {
			 $data["selected_title"] = ucwords_null($data["selected_user"]->first_name. " ".$data["selected_user"]->last_name);
			 $data['messages'] = $this->internal_messages->list_user_messages($for_user_id, $data['selected_user_id'], $offset, $per_page, $sort_col, $sort_order);
			 $data["total_rows"] =  $this->internal_messages->count_user_messages($for_user_id, $data['selected_user_id']);
	 	 }
		 else if($data['selected_group_id']) {
			 $data["selected_title"] = ucwords_null($data["selected_group"]->name);
			 $data['messages'] = $this->internal_messages->list_group_messages( $data['selected_group_id'], $offset, $per_page, $sort_col, $sort_order);
			 $data["total_rows"] =  $this->internal_messages->count_group_messages($data['selected_group_id']);
		 }

		 foreach ($data['messages'] as $im) {
			 $im->read_user_ids = $this->internal_message_reads->list_read_user_ids($im->id);
			 $im->reply_to_im = null;
			 if($im->reply_to_message_id) {
				 $im->reply_to_im = $this->internal_messages->get_by_pk($im->reply_to_message_id);
				 if($im->reply_to_im) {
					 $im->reply_to_im->sender_first_name = $this->users->get_first_name($im->reply_to_im->user_id);
				 }
			 }
		 }


		 $data['script_block'] = $this->load->view('im/script', array(), true);

		 $data['message_list_block'] = $this->load->view('im/message_list_block', $data, true);
		 $data['user_and_group_list_block'] =  $this->load->view('im/user_and_group_list_block', $data, true);
		 $data['page'] = $this->load->view('im/main', $data, true);

		 $this->_load($data);



		}

	 function load_more($im_type="user", $selected_id="") {
		 $session_key = $this->_get_paginaion_session_key($im_type, $selected_id);
		 $per_page = $this->session->userdata($session_key);
		 $this->session->set_userdata($session_key, intval($per_page) + get_table_rows_per_page());
		 redirect("im/index/$im_type/$selected_id");
	 }
	 function _setup_users($data, $for_user_id) {
		 //$exclude_emails = array($this->config->item('pseudo_mailchimp_account_email'));
		 //$data['users'] = $this->users->list_active_im_users($for_user_id, $exclude_emails);

		 //30.09.2026
		 $data['users'] = im_get_allowed_im_users($for_user_id);
		 $data['selected_user'] = null;

		 foreach ($data['users'] as $user) {

			 if($user->id == $data['selected_user_id']) {
				 $data['selected_user'] = $user;
			 }

				$user = im_setup_user_menu_attributes($for_user_id, $user);
		 }
		 if($data['im_type'] == 'user' &&  is_null($data['selected_user']) && !empty($data['users'])) {
			 $data['selected_user'] = $data['users'][0];
			 $data['selected_user_id'] = $data['selected_user']->id;
		 }

			//$group_ids = array_column($data["groups"], 'id');
			return $data;
	 }

	 function _setup_groups($data, $for_user_id) {
		 $data['groups'] = $this->internal_message_groups->list_active_im_groups($for_user_id);
		 $data['selected_group'] = null;
		 foreach ($data['groups'] as $group) {

			 if($group->id == $data['selected_group_id']) {
				 $data['selected_group'] = $group;
			 }

			 $group = im_setup_group_menu_attributes($for_user_id, $group);
		 }

		 if($data['im_type'] == 'group' &&  is_null($data['selected_group']) && !empty($data['groups'])) {
			 $data['selected_group'] = $data['groups'][0];
			 $data['selected_group_id'] = $data['selected_group']->id;
		 }
			//$group_ids = array_column($data["groups"], 'id');
			return $data;
	 }

	 function _get_paginaion_session_key($im_type, $selected_id) {
		 return   'im_per_page_'.$im_type.'_'.$selected_id;
	 }

 }
/* End of file Im.php */
