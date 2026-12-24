<?php
/*
 * Created on August 12, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Callback_result_tag extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('callback_result_tags');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'callback_result_tag';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';


		$data['records'] = $this->callback_result_tags->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->callback_result_tags->count_records();

    $data['script_block'] = $this->load->view('admin/callback_result_tag/script', array(), true);
		$data['page'] = $this->load->view('admin/callback_result_tag/list_callback_result_tags', $data, true);


		$this->_load($data);
	}


  function add() {
    $data = get_page_data();
    $data['selected_mi'] = 'callback_result_tag';
		$this->form_validation->set_rules('name', 'name', $this->config->item('callback_result_tag_name_rules'));

		try {
			if ($this->form_validation->run()) { // validation ok

        $ret = $this->callback_result_tags->create(array('name'=>$this->input->post('name')));

        if(!$ret) {
          throw new Exception ("Error while creating callback_result_tag");
        }

        $data['message'] = 'Callback result tag created successfully.';

				set_flash_message($data['message']);

				redirect('admin/callback_result_tag');
      }


		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		return $this->index();

  }

  function delete ($id= "") {
    $data = get_page_data();
    $data['selected_mi'] = 'callback_result_tag';

    $data['callback_result_tag'] = ($id != '') ? $this->callback_result_tags->get_by_pk($id) : null;

    $msg = "";

    if (is_null($data['callback_result_tag']) ) {

      $msg = 'Error while deleting the callback_result_tag. No such dataset exists.';
    }
    else {
      if (!$this->callback_result_tags->delete($id )) {
        $msg = 'Error while deleting the callback_result_tag.';
      }

    }



    if(!$msg) {
      $msg = 'Callback result tag deleted successfully.';
    }
    set_flash_message($msg);
    redirect ('admin/callback_result_tag');

  }
}
