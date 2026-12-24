<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 30, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_note extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('notes');
		$this->load->model('callback_result_tags');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($customer_id, $id = '') {
		$data = get_page_data();
		$data['customer_id'] = $customer_id;
		$data['note'] = $id ?  $this->notes->get_by_pk($id) : null;

		$data['edit_action'] = $data['note'] ?  true : false;

		$data['callback_result_tags'] = array_merge(array(""), $this->callback_result_tags->list_names());


 		$data['last_modified_label'] = "";
		if($data['note']) {
			$modified_dmyhis = utc_to_london_formatted_dmyhi($data['note']->note_modified_unix_ts);
			$data['last_modified_label'] = "<br><span class=\"fw-bold\">Last modified @</span> $modified_dmyhis <br>";

		}




  	$this->form_validation->set_rules('text', 'text', $this->config->item('note_text_rules'));

		$this->form_validation->set_rules('callback_required', 'call back required', "trim|numeric");
		$this->form_validation->set_rules('callback_completed', 'call back completed', "trim|numeric");
		$this->form_validation->set_rules('welcome_call', 'welcome call', "trim|numeric");
		$this->form_validation->set_rules('lapsed_call', 'lapsed call', "trim|numeric");
		$this->form_validation->set_rules('marketing_call', 'marketing email', "trim|numeric");
		$this->form_validation->set_rules('cloudtalk_call', 'cloudtalk AI', "trim|numeric");

		$this->form_validation->set_rules('callback_result', 'callback result', "trim|numeric");
		$this->form_validation->set_rules('welcome_call_result', 'welcome call result', "trim|numeric");
		$this->form_validation->set_rules('lapsed_call_result', 'lapsed call result', "trim|numeric");
		$this->form_validation->set_rules('marketing_call_result', 'marketing email result', "trim|numeric");
		$this->form_validation->set_rules('cloudtalk_call_result', 'cloudtalk call result', "trim|numeric");


		$callback_required = $this->input->post('callback_required') ? VALUE_YES : VALUE_NO;

		$callback_completed = $this->input->post('callback_completed') ? VALUE_YES : VALUE_NO;

		$callback_result = $this->input->post('callback_result') ? VALUE_YES : VALUE_NO;
		$callback_result_text_rules = $this->config->item('note_callback_result_text_rules');






		$welcome_call_result = $this->input->post('welcome_call_result') ? VALUE_YES : VALUE_NO;
		$welcome_call_result_text_rules = $this->config->item('note_callback_result_text_rules');


		$lapsed_call_result = $this->input->post('lapsed_call_result') ? VALUE_YES : VALUE_NO;
		$lapsed_call_result_text_rules = $this->config->item('note_callback_result_text_rules');


		$marketing_call_result = $this->input->post('marketing_call_result') ? VALUE_YES : VALUE_NO;
		$marketing_call_result_text_rules = $this->config->item('note_callback_result_text_rules');



		$cloudtalk_call_result = $this->input->post('cloudtalk_call_result') ? VALUE_YES : VALUE_NO;
		$cloudtalk_call_result_text_rules = $this->config->item('note_callback_result_text_rules');


		$any_result_text_required = false;
		if($callback_result == VALUE_YES ) {
			$callback_result_text_rules = $callback_result_text_rules."|required";
			$any_result_text_required = true;
		}

		if($welcome_call_result == VALUE_YES) {
			$welcome_call_result_text_rules = $welcome_call_result_text_rules."|required";
			$any_result_text_required = true;
		}

		if($lapsed_call_result == VALUE_YES) {
			$lapsed_call_result_text_rules = $lapsed_call_result_text_rules."|required";
			$any_result_text_required = true;
		}

		if($marketing_call_result == VALUE_YES) {
			$marketing_call_result_text_rules = $marketing_call_result_text_rules."|required";
			$any_result_text_required = true;
		}

		if($cloudtalk_call_result == VALUE_YES) {
			$cloudtalk_call_result_text_rules = $cloudtalk_call_result_text_rules."|required";
			$any_result_text_required = true;
		}

		if($callback_completed == VALUE_YES && !$any_result_text_required) {
			$callback_result_text_rules = $callback_result_text_rules."|required";
		}

		$this->form_validation->set_rules('callback_result_text', 'callback result text', $callback_result_text_rules);
		$this->form_validation->set_rules('callback_result_tag', 'callback result tag', $this->config->item('note_callback_result_tag_rules'));

		$this->form_validation->set_rules('welcome_call_result_text', 'welcome call result text', $welcome_call_result_text_rules);
		$this->form_validation->set_rules('welcome_call_result_tag', 'welcome call result tag', $this->config->item('note_callback_result_tag_rules'));

		$this->form_validation->set_rules('lapsed_call_result_text', 'lapsed call result text', $lapsed_call_result_text_rules);
		$this->form_validation->set_rules('lapsed_call_result_tag', 'lapsed call result tag', $this->config->item('note_callback_result_tag_rules'));

		$this->form_validation->set_rules('marketing_call_result_text', 'marketing email result text', $marketing_call_result_text_rules);
		$this->form_validation->set_rules('marketing_call_result_tag', 'marketing email result tag', $this->config->item('note_callback_result_tag_rules'));

		$this->form_validation->set_rules('cloudtalk_call_result_text', 'cloudtalk call result text', $cloudtalk_call_result_text_rules);
		$this->form_validation->set_rules('cloudtalk_call_result_tag', 'cloudtalk call result tag', $this->config->item('note_callback_result_tag_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();
				$values['text'] = $this->input->post('text');

				$values['callback_required'] = $this->input->post('callback_required') ? VALUE_YES : VALUE_NO;
				$values['callback_completed'] = $this->input->post('callback_completed') ? VALUE_YES : VALUE_NO;
				$values['callback_result'] = 	$callback_result;
				$values['callback_result_text'] = $this->input->post('callback_result_text');
				$values['callback_result_tag'] = $this->input->post('callback_result_tag');

				// && $values['callback_required'] == VALUE_YES added on 17.09.2026
				if($callback_result == VALUE_NO  ) {
					$values['callback_result_text'] = '';
					$values['callback_result_tag'] = '';
					$values['callback_result_ts'] = 0;
				}

				if($callback_result == VALUE_YES) {
					if( !$data['edit_action'] || ($data['edit_action'] && $data['note']->callback_result_ts <= 0)) {
						$values['callback_result_ts']  = time();
					}

				}

				$values['welcome_call'] = $this->input->post('welcome_call') ? VALUE_YES : VALUE_NO;
				$values['welcome_call_result'] = 	$welcome_call_result;
				$values['welcome_call_result_text'] = $this->input->post('welcome_call_result_text');
				$values['welcome_call_result_tag'] = $this->input->post('welcome_call_result_tag');
				if($welcome_call_result == VALUE_NO) {
					$values['welcome_call_result_text'] = '';
					$values['welcome_call_result_tag'] = '';
					$values['welcome_call_ts'] = 0;
				}

				if($welcome_call_result == VALUE_YES) {
					if( !$data['edit_action'] || ($data['edit_action'] && $data['note']->welcome_call_ts <= 0)) {
						$values['welcome_call_ts']  = time();
					}

				}



				$values['lapsed_call'] = $this->input->post('lapsed_call') ? VALUE_YES : VALUE_NO;
				$values['lapsed_call_result'] = 	$lapsed_call_result;
				$values['lapsed_call_result_text'] = $this->input->post('lapsed_call_result_text');
				$values['lapsed_call_result_tag'] = $this->input->post('lapsed_call_result_tag');
				if($lapsed_call_result == VALUE_NO) {
					$values['lapsed_call_result_text'] = '';
					$values['lapsed_call_result_tag'] = '';
					$values['lapsed_call_ts'] = 0;
				}

				if($lapsed_call_result == VALUE_YES) {
					if( !$data['edit_action'] || ($data['edit_action'] && $data['note']->lapsed_call_ts <= 0)) {
						$values['lapsed_call_ts']  = time();
					}
				}


				$values['marketing_call'] = $this->input->post('marketing_call') ? VALUE_YES : VALUE_NO;
				$values['marketing_call_result'] = 	$marketing_call_result;
				$values['marketing_call_result_text'] = $this->input->post('marketing_call_result_text');
				$values['marketing_call_result_tag'] = $this->input->post('marketing_call_result_tag');
				if($marketing_call_result == VALUE_NO ) {
					$values['marketing_call_result_text'] = '';
					$values['marketing_call_result_tag'] = '';
					$values['marketing_call_ts'] = 0;
				}

				if($marketing_call_result == VALUE_YES) {
					if( !$data['edit_action'] || ($data['edit_action'] && $data['note']->marketing_call_ts <= 0)) {
						$values['marketing_call_ts']  = time();
					}

				}


				////////

				$values['cloudtalk_call'] = $this->input->post('cloudtalk_call') ? VALUE_YES : VALUE_NO;
				$values['cloudtalk_call_result'] = 	$cloudtalk_call_result;
				$values['cloudtalk_call_result_text'] = $this->input->post('cloudtalk_call_result_text');
				$values['cloudtalk_call_result_tag'] = $this->input->post('cloudtalk_call_result_tag');
				if($cloudtalk_call_result == VALUE_NO) {
					$values['cloudtalk_call_result_text'] = '';
					$values['cloudtalk_call_result_tag'] = '';
					$values['cloudtalk_call_ts'] = 0;
				}

				if($cloudtalk_call_result == VALUE_YES) {
					if( !$data['edit_action'] || ($data['edit_action'] && $data['note']->cloudtalk_call_ts <= 0)) {
						$values['cloudtalk_call_ts']  = time();
					}

				}



				if (!$data['edit_action']) {
					$values['customer_id'] = $customer_id;
					$values['user_id'] = get_user_id();

					$ret = $this->notes->create($values);



					if(!$ret) {
						throw new Exception ("Error while creating note");
					}

					$data['message'] = 'Note added successfully.';
				}
				else {

					$this->notes->update($id, $values);
					$data['message'] = 'Note updated successfully.';
				}

				//for ediot action check for note_type
				if (!$data['edit_action'] || $data['note']->note_type != 	Notes::TYPE_CAMPAIGN) {
					  $this->customers->update($customer_id, array('latest_note_ts'=>time()));
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		//$data['confirm_update_dialog'] = $this->load->view('customer/notes/confirm_update_dialog', $data, true);

		respond_success($this->load->view('customer/notes/notes_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$note = ($id != '') ? $this->notes->get_by_pk($id) : null;

		if (is_null($note) ) {
			return respond_error('Invalid dataset identifier.');
		}
//if($note->user_id != get_user_id()) {
		//	respond_error('You can not delete this note.');
	//	}

		if (!$this->notes->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the note.');
		}

		set_flash_message('Note deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_note.php */
