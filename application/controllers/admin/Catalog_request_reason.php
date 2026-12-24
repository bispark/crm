<?php
/*
 * Created on July 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Catalog_request_reason extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('catalog_request_reasons');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'catalog_request_reason';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';


		$data['records'] = $this->catalog_request_reasons->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->catalog_request_reasons->count_records();

    $data['script_block'] = $this->load->view('admin/catalog_request_reason/script', array(), true);
		$data['page'] = $this->load->view('admin/catalog_request_reason/list_catalog_request_reasons', $data, true);


		$this->_load($data);
	}


  function add() {
    $data = get_page_data();
    $data['selected_mi'] = 'catalog_request_reason';
		$this->form_validation->set_rules('name', 'name', $this->config->item('catalog_request_reason_name_rules'));

		try {
			if ($this->form_validation->run()) { // validation ok

        $ret = $this->catalog_request_reasons->create(array('name'=>$this->input->post('name')));

        if(!$ret) {
          throw new Exception ("Error while creating catalogue request reason");
        }

        $data['message'] = 'Catalogue request reason created successfully.';

				set_flash_message($data['message']);

				redirect('admin/catalog_request_reason');
      }


		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		return $this->index();

  }

  function delete ($id= "") {
    $data = get_page_data();
    $data['selected_mi'] = 'catalog_request_reason';

    $data['catalog_request_reason'] = ($id != '') ? $this->catalog_request_reasons->get_by_pk($id) : null;

    $msg = "";

    if (is_null($data['catalog_request_reason']) ) {

      $msg = 'Error while deleting the catalogue request reason. No such dataset exists.';
    }
    else {
      if (!$this->catalog_request_reasons->delete($id )) {
        $msg = 'Error while deleting the catalogue request reason.';
      }

    }



    if(!$msg) {
      $msg = 'Catalogue request reason deleted successfully.';
    }
    set_flash_message($msg);
    redirect ('admin/catalog_request_reason');

  }
}
