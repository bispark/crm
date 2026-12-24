<?php
/*
 * Created on May 27, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Platform extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('platforms');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'platform';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';


		$data['records'] = $this->platforms->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->platforms->count_records();

    $data['script_block'] = $this->load->view('admin/platform/script', array(), true);
		$data['page'] = $this->load->view('admin/platform/list_platforms', $data, true);


		$this->_load($data);
	}


  function add() {
    $data = get_page_data();
    $data['selected_mi'] = 'platform';
		$this->form_validation->set_rules('name', 'name', $this->config->item('platform_name_rules'));

		try {
			if ($this->form_validation->run()) { // validation ok

        $ret = $this->platforms->create(array('name'=>$this->input->post('name')));

        if(!$ret) {
          throw new Exception ("Error while creating platform");
        }

        $data['message'] = 'Platform created successfully.';

				set_flash_message($data['message']);

				redirect('admin/platform');
      }


		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		return $this->index();

  }

  function delete ($id= "") {
    $data = get_page_data();
    $data['selected_mi'] = 'platform';

    $data['platform'] = ($id != '') ? $this->platforms->get_by_pk($id) : null;

    $msg = "";

    if (is_null($data['platform']) ) {

      $msg = 'Error while deleting the platform. No such dataset exists.';
    }
    else {
      if (!$this->platforms->delete($id )) {
        $msg = 'Error while deleting the platform.';
      }

    }



    if(!$msg) {
      $msg = 'Platform deleted successfully.';
    }
    set_flash_message($msg);
    redirect ('admin/platform');

  }
}
