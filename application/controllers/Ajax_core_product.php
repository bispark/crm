<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on October 24, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_core_product extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_logged_in();
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('core_product_groups');
		$this->load->model('core_products');
		$this->load->model('parts');
		$this->load->helper('core_product');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

	function edit($id = '') {
		$data = get_page_data();

		$data['core_product'] = $id ?  $this->core_products->get_by_pk($id) : null;

		$data['edit_action'] = $data['core_product'] ?  true : false;



		$part_code_rules =   $this->config->item('core_product_part_code_rules');
		if($data['edit_action']) {
			$part_code_rules =   $this->config->item('core_product_edit_part_code_rules');
		}

		$this->form_validation->set_rules('part_code', 'CVE part code', $part_code_rules);

		$this->form_validation->set_rules('core_product_group_id', 'core product group', $this->config->item('core_product_group_id_rules'));
		$this->form_validation->set_rules('location', 'location', $this->config->item('core_product_location_rules'));
		$this->form_validation->set_rules('note', 'note', $this->config->item('core_product_note_rules'));

		$this->form_validation->set_rules('purchase_condition_id', 'purchase condition', 'trim');
		$this->form_validation->set_rules('is_tested', 'tested', 'trim');

		if($data['edit_action']) {
			//	$this->form_validation->set_rules('is_completed', 'completed', 'trim');
		}



		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$part_code = $this->input->post('part_code');
				$values['part_id'] = $this->parts->get_id_by_code($part_code);
				if(!$values['part_id']) {
					throw new Exception ("No such part code exists ~  $part_code ");
				}

				$values['core_product_group_id'] = $this->input->post('core_product_group_id');
				$values['location'] = $this->input->post('location');
				//	$values['note'] = $this->input->post('note');
				$values['is_tested'] = $this->input->post('is_tested');
				$values['purchase_condition_id'] = $this->input->post('purchase_condition_id');




				if (!$data['edit_action']) {

					$ret = $this->core_products->create($values);
					if(!$ret) {
						throw new Exception ("Error while creating core product");
					}
					$data['message'] = 'Core product created successfully.';
				}
				else {
					//	$values['is_completed'] = $this->input->post('is_completed');
					$this->core_products->update($id, $values);
					$data['message'] = 'Core product updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$data['core_product_groups'] = $this->core_product_groups->list_records('name', 'asc');

		respond_success($this->load->view('core_product/core_product_dlg', $data, TRUE));
	}

	function edit_job_ber($id = '') {
		$data = get_page_data();

		$data['core_product'] = $id ?  $this->core_products->get_by_pk($id) : null;

		if(is_null($data['core_product'])) {
			respond_error("No such core product found.");
		}

		$this->form_validation->set_rules('is_ber', 'BER - Beyond repair', 'trim');

		$is_ber =  $this->input->post('is_ber');
		$order_id_rules = $this->config->item('core_product_order_id_rules');
		$note_rules = $this->config->item('core_product_note_rules');
		if($is_ber) {
			$note_rules = $note_rules."|required";
		}
		if(!$is_ber) {
			$order_id_rules = $order_id_rules."|required";
		}


		$this->form_validation->set_rules('order_id', 'job #', $order_id_rules);
		$this->form_validation->set_rules('note', 'note', $note_rules);




		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();
				$values['note'] = $this->input->post('note');
				$values['is_ber'] = $this->input->post('is_ber') ? VALUE_YES: VALUE_NO;
				$values['order_id'] = $this->input->post('order_id');
				if($values['order_id']) {
					$values['is_completed'] = VALUE_YES;
				}

				$this->core_products->update($id, $values);
				if($values['order_id']) {
					core_product_update_fixably($values['order_id']);
				}

				$data['message'] = 'Core product updated successfully.';


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}



		respond_success($this->load->view('core_product/assign_job_ber_dlg', $data, TRUE));
	}



	function delete() {
		$data = get_page_data();


		$id = $this->input->post('id');

		if (!$this->core_products->get_is_core_product_id_exists($id)) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->core_products->delete(
			$id
		)) {
			return  respond_error('Error while deleting the core product.');
		}

		set_flash_message('Core product  deleted successfully.');
		return respond_success();
	}


	function toggle_core_product_completed() {
		$core_product_id = $this->input->post('core_product_id');
		if(!$core_product_id) {
			return  respond_error('Invalid core product identifier.');
		}
		$is_completed = $this->core_products->get_is_completed($core_product_id);


		$new_value = $is_completed ? VALUE_NO: VALUE_YES;

		$this->core_products->update($core_product_id, array('is_completed'=> $new_value));
		return respond_success($new_value);
	}

	function toggle_show_hide_filter() {
		$session_key = $this->input->post('session_key');
		if(!$session_key) {
			return  respond_error('Invalid session_key.');
		}
		$session_val = $this->session->userdata($session_key);


		$new_value = $session_val ==  VALUE_NO ? VALUE_YES: VALUE_NO;

		 $this->session->set_userdata($session_key, $new_value);
		return respond_success($new_value);
	}


}

/* End of file ajax_core_product.php */
