<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on December 19, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_label extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_admin(true);
		 $this->load->model('label_templates');
		 $this->load->model('orders');
		 $this->load->model('items');
		 $this->load->helper('label');

		 $this->load->library('form_validation');
		 $this->load->library('user_validation');

		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }

	 function print_label() {
 		$data = get_page_data();


 		$this->form_validation->set_rules('order_id', 'job number', $this->config->item('print_label_order_id_rules'));
 		//$this->form_validation->set_rules('product_name', 'products', $this->config->item('print_label_product_name_rules'));
 		$this->form_validation->set_rules('label_template_id[]', 'label template', $this->config->item('print_label_template_id_rules'));


 		try {
 			if ($this->form_validation->run()) { // validation ok

				 $order_id =  $this->input->post('order_id');
				 $label_template_ids =  $this->input->post('label_template_id[]');
				 //respond_error(print_r( $this->input->post('label_template_id[]'), true));

 				 label_set_order_label_template_ids($order_id, $label_template_ids);

 				respond_export_and_reload(site_url('admin/label/export_to_print/'.$order_id));

 			}
 		} catch (exception $excep) {
 			$data['errors'][] = $excep->getMessage();
 		}
		$data['label_templates'] = $this->label_templates->list_records();
 		respond_success($this->load->view('admin/label/print_label_dlg', $data, TRUE));
 	}

	function print_labels() {
		respond_export_and_reload(site_url('admin/label/export_to_print_multiple/'));

	}



	function set_label_template() {
		 $order_id = $this->input->post('order_id');
		 $label_template_ids = $this->input->post('label_template_ids');
		 //return respond_error(print_r($label_template_ids, true));
		 if(!$order_id) {
			  return respond_error("Something failed, order identifier not found.");
		 }
		 label_set_order_label_template_ids($order_id, $label_template_ids);
		 respond_success();
	}
/*
	 function get_order_product_names() {
		 $order_id = $this->input->post('order_id');
		 if(!$order_id) {
			 	loge("Ajax_label: get_order_product_names - Error  Something failed, order identifier not found.");
			  return respond_error("");
		 }
		 try {
			 $part_names = $this->items->list_order_part_names($order_id);
			 respond_success(@implode(", ", $part_names));

		 } catch (exception $excep) {
			 loge("Ajax_label: get_order_product_names - Error  ".$excep->getMessage());
			 respond_error("");
		 }
		 return respond_success();
	 }
	 */

	 function get_label_template_select_options() {

		 $order_id = $this->input->post('order_id');
		 if(!$order_id) {
			 	loge("Ajax_label: get_label_template_select_box - Error  Something failed, order identifier not found.");
			  return respond_error("");
		 }
		 try {
			 $label_templates = label_get_matching_label_templates($order_id);

			 respond_success($this->load->view('admin/label/label_template_select_options', array('label_templates'=>$label_templates), TRUE));

		 } catch (exception $excep) {
			 loge("Ajax_label: get_label_template_select_box - Error  ".$excep->getMessage());
			 respond_error("");
		 }
		 return respond_error("");
	 }




 }

/* End of file Ajax_label.php */
