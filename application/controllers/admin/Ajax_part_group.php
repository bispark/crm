<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on September 02, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_part_group extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('part_groups');
		$this->load->model('parts');
		$this->load->model('part_group_vehicle_types');



		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['part_group'] = $id ?  $this->part_groups->get_by_pk($id) : null;

		$data['edit_action'] = $data['part_group'] ?  true : false;




		$this->form_validation->set_rules('name', 'name', $this->config->item('part_group_name_rules'));
		$this->form_validation->set_rules('type_id', 'type', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['name'] = $this->input->post('name');
				$values['type_id'] = $this->input->post('type_id');



				if (!$data['edit_action']) {

					$id = $this->part_groups->create($values);
					if(!$id) {
						throw new Exception ("Error while creating Part group");
					}
					$data['message'] = 'Part group created successfully.';
				}
				else {
					$this->part_groups->update($id, $values);
					$data['message'] = 'Part group updated successfully.';
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/part_group/part_group_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['part_group'] = ($id != '') ? $this->part_groups->get_by_pk($id) : null;

		if (is_null($data['part_group']) ) {
			return respond_error('Invalid dataset identifier.');
		}
		$is_primary = $data['part_group']->type_id == Part_groups::TYPE_PRIMARY;


		if (!$this->part_groups->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Part group.');
		}

		if($is_primary) {
			$this->parts->unset_primary_group_id($id);
		}
		else {
			$this->parts->unset_secondary_group_id($id);
		}

		set_flash_message('Part group records deleted successfully.');
		return respond_success();
	}

	function edit_assign_part_group($cbx_value_key="") {
		$this->load->model('part_groups');
		$this->load->model('parts');
		$this->load->helper('automated');
		$data = get_page_data();

		if(!$cbx_value_key) {
			respond_error("assign_part_group: Invalid inputs.");
		}

		$selected_part_ids = get_selected_entity_ids($cbx_value_key);
		if(empty($selected_part_ids)) {
			respond_error ("No parts selected.");
		}

		$data['primary_part_groups'] = $this->part_groups->list_records('name', 'asc', Part_groups::TYPE_PRIMARY);
		$data['secondary_part_groups'] = $this->part_groups->list_records('name', 'asc', Part_groups::TYPE_SECONDARY);


		$this->form_validation->set_rules('primary_group_id', 'primary part group', 'trim');
		$this->form_validation->set_rules('secondary_group_id', 'secondary part group', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['primary_group_id'] = $this->input->post('primary_group_id');
				$values['secondary_group_id'] = $this->input->post('secondary_group_id');

				$this->parts->bulk_update($selected_part_ids, $values);
				$data['message'] = 'Group assigned successfully.';

				clear_selected_entity_ids($cbx_value_key);

				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/part_group/assign/assign_part_group_dlg', $data, TRUE));
	}


	function edit_vehicle_types($id = '') {
		$data = get_page_data();

		$data['part_group'] = $id ?  $this->part_groups->get_by_pk($id) : null;
		if(is_null(	$data['part_group'])) {
			respond_error("Invalid dataset - no part group found.");
		}
		$data['part_group_vehicle_types'] =  $this->part_group_vehicle_types->get_vehicle_types_by_part_group_id($id);




		$data['vehicle_types'] = get_vehicle_makes();


		$this->form_validation->set_rules('vehicle_type[]', 'vehicle_type', 'trim');




		try {
			if ($this->form_validation->run()) { // validation ok

				$vehicle_types_array = $this->input->post('vehicle_type');
				$this->part_group_vehicle_types->delete_by_part_group_id($id);

				if($vehicle_types_array) {
					foreach ($vehicle_types_array as $vehicle_type) {
						$this->part_group_vehicle_types->create_if_not_exists($id, $vehicle_type);
					}
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/line_item_analysis/part_group_vehicle_types_dlg', $data, TRUE));
	}


}

/* End of file ajax_part_group.php */
