<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 03, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_task extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('tasks');
		$this->load->model('users');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();
		$data['task'] = $id ?  $this->tasks->get_by_pk($id) : null;

		$data['edit_action'] = $data['task'] ?  true : false;

		if(!is_null($data['task']) && !get_can_edit_task($data['task'])) {
			respond_error('You can not edit this task.');
		}




  	$this->form_validation->set_rules('title', 'title', $this->config->item('task_title_rules'));
		$this->form_validation->set_rules('description', 'description', $this->config->item('task_description_rules'));
		$this->form_validation->set_rules('review_note', 'review note', $this->config->item('task_review_note_rules'));

		$this->form_validation->set_rules('status_id', 'status', "trim|numeric");
		$this->form_validation->set_rules('is_reviewed', 'review completed', "trim|numeric");

		$this->form_validation->set_rules('assigned_user_id', 'assigned to user', "trim|numeric");





		try {
			if ($this->form_validation->run()) { // validation ok

				$values = array ();
				$values['title'] = $this->input->post('title');
				$values['description'] = $this->input->post('description');
				$values['review_note'] = $this->input->post('review_note');
				$values['status_id'] = $this->input->post('status_id');
				$values['is_reviewed'] = $this->input->post('is_reviewed') ? VALUE_YES: VALUE_NO;

				$assigned_user_id =  $this->input->post('assigned_user_id');

				$values['user_id'] = $assigned_user_id ? $assigned_user_id : get_user_id();

				if($values['status_id'] == Tasks::COMPLETED) {
					if(!$data['edit_action']  || $data['task']->status_id != Tasks::COMPLETED) {
						$values['completed_ts'] = time();
					}
				}

				if($values['is_reviewed'] == VALUE_YES) {
					if(!$data['edit_action']  || $data['task']->is_reviewed != VALUE_YES) {
						$values['review_ts'] = time();
					}
				}




				if (!$data['edit_action']) { //create action
					$values['assigner_id'] = get_user_id();
					$ret = $this->tasks->create($values);
					if(!$ret) {
						throw new Exception ("Error while creating task.");
					}

					$data['message'] = 'Task added successfully.';
				}
				else {
					// new assigning
					if($assigned_user_id != $data['task']->user_id) {
							$values['assigner_id'] = get_user_id();
					}

					$this->tasks->update($id, $values);
					$data['message'] = 'Task updated successfully.';
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		$only_active = true;
		$exclude_name = "mailchimp";
		$data['users'] = $this->users->list_records(0, '', 'first_name','asc', $exclude_name, $only_active);
		respond_success($this->load->view('task/task_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$task = ($id != '') ? $this->tasks->get_by_pk($id) : null;

		if (is_null($task) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if(!get_can_delete_task($task)) {
			respond_error('You can not delete this task.');
		}

		if (!$this->tasks->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the task.');
		}

		set_flash_message('Task deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_task.php */
