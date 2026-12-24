<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on July 02, 2025
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_im extends CI_Controller {

	function __construct() {
		parent :: __construct();
		check_logged_in(true);

		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('users');
		$this->load->model('internal_messages');
		$this->load->model('internal_message_reads');
		$this->load->model('internal_message_groups');
		$this->load->helper('im');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

	function add() {
		$data = get_page_data();


		$this->form_validation->set_rules('selected_user_id', 'to user', "trim");
		$this->form_validation->set_rules('selected_group_id', 'to group', 'trim');
		$this->form_validation->set_rules('content', 'message', 'trim');
		$this->form_validation->set_rules('reply_to_message_id', 'message reference', "trim");



		try {
			if ($this->form_validation->run()) { // validation ok

				$selected_user_id = $this->input->post('selected_user_id');
				$selected_group_id = $this->input->post('selected_group_id');
				$reply_to_message_id = $this->input->post('reply_to_message_id');

				$values = array ();

				$values['user_id'] = get_user_id();
				if($selected_user_id) {
					$values['to_user_id'] = $selected_user_id;
				}
				else if($selected_group_id) {
					$values['to_group_id'] = $selected_group_id;
				}
				if($reply_to_message_id) {
					$values['reply_to_message_id'] = $reply_to_message_id;
				}



				$values['content'] = $this->input->post('content');
				$values['sent_ts'] = time();


				//throw new Exception ( "No message inputted or error while uploading file.");
				$id = $this->internal_messages->create( $values);
				if(is_null($id)) {
					throw new Exception ("Error while creating message.");

				}
				$upload_errors = $this->_do_upload($id);
				if(!empty($upload_errors) && !$values['content']) {
					$this->internal_messages->delete( $id); //cleanup
					$error_str = @implode("|", $upload_errors);
					loge( "Ajax_im: add - File upload errors: ". $error_str);
					throw new Exception ( "No message inputted or error while uploading file: ".$error_str);
				}
				$im = $this->internal_messages->get_by_pk($id);


				if($im) {
					$im->read_user_ids = array();
					$im->reply_to_im = null;
					if($im->reply_to_message_id) {
						$im->reply_to_im = $this->internal_messages->get_by_pk($im->reply_to_message_id);
						if($im->reply_to_im) {
							$im->reply_to_im->sender_first_name = $this->users->get_first_name($im->reply_to_im->user_id);
						}
					}

				}

				respond_success($this->load->view('im/message_out_block', array('im' =>$im), TRUE));

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}


		respond_error($this->load->view('im/message_out_error_block', $data, TRUE));
	}

	function delete() {
		$data = get_page_data();

		$id = $this->input->post('id');
		$data['im'] = ($id != '') ? $this->internal_messages->get_by_pk($id) : null;

		if (is_null($data['im']) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if ( $data['im']->user_id !=  get_user_id()) {
			return respond_error('You cannot delete other messages.');
		}

		try {
			im_delete_message($data['im']);
		}
		catch (exception $excep) {
			return respond_error($excep->getMessage());
		}

		return respond_success();
	}

	function hide() {
		$data = get_page_data();

		$id = $this->input->post('id');
		$data['im'] = ($id != '') ? $this->internal_messages->get_by_pk($id) : null;

		if (is_null($data['im']) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if ( $data['im']->user_id ==  get_user_id()) {
			return respond_error('You cannot hide your messages, try deleting it.');
		}

		try {
			im_hide_message($id, get_user_id());
		}
		catch (exception $excep) {
			return respond_error($excep->getMessage());
		}

		return respond_success();
	}

	function toggle_redirect_alert() {
		$this->load->library('auth_util');

		$flag = $this->auth_util->get_redirect_im_alert();
		$new_flag = ($flag == VALUE_YES) ? VALUE_NO : VALUE_YES;
		$this->auth_util->set_redirect_im_alert($new_flag);


		return respond_success($new_flag);
	}


	private function _do_upload($id) {
		$data = get_page_data();

		$errors = array();

		if(!isset($_FILES["files"]) || count($_FILES["files"]) <= 0) {
			$errors[] =  "No file selected.";
			return $errors;
		}
		$n = 0;
		$original_file_names = array();
		foreach ($_FILES['files']['tmp_name'] as $key => $value) {
			$tmp_name = $_FILES['files']['tmp_name'][$key];
			$original_file_name = $_FILES['files']['name'][$key];

			$ext = pathinfo($original_file_name,PATHINFO_EXTENSION);
			$file_size = $_FILES['files']['size'][$key];


			$error = validate_im_attachment_upload($original_file_name, $ext, $file_size);
			if($error) {
				return array($error);
			}

			$src_folder =  dirname($tmp_name).DIRECTORY_SEPARATOR;
			$src_name = basename($tmp_name);
			$dest_folder = get_im_uploads_folder();



			$src_file = $tmp_name;

			$dest_file_name = strtolower("$id-$n.$ext") ;
			$dest_file = $dest_folder . $dest_file_name;

			if (!file_exists($dest_folder)) {
				mkdir($dest_folder, 0770, true);
			}

			if (file_exists($dest_file)) {
				@ unlink($dest_file);
			}

			rename($src_file, $dest_file);
			$original_file_names[] = $original_file_name;
			$n++;

		}

		$this->internal_messages->update($id, array('original_file_names'=>@implode(",", $original_file_names)));

		return $errors;
	}
	function check_message_alert () {
		$data = get_page_data();
		$for_user_id = get_user_id();
		$for_group_ids =  $this->internal_message_groups->get_user_group_ids($for_user_id);

		try {

		 $last_login_ts  = $this->users->get_last_login_ts(get_user_id());
		 $im = $this->internal_messages->get_latest_any_message($for_user_id, $for_group_ids, $last_login_ts);
		 if($im && $this->internal_message_reads->get_is_read($im->id, $for_user_id)) {
			 $im= null;
		 }
		 $from_user_id = "";
		 $for_group_id = "";
			if(!is_null($im)) {
				if($im->to_group_id) {
					$for_group_id =  $im->to_group_id;
					$im->sender_full_name = $this->users->get_full_name($im->user_id);
					$im->sender_full_name .= " ~ ".$this->internal_message_groups->get_name($for_group_id);
				}
				else  {
					$from_user_id = $im->user_id;
					$im->sender_full_name = $this->users->get_full_name($from_user_id);
				}


			}
			$total_unread = im_count_unread_all($for_user_id);

			$alert_block = $this->load->view('im/im_alert', array('im' =>$im), TRUE);
			$unread_count = json_encode(array('for_group_id' => $for_group_id, 'from_user_id' => $from_user_id, 'total_unread' => $total_unread));
			respond_success_multiple($alert_block, $unread_count);
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}


		respond_error("ERROR: ".@implode("<br/>", $data['errors']));

	}

	function check_incoming_message_from_user_or_group() {
		$data = get_page_data();
		$selected_user_id = $this->input->post('selected_user_id');
		$selected_group_id = $this->input->post('selected_group_id');

		$alert_interval_seconds = intval($this->config->item("im_alert_interval_seconds"));
		$last_alert_ts = time() - 2*$alert_interval_seconds;

		$read_status_blocks = array();

		try {
			$for_user_id = get_user_id();
			$last_login_ts = $this->users->get_last_login_ts($for_user_id);

			$im =null;
			if($selected_user_id) {

				$im = $this->internal_messages->get_latest_user_message_unread($for_user_id,  $last_login_ts, $selected_user_id);
				if($im) {
					im_set_message_read($im->id, $for_user_id);
				}

				 $read_status_blocks= $this->_get_read_message_status_blocks ($for_user_id, $last_alert_ts, $selected_user_id, "");


			}
			else if($selected_group_id) {

				$latest_group_im = $this->internal_messages->get_latest_group_message_for_user($for_user_id,  $last_login_ts, $selected_group_id);
				if($latest_group_im && !$this->internal_message_reads->get_is_read($latest_group_im->id, $for_user_id)) {
					$im = $latest_group_im;
					im_set_message_read($im->id, $for_user_id);
				}

				$read_status_blocks= $this->_get_read_message_status_blocks ($for_user_id, $last_alert_ts, "",  $selected_group_id);


			}
			if($im) {
				$im->reply_to_im = null;
				if($im->reply_to_message_id) {
					$im->reply_to_im = $this->internal_messages->get_by_pk($im->reply_to_message_id);
					if($im->reply_to_im) {
						$im->reply_to_im->sender_first_name = $this->users->get_first_name($im->reply_to_im->user_id);
					}
				}
			}



			$message_in_block = $this->load->view('im/message_in_block', array('im' =>$im), TRUE);


		//	$user_list_update_json =  json_encode(im_get_user_and_group_list_updates($for_user_id,  time() - 2*$alert_interval_seconds));

 		  $message_updates_json = json_encode(array("read_status_blocks" => $read_status_blocks, "list_updates" =>im_get_user_and_group_list_updates($for_user_id,  $last_alert_ts)));

			respond_success_multiple($message_in_block, $message_updates_json);
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		respond_error($this->load->view('im/message_in_error_block', $data, TRUE));

	}

	function get_reply_to_message_block() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$im = $id ? $this->internal_messages->get_by_pk($id) : null;
		if (is_null($im) ) {
			loge("get_reply_to_message_block, error: Invalid dataset identifier ");
			return respond_error('Something failed, invalid message identifier.');
		}
		$im->sender_first_name = $this->users->get_first_name($im->user_id);
		return respond_success($this->load->view('im/reply_to_message_block', array('im' =>$im), TRUE));
	}

	function set_message_read () {
		$data = get_page_data();
		$id = $this->input->post('id');
		$im = $id ? $this->internal_messages->get_by_pk($id) : null;

		if (is_null($im) ) {
			loge("set_message_read, error: Invalid dataset identifier ");
			return respond_error('Invalid dataset identifier.');
		}

		im_set_message_read ($id, get_user_id());


		return respond_success();
	}

	function respond_thumbs_up () {
		$data = get_page_data();
		$id = $this->input->post('id');
		$im = $id ? $this->internal_messages->get_by_pk($id) : null;

		if (is_null($im) ) {
			loge("respond_thumbs_up, error: Invalid dataset identifier ");
			return respond_error('Invalid dataset identifier.');
		}
		$values = array();
		$values['user_id'] = get_user_id();
		if($im->to_group_id) {
			$values['to_group_id'] = $im->to_group_id;
		}
		else {
			$values['to_user_id'] = $im->user_id;
		}


		$values['content'] = "[[thumbs-up]]";
		$values['sent_ts'] = time();

		$this->internal_messages->create($values);


		im_set_message_read ($id, get_user_id());

		return respond_success();
	}
	function _get_read_message_status_blocks ($for_user_id, $ts_since, $selected_user_id,  $selected_group_id) {
		$ret = array();
		$read_message_ids = $selected_user_id ? $this->internal_message_reads->list_read_user_message_ids($for_user_id,  $ts_since, $selected_user_id)
		: $this->internal_message_reads->list_read_group_message_ids($for_user_id,  $ts_since, $selected_group_id);

		foreach ($read_message_ids as $read_message_id) {
			$read_im = $this->internal_messages->get_by_pk($read_message_id, array('id', 'sent_ts', 'to_user_id'));
			if($read_im) {
				$read_user_ids = $selected_user_id ? array($read_im->to_user_id): $this->internal_message_reads->list_read_user_ids($read_im->id);
				$block = array();
				$block['internal_message_id'] = $read_im->id;
				$block['read_status_block'] = $this->load->view('im/read_status_block', array('to_group_id'=>$selected_group_id, 'read_user_ids'=>$read_user_ids,'sent_ts'=>$read_im->sent_ts), true);
				$ret[] = $block;
			}

		}
		return $ret;
	}


}

/* End of file ajax_im.php */
