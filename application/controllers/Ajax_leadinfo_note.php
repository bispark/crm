<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 17, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_leadinfo_note extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('leadinfo_notes');
		$this->load->model('callback_result_tags');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($leadinfo_details_id, $id = '') {
		$data = get_page_data();
		$data['leadinfo_details_id'] = $leadinfo_details_id;
		$data['leadinfo_note'] = $id ?  $this->leadinfo_notes->get_by_pk($id) : null;

		$data['edit_action'] = $data['leadinfo_note'] ?  true : false;

		$data['callback_result_tags'] = array_merge(array(""), $this->callback_result_tags->list_names());



		$config['leadinfo_note_text_rules'] = 'trim|required|max_chars[200]';

		$config['leadinfo_note_callback_result_tag_rules'] = 'trim|max_chars[30]';


  	$this->form_validation->set_rules('text', 'text', $this->config->item('leadinfo_note_text_rules'));
		$this->form_validation->set_rules('callback_required', 'callback required', "trim|numeric");
		$this->form_validation->set_rules('callback_result', 'callback result', "trim|numeric");

		$callback_result = $this->input->post('callback_result') ? VALUE_YES : VALUE_NO;
		$callback_result_text_rules = $this->config->item('leadinfo_note_callback_result_text_rules');
		if($callback_result == VALUE_YES) {
			$callback_result_text_rules = $callback_result_text_rules."|required";
		}


		$this->form_validation->set_rules('callback_result_text', 'callback result text', $callback_result_text_rules);
		$this->form_validation->set_rules('callback_result_tag', 'callback result tag', $this->config->item('leadinfo_note_callback_result_tag_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok

				$values = array ();
				$values['text'] = $this->input->post('text');

				$values['callback_required'] = $this->input->post('callback_required') ? VALUE_YES : VALUE_NO;
				$values['callback_result'] = 	$callback_result;
				$values['callback_result_text'] = $this->input->post('callback_result_text');
				$values['callback_result_tag'] = $this->input->post('callback_result_tag');
				if($callback_result == VALUE_NO) {
					$values['callback_result_text'] = '';
					$values['callback_result_tag'] = '';
					$values['callback_result_ts'] = 0;
				}

				if($callback_result == VALUE_YES) {
					if( !$data['edit_action'] || ($data['edit_action'] && $data['leadinfo_note']->callback_result_ts <= 0)) {
						$values['callback_result_ts']  = time();
					}

				}


				if (!$data['edit_action']) {
					$values['leadinfo_details_id'] = $leadinfo_details_id;
					$values['user_id'] = get_user_id();

					$ret = $this->leadinfo_notes->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating Leadinfo note");
					}

					$data['message'] = 'Leadinfo note added successfully.';
				}
				else {

					$this->leadinfo_notes->update($id, $values);
					$data['message'] = 'Leadinfo note updated successfully.';
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('leadinfo/notes/notes_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$note = ($id != '') ? $this->leadinfo_notes->get_by_pk($id) : null;

		if (is_null($note) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->leadinfo_notes->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Leadinfo note.');
		}

		set_flash_message('Leadinfo note deleted successfully.');
		return respond_success();
	}


}

/* End of file Ajax_leadinfo_note.php */
