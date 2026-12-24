<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_internal_message_group extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_admin(true);
		 $this->load->library('form_validation');
		 $this->load->library('user_validation');
		 $this->load->model('internal_message_groups');
		 $this->load->model('users');


		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }


	 function edit( $id = '') {
		 $data = get_page_data();


		 $data['internal_message_group'] = $id ?  $this->internal_message_groups->get_by_pk($id) : null;



		 $data['edit_action'] = $data['internal_message_group'] ?  true : false;




 	 	 $this->form_validation->set_rules('name', 'name', $this->config->item('internal_message_group_name_rules'));

		 $this->form_validation->set_rules('selected_user_ids', 'users', 'trim');

		 //respond_error($this->input->post('selected_user_ids'));

		 try {
			 if ($this->form_validation->run()) { // validation ok

				 $values = array();
				 $values['user_ids'] = $this->input->post('selected_user_ids');
				 $values['name'] = $this->input->post('name');


				 $internal_message_group_id = $id;
				 $message="";
				 if(!$data['edit_action']) {
					 $values['admin_user_id'] = get_user_id();
					 $internal_message_group_id = $this->internal_message_groups->create($values);
					 if(!$internal_message_group_id) {
	           throw new Exception ("Error while creating internal message group.");
	         }
					 $message = "Internal message group created successfully.";
				 }
				 else {
					 $this->internal_message_groups->update($id, $values);
					 $message = "Internal message group updated successfully.";
				 }



				 //clear user cbxes
				 $this->_set_selected_user_ids(array());
				 set_flash_message($message);

				 respond_success();

			 }
		 } catch (exception $excep) {
			 $data['errors'][] = $excep->getMessage();
		 }

		 if($data['edit_action']) {
			 $this->_set_selected_user_ids(@explode("|", $data['internal_message_group']->user_ids));
		 }
		 else {
			 //$this->_set_selected_user_ids(array());
		 }
		 $data['selected_user_ids_str'] = $this->_get_selected_user_ids_str();
		 $data['users_table'] = $this->_users_table();
		 respond_success($this->load->view('admin/internal_message_group/internal_message_group_dlg', $data, TRUE));
	 }


	 function get_users_table($page=0) {
		 return  respond_success($this->_users_table($page));
	 }
	 function toggle_user_selection() {
		$selected_user_ids = $this->_get_selected_user_ids();
 		$user_id = $this->input->post('user_id');
		if($user_id) {
			if(!in_array($user_id, $selected_user_ids)) {
				$selected_user_ids[] = $user_id;
			}
			else {
				$selected_user_ids = array_diff($selected_user_ids, array($user_id));
			}
			$this->_set_selected_user_ids($selected_user_ids);
		}

 		return respond_success($this->_get_selected_user_ids_str());
 	}

	function delete() {
		$this->load->model('internal_messages');
		$this->load->helper('im');

		$data = get_page_data();
		$group_id = $this->input->post('id');
		$internal_message_group = ($group_id != '') ? $this->internal_message_groups->get_by_pk($group_id) : null;

		if (is_null($internal_message_group) ) {
			return respond_error('Invalid dataset identifier.');
		}
		try {
			$internal_messages = $this->internal_messages->list_group_messages($group_id);
			foreach ($internal_messages as $im) {
				im_delete_message( $im);
			}
			if (!$this->internal_message_groups->delete(
					 $group_id
				)) {
				throw new Exception('Error while deleting the internal message group');
			}

		}
		catch (exception $excep) {
			return  respond_error($excep->getMessage());
		}

		set_flash_message('Internal message group deleted successfully.');
		return respond_success();
	}
	function cancel_edit() {
		$this->_set_selected_user_ids(array());
		return respond_success();
	}


	 function _users_table($page = 0) {
		 $data = array();
		 $data['page'] = $page; //starts from 0
		 $data['selected_user_ids'] = $this->_get_selected_user_ids();
		 $item_per_page = 10; // get_table_rows_per_page();

		 $exclude_name= "mailchimp";
		 $only_active = true;
		 $only_im_allowed = true;
		 $total_rows = $this->users->count_records($exclude_name, $only_active, $only_im_allowed);
		 $n_pages = intval($total_rows/$item_per_page);
		 $data['has_prev'] = $n_pages > 1 && $page > 0;
		 $data['has_next'] =  ($page+1) < $n_pages;



		 $data['users'] = $this->users->list_records($data['page']*$item_per_page, $item_per_page, 'first_name', 'asc', $exclude_name, $only_active, $only_im_allowed);

		 return $this->load->view('admin/internal_message_group/users_table', $data, TRUE);

	 }
	 function _get_selected_user_ids_str() {
		 return  $this->session->userdata('internal_message_group_selected_user_ids');

	 }
	 function _get_selected_user_ids() {
		 $selected_user_ids = array();
		 $selected_user_ids_str =  $this->_get_selected_user_ids_str();
		 if($selected_user_ids_str) {
			 $selected_user_ids = @explode("|", $selected_user_ids_str);
		 }
		 return $selected_user_ids;
	 }
	 function _set_selected_user_ids($selected_user_ids) {
		 $selected_user_ids_str =  empty($selected_user_ids) ? "": @implode("|", $selected_user_ids);
		 $this->session->set_userdata('internal_message_group_selected_user_ids',$selected_user_ids_str);
	 }



 }

/* End of file Ajax_internal_message_group.php */
