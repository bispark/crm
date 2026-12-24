<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 13, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_short_message_attachment extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('short_message_attachments');
		$this->load->helper('fixably');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

	function upload_to_fixably($id="") {
		$data = get_page_data();
		$data['short_message_attachment'] =  $id ? $this->short_message_attachments->get_by_pk($id) : null;

		//can not be moved to try block as the dialog template expects non-null vq_lead
		if(is_null($data['short_message_attachment'])) {
				respond_error("Something failed, attachment details can not be found.");
		}

		if($data['short_message_attachment']->uploaded_order_id) {
				respond_error("Already uploaded to Fixably.");
		}

		$attachment_file_path = get_sm_attachment_path($data['short_message_attachment']);
		if(!$attachment_file_path) {
			throw new Exception ("No media attachment files found.");
		}


  	$this->form_validation->set_rules('uploaded_order_id', 'order number', $this->config->item('short_message_attachment_uploaded_order_id_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$order_id = $this->input->post('uploaded_order_id');
/*
				$this->load->helper('im');

			  $href_url = 'https://localhost/~mhegde/crm/short_message/view_message/'.$data['short_message_attachment']->short_message_id;
				$whatsapp_icon_url = IMAGE_URL."whatsapp.png";
				$whatsapp_icon = "<img src=\"$whatsapp_icon_url\" width=\"60px\" />";
			  $message = im_encode_html_image("$whatsapp_icon <a   href=\"$href_url\" alt =\"whatsapp message\" ><i  class=\"bi bi-arrow-up-right-square\"></i> </a>");

			  im_post_to_group ("service chat", $message);
				return;
*/


				if(fixably_attach_order_file($order_id, $attachment_file_path)) {

					$this->short_message_attachments->update($data['short_message_attachment']->id, array('uploaded_order_id' => $order_id));
					if(str_starts_with($data['short_message_attachment']->content_type, "image")) {
						$note_txt = 'Simple WhatsApp Image Uploaded';

						$fixably_note_id = fixably_create_order_note($order_id, $note_txt);
						if(!$fixably_note_id) {
							loge("upload_to_fixably: error while creating upload note.");
						}
					}

				}

				set_flash_message("Uploaded to Fixably order# $order_id successfully.");

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('short_message/upload_to_fixably_order_dlg', $data, TRUE));
	}


}


/* End of file Ajax_short_message_attachment.php */
