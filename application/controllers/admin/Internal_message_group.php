<?php
/*
 * Created on July 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Internal_message_group extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('internal_message_groups');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'internal_message_group';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';


		$data['records'] = $this->internal_message_groups->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->internal_message_groups->count_records();

    $data['script_block'] = $this->load->view('admin/internal_message_group/script', array(), true);
		$data['page'] = $this->load->view('admin/internal_message_group/list_internal_message_groups', $data, true);


		$this->_load($data);
	}


  function add() {
    $data = get_page_data();
    $data['selected_mi'] = 'internal_message_group';
		$this->form_validation->set_rules('name', 'name', $this->config->item('internal_message_group_name_rules'));

		try {
			if ($this->form_validation->run()) { // validation ok

        $ret = $this->internal_message_groups->create(array('name'=>$this->input->post('name'), 'admin_user_id'=>get_user_id()));

        if(!$ret) {
          throw new Exception ("Error while creating internal message group");
        }

        $data['message'] = 'Internal message group created successfully.';

				set_flash_message($data['message']);

				redirect('admin/internal_message_group');
      }


		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		return $this->index();

  }

  function delete ($id= "") {
    $data = get_page_data();
    $data['selected_mi'] = 'internal_message_group';

    $data['internal_message_group'] = ($id != '') ? $this->internal_message_groups->get_by_pk($id) : null;

    $msg = "";

    if (is_null($data['internal_message_group']) ) {

      $msg = 'Error while deleting the internal message group. No such dataset exists.';
    }
    else {
      if (!$this->internal_message_groups->delete($id )) {
        $msg = 'Error while deleting the internal message group.';
      }

    }
    if(!$msg) {
      $msg = 'Internal message group deleted successfully.';
    }
    set_flash_message($msg);
    redirect ('admin/internal_message_group');

  }
}
