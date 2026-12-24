<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 22, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */



 class User_validation extends CI_Form_validation {
	 var $ci;
	 function __construct($rules = array ()) {
		 parent :: __construct($rules);
		 $this->ci = & get_instance();
		 $this->ci->load->model('users');
		 $this->ci->load->model('suppliers');
		 $this->ci->load->model('contacts');
		 $this->ci->load->model('email_flows');
		 $this->ci->load->model('email_flow_templates');
		 $this->ci->load->model('catalog_flows');
		 $this->ci->load->model('catalog_flow_templates');
		 $this->ci->load->model('orders');
		 $this->ci->load->model('products');
		 $this->ci->load->model('parts');
		 $this->ci->load->model('linked_products');
		 $this->ci->load->model('email_blocks');
		 $this->ci->load->model('platforms');
		 $this->ci->load->model('part_groups');
		 $this->ci->load->model('core_product_groups');
		 $this->ci->load->model('core_products');
		 $this->ci->load->model('callback_result_tags');
		 $this->ci->load->model('leadinfo_tag_urls');
		 $this->ci->load->model('message_templates');
		 $this->ci->load->model('chatgpt_prompt_templates');
		 $this->ci->load->model('label_templates');
		 $this->ci->load->model('customers');
		 $this->ci->load->model('enquiries');
		 $this->ci->load->model('marketing_leads');
		 $this->ci->load->model('campaigns');
		 $this->ci->load->model('followup_requests');

		 $this->ci->load->model('linked_accounts');
		 $this->ci->load->model('vq_leads');
		 $this->ci->load->model('catalog_request_reasons');
		 $this->ci->load->model('internal_message_groups');
		 $this->ci->load->helper('subscription');

		 $this->ci->load->database();
		 $this->ci->load->config('common');



	 }

	 function unique_email($str) {
		 if ((strlen($str) > 0) AND $this->ci->users->get_is_email_exists($str)) {
			 $this->set_message('unique_email', 'Email address already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function new_unique_supplier_email($str) {

		 $current_email = $this->ci->input->post('current_email');
		 if ($current_email && $current_email == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->suppliers->get_is_email_exists($str)) {
			 $this->set_message('new_unique_supplier_email', 'Email address already in use.');
			 return FALSE;
		 }
		 return TRUE;


	 }

	 function new_unique_contact_email($str) {

		 $current_email = $this->ci->input->post('current_email');
		 if ($current_email && $current_email == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->contacts->get_is_email_exists($str)) {
			 $this->set_message('new_unique_contact_email', 'Email address already in use.');
			 return FALSE;
		 }

		 if ((strlen($str) > 0) AND $this->ci->customers->get_is_email_exists($str)) {
			 $this->set_message('new_unique_contact_email', 'Email address already in use by a customer.');
			 return FALSE;
		 }

		 if ((strlen($str) > 0) AND $this->ci->enquiries->get_is_email_exists($str)) {
			 $this->set_message('new_unique_contact_email', 'Email address already in use by an enquiry.');
			 return FALSE;
		 }
		 return TRUE;


	 }

	 function new_unique_contact_phone($str) {

		 $current_phone = $this->ci->input->post('current_phone');
		 if ($current_phone && $current_phone == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->contacts->get_is_phone_matching($str)) {
			 $this->set_message('new_unique_contact_phone', 'Phone number already in use.');
			 return FALSE;
		 }

		 if ((strlen($str) > 0) AND $this->ci->customers->get_is_phone_matching($str)) {
			 $this->set_message('new_unique_contact_phone', 'Phone number already in use by a customer.');
			 return FALSE;
		 }

		 if ((strlen($str) > 0) AND $this->ci->enquiries->get_is_phone_matching($str)) {
			 $this->set_message('new_unique_contact_phone', 'Phone number already in use by an enquiry.');
			 return FALSE;
		 }
		 return TRUE;


	 }

	 function new_unique_email_flow_name($str) {

		 $current_name = $this->ci->input->post('current_name');
		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->email_flows->get_is_name_exists($str)) {
			 $this->set_message('new_unique_email_flow_name', 'Name already in use.');
			 return FALSE;
		 }
		 return TRUE;


	 }

	 function new_unique_catalog_flow_name($str) {

		 $current_name = $this->ci->input->post('current_name');
		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->catalog_flows->get_is_name_exists($str)) {
			 $this->set_message('new_unique_catalog_flow_name', 'Name already in use.');
			 return FALSE;
		 }
		 return TRUE;


	 }
	 function new_unique_email_flow_template_priority($input_priority_str) {

		 $current_priority = $this->ci->input->post('current_priority');

		 $email_flow_id = $this->ci->input->post('email_flow_id');


		 if ($current_priority && $current_priority == $input_priority_str) {
			 return TRUE;
		 }
		 if ((strlen($input_priority_str) > 0) AND $this->ci->email_flow_templates->get_is_priority_exists($email_flow_id, $input_priority_str)) {
			 $this->set_message('new_unique_email_flow_template_priority', 'Priority already in use.');
			 return FALSE;
		 }
		 return TRUE;


	 }

	 function new_unique_catalog_flow_template_priority($input_priority_str) {

		 $current_priority = $this->ci->input->post('current_priority');

		 $catalog_flow_id = $this->ci->input->post('catalog_flow_id');


		 if ($current_priority && $current_priority == $input_priority_str) {
			 return TRUE;
		 }
		 if ((strlen($input_priority_str) > 0) AND $this->ci->catalog_flow_templates->get_is_priority_exists($catalog_flow_id, $input_priority_str)) {
			 $this->set_message('new_unique_catalog_flow_template_priority', 'Priority already in use.');
			 return FALSE;
		 }
		 return TRUE;


	 }





	 function new_unique_campaign_name($str) {

		 $current_name = $this->ci->input->post('current_name');
		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->campaigns->get_is_name_exists($str)) {
			 $this->set_message('new_unique_campaign_name', 'Name already in use.');
			 return FALSE;
		 }
		 return TRUE;


	 }

	 function unique_leadinfo_tag($str) {
		 if ((strlen($str) > 0) AND $this->ci->leadinfo_tag_urls->get_is_tag_exists($str)) {
			 $this->set_message('unique_leadinfo_tag', 'Leadinfo tag already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function unique_callback_result_tag_name($str) {
		 if ((strlen($str) > 0) AND $this->ci->callback_result_tags->get_is_name_exists($str)) {
			 $this->set_message('unique_callback_result_tag_name', 'Callback result tag already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }
	 function unique_catalog_request_reason_name($str) {
		 if ((strlen($str) > 0) AND $this->ci->catalog_request_reasons->get_is_name_exists($str)) {
			 $this->set_message('unique_catalog_request_reason_name', 'Catalogue request reason already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }


	 function new_unique_internal_message_group_name($str) {

	 	$current_name = $this->ci->input->post('current_name');
	 	if ($current_name && $current_name == $str) {
	 		return TRUE;
	 	}

	 	if ((strlen($str) > 0) AND $this->ci->internal_message_groups->get_is_name_exists($str)) {
	 		$this->set_message('new_unique_internal_message_group_name', 'Name already in use.');
	 		return FALSE;
	 	}
	 	return TRUE;


	 }



	 function unique_platform_name($str) {
		 if ((strlen($str) > 0) AND $this->ci->platforms->get_is_name_exists($str)) {
			 $this->set_message('unique_platform_name', 'Platform name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }



	 function new_unique_part_group_name($str) {
		 $current_name = $this->ci->input->post('current_name');
		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->part_groups->get_is_name_exists($str)) {
			 $this->set_message('new_unique_part_group_name', 'Name already in use.');
			 return FALSE;
		 }
		 return TRUE;
	 }

	 function new_unique_core_product_group_name($str) {
		 $current_name = $this->ci->input->post('current_name');
		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->core_product_groups->get_is_name_exists($str)) {
			 $this->set_message('new_unique_core_product_group_name', 'Name already in use.');
			 return FALSE;
		 }
		 return TRUE;
	 }

	 function new_unique_email($str) {
		 $current_email = $this->ci->input->post('current_email');
		 if ($current_email && $current_email == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->users->get_is_email_exists($str)) {
			 $this->set_message('new_unique_email', 'Email address already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }


	 function unique_part_number($str) {
		 if ((strlen($str) > 0) AND $this->ci->products->get_is_part_number_exists($str)) {
			 $this->set_message('unique_part_number', 'Part number already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }



	 function new_unique_part_number($str) {
		 $current_part_number = $this->ci->input->post('current_part_number');
		 if ($current_part_number && $current_part_number == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->products->get_is_part_number_exists($str)) {
			 $this->set_message('new_unique_part_number', 'Part number already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function valid_core_product_group_id($str) {
		 if ( !$this->ci->core_product_groups->get_is_core_product_group_id_exists($str)) {
 			$this->set_message('valid_core_product_group_id', 'No such core product group exists.');
 			return FALSE;
 		}
 		return TRUE;
	 }

/*
	 function unique_core_product_part_number($str) {
		if ((strlen($str) > 0) AND $this->ci->core_products->get_is_part_number_exists($str)) {
			$this->set_message('unique_core_product_part_number', 'Part number already in use.');
			return FALSE;
		}
		return TRUE;

	}

	function new_unique_core_product_part_number($str) {
		$current_part_number = $this->ci->input->post('current_part_number');
		if ($current_part_number && $current_part_number == $str) {
			return TRUE;
		}
		if ((strlen($str) > 0) AND $this->ci->core_products->get_is_part_number_exists($str)) {
			$this->set_message('new_unique_core_product_part_number', 'Part number already in use.');
			return FALSE;
		}
		return TRUE;

	}
	*/

	 function unique_message_template_name($str) {
		 if ((strlen($str) > 0) AND $this->ci->message_templates->get_is_name_exists($str)) {
			 $this->set_message('unique_message_template_name', 'Template name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function new_unique_message_template_name($str) {
		 $current_name = $this->ci->input->post('current_name');
		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->message_templates->get_is_name_exists($str)) {
			 $this->set_message('new_unique_message_template_name', 'Template name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function unique_chatgpt_prompt_template_name($str) {
		 if ((strlen($str) > 0) AND $this->ci->chatgpt_prompt_templates->get_is_name_exists($str)) {
			 $this->set_message('unique_chatgpt_prompt_template_name', 'Template name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function new_unique_chatgpt_prompt_template_name($str) {
		 $current_name = $this->ci->input->post('current_name');
		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->chatgpt_prompt_templates->get_is_name_exists($str)) {
			 $this->set_message('new_unique_chatgpt_prompt_template_name', 'Template name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }


	 function unique_label_template_name($str) {
		 if ((strlen($str) > 0) AND $this->ci->label_templates->get_is_name_exists($str)) {
			 $this->set_message('unique_label_template_name', 'Template name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }


	 function new_unique_label_template_name($str) {
		 $current_name = $this->ci->input->post('current_name');

		 if ($current_name && $current_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->label_templates->get_is_name_exists($str)) {
			 $this->set_message('new_unique_label_template_name', 'Template name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }


	 function valid_part_code($str) {

		 if(!$this->ci->parts->get_is_code_exists($str)) {
			 $this->set_message('valid_part_code', "No such part exists.");
			 return FALSE;
		 }
 	 	return TRUE;
	 }

	 function valid_parts_number($str) {

	 	if(!$this->ci->parts->get_is_part_number_exists($str)) {
	 		$this->set_message('valid_parts_number', "No such part exists.");
	 		return FALSE;
	 	}
	  return TRUE;
	 }

	function valid_part_number_pattern($str) {
		$str = str_replace("*", "", $str);
		if($this->ci->parts->count_by_part_number_pattern($str) <= 0) {
			$this->set_message('valid_part_number_pattern', "No parts found.");
			return FALSE;
		}
	 return TRUE;
	}

	function unique_label_part_number($str) {

	 if ((strlen($str) > 0) AND $this->ci->label_templates->get_is_part_number_exists($str)) {
		 $this->set_message('unique_label_part_number', 'Part number already in use1.');
		 return FALSE;
	 }
	 return TRUE;

 }
/*
	 function new_unique_label_part_number_with_wildcard($str) {
		 if(str_contains($str, "*")) {
			 return TRUE;
		 }
		 $current_part_number = $this->ci->input->post('current_part_number');

		 if ($current_part_number && $current_part_number == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->label_templates->get_is_part_number_exists($str)) {
			 $this->set_message('new_unique_label_part_number_with_wildcard', 'Part number  already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }
	 */

	 function new_unique_label_part_number($str) {

		 $current_part_number = $this->ci->input->post('current_part_number');

		 if ($current_part_number && $current_part_number == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->label_templates->get_is_part_number_exists($str)) {
			 $this->set_message('new_unique_label_part_number', 'Part number  already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function valid_customer_id($str) {
		 if (!$str || !$this->ci->customers->get_is_id_exists($str)) {
			 $this->set_message('valid_customer_id', 'No such customer number found.');
			 return FALSE;
		 }
		 return TRUE;
	 }
	 function valid_enquiry_id($str) {
		  $enquiry_id = get_enquiry_id_from_formatted($str);
		 if (!$enquiry_id || !$this->ci->enquiries->get_is_id_exists($enquiry_id)) {
			 $this->set_message('valid_enquiry_id', 'No such enquiry number found.');
			 return FALSE;
		 }
		 return TRUE;
	 }

	 function valid_cemc_id($str) {
		 if(!$str) {
			 return TRUE;
		 }

		 if ($this->ci->customers->get_is_id_exists($str)) {
			 $customer_id = $str;
			 $exclude = $this->ci->customers->get_exclude_value($customer_id);
			 if($exclude == VALUE_YES) {
				 $this->set_message('valid_cemc_id', 'Customer is in report exclusion list.');
				 return FALSE;

			 }
			 return TRUE;
		 }
		 $enquiry_id = get_enquiry_id_from_formatted($str);
		 if ($this->ci->enquiries->get_is_id_exists($enquiry_id)) {
			 return TRUE;
		 }

		 $marketing_lead_id = get_marketing_lead_id_from_formatted($str);
		 if ($this->ci->marketing_leads->get_is_id_exists($marketing_lead_id)) {
			 return TRUE;
		 }
		 $contact_id = get_contact_id_from_formatted($str);
		 if ($this->ci->contacts->get_is_id_exists($contact_id)) {
			 return TRUE;
		 }

		 $this->set_message('valid_cemc_id', 'No such customer or enquiry or marketing lead or contact Id found.');
		 return FALSE;
	 }
	 function valid_multiple_cemc_ids($str) {
		 $cemc_ids = get_multiple_cemc_ids($str);
		 $invalid_ids =  array();
		 $excluded_customer_ids = array();
		 foreach ($cemc_ids as $str) {
			 if ($this->ci->customers->get_is_id_exists($str)) {
				 $customer_id = $str;
				 $exclude = $this->ci->customers->get_exclude_value($customer_id);
				 if($exclude == VALUE_YES) {
					 $excluded_customer_ids[] = $str;
					 continue;
				 }
			 }
			 if (!$this->ci->customers->get_is_id_exists($str)) {
				 $enquiry_id = get_enquiry_id_from_formatted($str);
				 if (!$this->ci->enquiries->get_is_id_exists($enquiry_id)) {
					 $marketing_lead_id = get_marketing_lead_id_from_formatted($str);
					 if (!$this->ci->marketing_leads->get_is_id_exists($marketing_lead_id)) {
						 $contact_id = get_contact_id_from_formatted($str);
						 if (!$this->ci->contacts->get_is_id_exists($contact_id)) {
							 $invalid_ids[] = $str;
						 }


					 }

				 }
			 }
		 }
		 if(empty($invalid_ids) && empty($excluded_customer_ids)) {
			 return TRUE;
		 }

		 $error_message = "";
		 if(!empty($excluded_customer_ids)) {
			 $error_message = "Customer in report exclusion list ~ ".@implode(", ", $excluded_customer_ids). ".";
		 }
		 if(!empty($invalid_ids)) {
			 $error_message .= '<br>No such customer or enquiry or marketing lead  or contact Id found. ~ '.@implode(", ", $invalid_ids). ".";
		 }

		 $this->set_message('valid_multiple_cemc_ids', $error_message);
		 return FALSE;
	 }



	 function valid_optional_order_id($str) {
		 if ($str && !$this->ci->orders->get_is_id_exists($str)) {
			 $this->set_message('valid_optional_order_id', 'No such order number found.');
			 return FALSE;
		 }
		 return TRUE;
	 }

	 function valid_order_id($str) {
		 if ($str && !$this->ci->orders->get_is_id_exists($str)) {
			 $this->set_message('valid_order_id', 'No such order number found.');
			 return FALSE;
		 }
		 return TRUE;
	 }


	 function comma_separated_part_number_or_pattern_rules($str) {
		 $part_number_or_patterns = @explode(",", $str);
		 $part_number_or_patterns = array_filter(array_map('trim', $part_number_or_patterns)); //remove empty values
		 foreach ($part_number_or_patterns as $part_number_or_pattern) {
			 $part_number_or_pattern = str_replace("*","", $part_number_or_pattern);
			 if(!$this->ci->parts->get_is_part_number_or_pattern_exists($part_number_or_pattern)) {
				 $this->set_message('comma_separated_part_number_or_pattern_rules', "No such part number ($part_number_or_pattern) exists.");
				 return FALSE;
			 }
		 }

 	 		return TRUE;
	 }

	 function valid_part_number($str) {
		 if(!$this->ci->products->get_is_part_number_exists($str)) {
			 $this->set_message('valid_part_number', "No such product exists.");
			 return FALSE;
		 }
 	 	return TRUE;
	 }




	 function valid_part_numbers($str) {
		 $part_numbers = @explode(",", $str);
		 $part_numbers = array_filter(array_map('trim', $part_numbers)); //remove empty values
		 $parent_product_id =  $this->ci->input->post('parent_product_id');
		 $parent_part_number = $parent_product_id ? $this->ci->products->get_part_number_by_id($parent_product_id) : null;
		 if(is_null($parent_part_number)) {
			 $this->set_message('valid_part_numbers', "No such product found: $parent_product_id");
			 return FALSE;
		 }
		 $parent_part_category =  $this->ci->products->get_category_by_id($parent_product_id);
		 foreach ($part_numbers as $part_number) {

			 if($parent_part_number ==  $part_number ) {
				 $this->set_message('valid_part_numbers', "You can not add $parent_part_number to self.");
				 return FALSE;
			 }
			 $child_product = $this->ci->products->get_by_part_number($part_number);
			 if(is_null($child_product)) {
				 $this->set_message('valid_part_numbers', "No such product/part found: $part_number");
				 return FALSE;
			 }

			 if($child_product->category != $parent_part_category) {
					 $this->set_message('valid_part_numbers', "Product category does not match: $parent_part_category / {$child_product->category}");
					 return FALSE;
			 }

			 if($this->ci->linked_products->get_is_child_id($child_product->id)) {
				 $this->set_message('valid_part_numbers', "Thism part number ($part_number) is already linked.");
				 return FALSE;
			 }
		 }
		  return TRUE;
	 }



	 function unique_followup_request_order_id($str) {
		 $current_order_id = $this->ci->input->post('current_order_id');

		 if ($current_order_id && $current_order_id == $str) {
			 return TRUE;
		 }

		 if (strlen($str) > 0) {
			 if(!$this->ci->followup_requests->get_is_order_id_exists($str)) {
				 return TRUE;
			 }

		 }
		 $this->set_message('unique_followup_request_order_id', 'A follow up request already exists for this order.');
		 return FALSE;

	 }


	 function unique_link_id($str) {
		 $parent_customer_id = $this->ci->input->post('parent_customer_id');
		 if (!$parent_customer_id ||  !$str) {
			 $this->set_message('unique_link_id', "Invalid customer ids.  $str");
			 return FALSE;
		 }
		 if ($parent_customer_id ==  $str) {
			 $this->set_message('unique_link_id', "Can not link with self.");
			 return FALSE;
		 }

		 if ($this->ci->linked_accounts->get_is_child_id($parent_customer_id) ) {
			 $this->set_message('unique_link_id', "Customer Id $parent_customer_id can not be linked.");
			 return FALSE;
		 }

		 if ($this->ci->linked_accounts->get_is_child_id($str) || $this->ci->linked_accounts->get_is_parent_id($str)) {
			 $this->set_message('unique_link_id', "Customer Id $str already linked.");
			 return FALSE;
		 }



		 return TRUE;

	 }

	 function unique_vq_lead_customer_id($str) {

		 $vq_lead_id  = $this->ci->input->post('vq_lead_id');

		 $vq_lead = $this->ci->vq_leads->get_by_pk($vq_lead_id);
		 if($vq_lead && $str) {
			 if($this->ci->vq_leads->get_is_customer_id_exists($str)) {
				 if($vq_lead->customer_id != $str) {
					 $this->set_message('unique_vq_lead_customer_id', "Customer number $str is already assigned to a different lead.");
					 return FALSE;
				 }
			 }

		 }

		 return TRUE;
	 }

	 function unique_email_block_name($str) {
		 if ((strlen($str) > 0) AND $this->ci->email_blocks->get_is_email_block_name_exists($str)) {
			 $this->set_message('unique_email_block_name', 'Block name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }



	 function new_unique_email_block_name($str) {
		 $current_email_block_name = $this->ci->input->post('current_name');

		 if ($current_email_block_name && $current_email_block_name == $str) {
			 return TRUE;
		 }
		 if ((strlen($str) > 0) AND $this->ci->email_blocks->get_is_email_block_name_exists($str)) {
			 $this->set_message('new_unique_email_block_name', 'Block name already in use.');
			 return FALSE;
		 }
		 return TRUE;

	 }

	 function valid_customer_or_enquiry_phone($str) {
		 if (strlen($str) > 0) {
			 if($this->ci->customers->get_is_phone_exists($str)) {
				 return TRUE;
			 }
			 if($this->ci->enquiries->get_is_phone_exists($str)) {
				 return TRUE;
			 }
		 }
		 $this->set_message('valid_customer_or_enquiry_phone', 'No customer or enquiry is having this phone number.');
		 return FALSE;

	 }
	 function unique_phone2($str) {
		 $current_phone2 = $this->ci->input->post('current_phone2');
		 if ($current_phone2 && $current_phone2 == $str) {
			 return TRUE;
		 }
		 if (strlen($str) > 0) {
			 if(!$this->ci->customers->get_is_phone_exists($str)) {
				 return TRUE;
			 }

		 }
		 $this->set_message('unique_phone2', 'This number is already assigned to a customer.');
		 return FALSE;

	 }



	 function valid_customer_or_enquiry_or_contact_phone_approx($str) {
		 if (strlen($str) > 0) {
			 if($this->ci->customers->get_is_phone_matching($str)) {
				 return TRUE;
			 }
			 if($this->ci->enquiries->get_is_phone_matching($str)) {
				 return TRUE;
			 }

			 if($this->ci->contacts->get_is_phone_matching($str)) {
				 return TRUE;
			 }
		 }
		 $this->set_message('valid_customer_or_enquiry_or_contact_phone_approx', 'No customer, enquiry, or contact is having this phone number.&nbsp;&nbsp; <a href="#" class="btn btn-primary btn-sm mt-2 edit_contact_btn" data-id="" data-phone="'.$str.'">Add New Contact</a>');
		 return FALSE;

	 }


	 function valid_no_space ($str) {
		 if (!$str || preg_match('/\s/',$str)) {
			 $this->set_message('valid_no_space', 'Spaces not allowed.');
			 return FALSE;
		 }
		 return TRUE;

	 }


	 function valid_alpha($str) {
		 $word_arr = explode(' ', $str);

		 foreach ($word_arr as $word) {
			 if ((strlen($word) > 0) AND !ctype_graph($word)) {
				 $this->set_message('valid_alpha', 'Invalid characters.');
				 return FALSE;
			 }
		 }

		 return TRUE;
	 }

	 function positive_number($str) {
		 $num = intval($str);
		 if($num < 0 ) {
			 $this->set_message('positive_number', 'Number should be positive.');
			 return FALSE;
		 }


		 return TRUE;
	 }

	 function valid_phone($str) {

		 $val = str_replace(array (
			 '-',
			 '(',
			 ')',
			 '+'
		 ), '', $str);

		 if (strlen($val) < 10) {
			 $this->set_message('valid_phone', 'Invalid phone number.');
			 return FALSE;
		 }

		 if (!preg_match("/^([-0-9_ ])+$/i", $val)) {
			 $this->set_message('valid_phone', 'Invalid characters.');
			 return FALSE;
		 }

		 /*
		 $expr = "\+(9[976]\d|8[987530]\d|6[987]\d|5[90]\d|42\d|3[875]\d|
2[98654321]\d|9[8543210]|8[6421]|6[6543210]|5[87654321]|
4[987654310]|3[9643210]|2[70]|7|1)\d{1,14}$";
	}
	if(!preg_match($regex, $str)) {
		$this->set_message('valid_phone', "Invalid phone number/format.");
		return FALSE;
	}*/

		 return TRUE;
	 }



	 //calendar display remains dd/mm/yyyy, but value is yyyy-mm-dd
	 function valid_date_y_m_d($ymd_str) {
		 $ymd_str = trim($ymd_str);
		 if ($ymd_str == '') {
			 return TRUE;
		 }

		 if (substr_count($ymd_str, '-') == 2) {
			 list ($y,$m,$d) = explode('-', $ymd_str);
			 if (checkdate($m, $d, sprintf('%04u', $y))) {
				 return TRUE;
			 }
		 }

		 $this->set_message('valid_date', 'Invalid date, please try dd/mm/yyyy. ');
		 return FALSE;

	 }

	 function valid_date($dmy_str) {
		 $dmy_str = trim($dmy_str);
		 if ($dmy_str == '') {
			 return TRUE;
		 }

		 if (substr_count($dmy_str, '/') == 2) {
			 list ($d, $m, $y) = explode('/', $dmy_str);
			 if (checkdate($m, $d, sprintf('%04u', $y))) {
				 return TRUE;
			 }
		 }

		 $this->set_message('valid_date', 'Invalid date, please try dd/mm/yyyy. ');
		 return FALSE;

	 }



	 function valid_password_match ($confirm_password) {
		 $password = $this->ci->input->post('password');
		 if(!$password && !$confirm_password) {
			 return TRUE;
		 }
		 if ( $password != $confirm_password) {
			 $this->set_message('valid_password_match', 'This field does not match the password field.');
			 return FALSE;
		 }



		 return TRUE;

	 }
	 function max_chars($str, $max_digits) {
		 $len = strlen($str);
		 if ($len > $max_digits) {
			 $msg = sprintf('This field can not exceed %s characters in length', $max_digits);
			 $this->set_message('max_chars', $msg);
			 return FALSE;
		 }
		 return TRUE;
	 }

	 function max_value($str, $max_val) {
		 $val = intval($str);
		 if ($val > $max_val) {
			 $msg = sprintf('This value can not exceed %s.', $max_val);
			 $this->set_message('max_value', $msg);
			 return FALSE;
		 }
		 return TRUE;
	 }

	 function valid_subscription ($email) {
		 if(!$email) {
			 $this->set_message('valid_subscription', "Input valid email.");
			 return FALSE;
		 }

		 if(get_is_email_unsubscribed ($email)) {
			 $this->set_message('valid_subscription', "$email is unsubscribed.");
			 return FALSE;

		 }

		 return TRUE;

	 }

	 function valid_recipient_email($str) {
		 $this->ci->load->helper('campaign');
		 if(!$str) {
			 $this->set_message('valid_recipient_email', "Input comma or newline separated emails...");
			 return FALSE;
		 }
		 $emails = get_campaign_recipient_emails($str);
		 foreach ($emails as $email) {
			 if(get_is_email_unsubscribed ($email)) {
				 $this->set_message('valid_recipient_email', "$email is unsubscribed.");
				 return FALSE;
			 }
			 if(!$this->ci->customers->get_is_email_exists($email) && !$this->ci->enquiries->get_is_email_exists($email)) {
				 $this->set_message('valid_recipient_email', "Invalid customer or enquiry email ~ $email .");
				 return FALSE;
			 }
		 }
		 return TRUE;
	 }



 }

/* Location: ./system/libraries/User_validation.php */
