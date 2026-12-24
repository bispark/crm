<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on June 01, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_customer_info extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('users');
		$this->load->model('customers');
		$this->load->model('platforms');
		$this->load->model('linked_accounts');
		$this->load->helper('mailchimp');
		$this->load->helper('cloudtalk');
		$this->load->helper('fixably');
		$this->load->model('call_logs');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($customer_id) {
		$data = get_page_data();
		$data['customer_id'] = $customer_id;
		$data['customer'] =  $this->customers->get_by_pk($customer_id);
		if(is_null($data['customer'])) {
				respond_error("Something failed, customer details can not be found.");
		}

		$data['show_review_section'] = get_show_review_section($data['customer']->account_type);


		$data["selected_customer_company"] = $this->session->userdata("selected_customer_company");




		$data['users'] = $this->users->list_active_user_names();
		array_unshift($data['users'],"");
		$data['platforms'] = $this->platforms->list_names();
		array_unshift($data['platforms'],"");



  //	$this->form_validation->set_rules('job_title', 'job title', $this->config->item('customer_info_job_title_rules'));
		$this->form_validation->set_rules('account_manager', 'account manager', $this->config->item('customer_info_account_manager_rules'));
		$this->form_validation->set_rules('platform', 'platform', $this->config->item('customer_info_platform_rules'));

		$this->form_validation->set_rules('feedback_obtainer', 'feeback obtainer', $this->config->item('customer_info_feedback_obtainer_rules'));
		$this->form_validation->set_rules('feedback_date', 'feedback date', $this->config->item('customer_info_feedback_date_rules'));
		$this->form_validation->set_rules('review_received_date', 'review received date', $this->config->item('customer_info_review_received_date_rules'));


		$this->form_validation->set_rules('product_review', 'product review', $this->config->item('customer_info_product_review_rules'));

		//$this->form_validation->set_rules('next_contact_date', 'next contact date', $this->config->item('customer_info_next_contact_date_rules'));
		$this->form_validation->set_rules('phone2', 'alternative contact number', $this->config->item('customer_info_phone2_rules'));



		if($data['show_review_section']) {
			$this->form_validation->set_rules('last_performance_review_date', 'last performance review date', $this->config->item('customer_info_last_performance_review_date_rules'));
			$this->form_validation->set_rules('next_performance_review_date', 'next performance review date', $this->config->item('customer_info_next_performance_review_date_rules'));

		}

		$this->form_validation->set_rules('account_review_completed', 'account review completed', "trim|numeric");
		$this->form_validation->set_rules('welcome_call_completed', 'welcome call completed', "trim|numeric");

		$this->form_validation->set_rules('has_linkedin_profile', 'linkedin profile', "trim|numeric");

		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();
				//$values['job_title'] = $this->input->post('job_title');
				$values['account_manager'] = $this->input->post('account_manager');
				$values['platform'] = $this->input->post('platform');
				//yyyy-mm-dd
				$values['feedback_obtainer'] = $this->input->post('feedback_obtainer');
				$values['product_review'] = $this->input->post('product_review');

				$values['feedback_date'] = $this->input->post('feedback_date');
				$values['review_received_date'] = $this->input->post('review_received_date');
				$values['phone2'] = $this->input->post('phone2');

				if($data['show_review_section']) {
					$values['last_performance_review_date'] = $this->input->post('last_performance_review_date');
					$values['next_performance_review_date'] = $this->input->post('next_performance_review_date');
				}

				$values['account_review_completed'] = $this->input->post('account_review_completed') ? VALUE_YES : VALUE_NO;
				$values['welcome_call_completed'] = $this->input->post('welcome_call_completed') ? VALUE_YES : VALUE_NO;

				$values['has_linkedin_profile'] = $this->input->post('has_linkedin_profile');

/*
				if($values['account_review_completed'] == VALUE_YES) {
					$values['account_review_date'] = date("Y-m-d H:i:s");
				} */
				if($values['account_review_completed'] == VALUE_YES && $data["customer"]->account_review_ts > 0) {
					$values['welcome_call_ts'] = $data["customer"]->account_review_ts + 4*24*60*60;
				}



				$this->customers->update($customer_id, $values);



				if($values['phone2']) {
					$this->call_logs->update_customer_id_by_phone_approx($values['phone2'], $customer_id);
					if (ENVIRONMENT == 'production') {
							update_cloudtalk_contact($customer_id);
					}

				}


				if(isset($values['welcome_call_ts']) || isset($values['account_review_completed']) ||  isset($values['welcome_call_completed'])) {

					try {
	          $mc_resp = export_customer_to_mc($customer_id);
						if(!$mc_resp || !isset($mc_resp->status)) {
	           logi("ajax_info/edit: invalid response from export_customer_to_mc");
	          }
						else {
								update_unsubscription_status_from_mc_response($data['customer']->email, $mc_resp);
						}


	        }
	        catch (Exception $e) {
	          loge("Error in ajax_customer_info/edit: ".$e->getMessage());
	        }
				}

				$data['message'] = 'Customer details updated successfully.';



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('customer/info/customer_info_dlg', $data, TRUE));
	}


	function edit_linked_account($customer_id) {
		$data = get_page_data();
		$data['customer_id'] = $customer_id;
		$data['customer'] =  $this->customers->get_by_pk($customer_id);
		if(is_null($data['customer'])) {
				respond_error("Something failed, customer details can not be found.");
		}

		if($this->linked_accounts->get_is_child_id($customer_id)) {
				respond_error("Something failed, customer Id $customer_id can not be linked.");
		}


  	$this->form_validation->set_rules('linked_customer_id', 'linked customer id', $this->config->item('customer_info_linked_customer_id_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$linked_customer_id = $this->input->post('linked_customer_id');

				if($this->linked_accounts->get_is_child_id($linked_customer_id) || $this->linked_accounts->get_is_parent_id($linked_customer_id)) {
					respond_error("Customer Id $linked_customer_id is already linked.");
				}
				if ($linked_customer_id ==  $customer_id) {
					respond_error("Can not link with self.");
				}

				$this->linked_accounts->create(array('parent_id' => $customer_id, 'child_id' => $linked_customer_id));

				set_flash_message('Customer linked accounts updated successfully.');

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('customer/info/linked_account_dlg', $data, TRUE));
	}

 function delete_linked_account() {
	 $data = get_page_data();



	 $id = $this->input->post('id');
	 $data['linked_account'] = ($id != '') ? $this->linked_accounts->get_by_pk($id) : null;

	 if (is_null($data['linked_account']) ) {
		 return respond_error('Invalid dataset identifier.');
	 }



	 if (!$this->linked_accounts->delete(
				$id
		 )) {
		 return  respond_error('Error while deleting the linked account.');
	 }

	 set_flash_message('Linked account deleted successfully.');



	 return respond_success();
 }

 function create_new_fixably_order() {
	 $data = get_page_data();



	 $customer_id = $this->input->post('customer_id');

	 if (!$this->customers->get_is_id_exists($customer_id))  {
		 return respond_error('Invalid customer identifier.');
	 }
	 try {
		 $order_id = fixably_create_new_order($customer_id);
		 return respond_success($order_id);

	 }
	 catch (exception $excep) {
 		return  respond_error('Error while creating order: '.$excep->getMessage());

 	}

 }



}

/* End of file ajax_customer_info.php */
