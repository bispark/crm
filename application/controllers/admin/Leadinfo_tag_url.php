<?php
/*
 * Created on June 06, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Leadinfo_tag_url extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('leadinfo_tag_urls');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'leadinfo_tag_url';
    $data['sort_col'] = 'tag';
		$data['sort_order'] = 'asc';


		$data['records'] = $this->leadinfo_tag_urls->list_records( 0, "", $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->leadinfo_tag_urls->count_records();

    $data['script_block'] = $this->load->view('admin/leadinfo_tag_url/script', array(), true);
		$data['page'] = $this->load->view('admin/leadinfo_tag_url/list_leadinfo_tag_urls', $data, true);


		$this->_load($data);
	}


  function add() {
    $data = get_page_data();
    $data['selected_mi'] = 'leadinfo_tag_url';
		$this->form_validation->set_rules('tag', 'tag', $this->config->item('leadinfo_tag_url_tag_rules'));
    $this->form_validation->set_rules('url', 'url', $this->config->item('leadinfo_tag_url_url_rules'));

		try {
			if ($this->form_validation->run()) { // validation ok

        $ret = $this->leadinfo_tag_urls->create(array('tag'=>$this->input->post('tag'), 'url'=>$this->input->post('url')));

        if(!$ret) {
          throw new Exception ("Error while creating leadinfo tag url");
        }

        $data['message'] = 'Leadinfo tag/url created successfully.';

				set_flash_message($data['message']);

				redirect('admin/leadinfo_tag_url');
      }


		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		return $this->index();

  }

  function delete ($id= "") {
    $data = get_page_data();
    $data['selected_mi'] = 'leadinfo_tag_url';

    $data['leadinfo_tag_url'] = ($id != '') ? $this->leadinfo_tag_urls->get_by_pk($id) : null;

    $msg = "";

    if (is_null($data['leadinfo_tag_url']) ) {

      $msg = 'Error while deleting the leadinfo tag/url. No such dataset exists.';
    }
    else {
      if (!$this->leadinfo_tag_urls->delete($id )) {
        $msg = 'Error while deleting the leadinfo tag/url.';
      }

    }



    if(!$msg) {
      $msg = 'Leadinfo tag/url deleted successfully.';
    }
    set_flash_message($msg);
    redirect ('admin/leadinfo_tag_url');

  }
}
