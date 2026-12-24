<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on January 27, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_vq_lead_note extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('vq_lead_notes');
		$this->load->model('callback_result_tags');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($vq_lead_id, $id = '') {
		$data = get_page_data();
		$data['vq_lead_id'] = $vq_lead_id;
		$data['vq_lead_note'] = $id ?  $this->vq_lead_notes->get_by_pk($id) : null;

		$data['edit_action'] = $data['vq_lead_note'] ?  true : false;

		$data['callback_result_tags'] = array_merge(array(""), $this->callback_result_tags->list_names());



		$config['vq_lead_note_text_rules'] = 'trim|required|max_chars[200]';
		//$config[''] = 'trim|max_chars[200]';
		$config['vq_lead_note_callback_result_tag_rules'] = 'trim|max_chars[30]';


  	$this->form_validation->set_rules('text', 'text', $this->config->item('vq_lead_note_text_rules'));
		$this->form_validation->set_rules('callback_required', 'callback required', "trim|numeric");
		$this->form_validation->set_rules('callback_result', 'callback result', "trim|numeric");

		$callback_result = $this->input->post('callback_result') ? VALUE_YES : VALUE_NO;
		$callback_result_text_rules = $this->config->item('vq_lead_note_callback_result_text_rules');
		if($callback_result == VALUE_YES) {
			$callback_result_text_rules = $callback_result_text_rules."|required";
		}


		$this->form_validation->set_rules('callback_result_text', 'callback result text', $callback_result_text_rules);
		$this->form_validation->set_rules('callback_result_tag', 'callback result tag', $this->config->item('vq_lead_note_callback_result_tag_rules'));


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
					if( !$data['edit_action'] || ($data['edit_action'] && $data['vq_lead_note']->callback_result_ts <= 0)) {
						$values['callback_result_ts']  = time();
					}

				}


				if (!$data['edit_action']) {
					$values['vq_lead_id'] = $vq_lead_id;
					$values['user_id'] = get_user_id();

					$ret = $this->vq_lead_notes->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating VQ lead note");
					}

					$data['message'] = 'VQ lead note added successfully.';
				}
				else {

					$this->vq_lead_notes->update($id, $values);
					$data['message'] = 'VQ lead note updated successfully.';
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('vq_lead/notes/notes_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$note = ($id != '') ? $this->vq_lead_notes->get_by_pk($id) : null;

		if (is_null($note) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->vq_lead_notes->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the VQ lead note.');
		}

		set_flash_message('VQ lead note deleted successfully.');
		return respond_success();
	}


}

/* End of file Ajax_vq_lead_note.php */
