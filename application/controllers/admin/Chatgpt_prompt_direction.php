<?php
/*
 * Created on August 12, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Chatgpt_prompt_direction extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('chatgpt_prompt_directions');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'chatgpt_prompt_direction';
    $data['sort_col'] = 'text';
		$data['sort_order'] = 'asc';


		$data['records'] = $this->chatgpt_prompt_directions->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->chatgpt_prompt_directions->count_records();

    $data['script_block'] = $this->load->view('admin/chatgpt_prompt_direction/script', array(), true);
		$data['page'] = $this->load->view('admin/chatgpt_prompt_direction/list_chatgpt_prompt_directions', $data, true);


		$this->_load($data);
	}


  function add() {
    $data = get_page_data();
    $data['selected_mi'] = 'chatgpt_prompt_direction';
		$this->form_validation->set_rules('text', 'prompt direction', $this->config->item('chatgpt_prompt_direction_text_rules'));

		try {
			if ($this->form_validation->run()) { // validation ok

        $ret = $this->chatgpt_prompt_directions->create(array('text'=>$this->input->post('text')));

        if(!$ret) {
          throw new Exception ("Error while adding ChatGPT prompt direction.");
        }

        $data['message'] = 'ChatGPT prompt direction added successfully.';

				set_flash_message($data['message']);

				redirect('admin/chatgpt_prompt_direction');
      }


		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		return $this->index();

  }

  function delete ($id= "") {
    $data = get_page_data();
    $data['selected_mi'] = 'chatgpt_prompt_direction';

    $data['chatgpt_prompt_direction'] = ($id != '') ? $this->chatgpt_prompt_directions->get_by_pk($id) : null;

    $msg = "";

    if (is_null($data['chatgpt_prompt_direction']) ) {

      $msg = 'Error while deleting  ChatGPT prompt direction. No such dataset exists.';
    }
    else {
      if (!$this->chatgpt_prompt_directions->delete($id )) {
        $msg = 'Error while deleting ChatGPT prompt direction.';
      }

    }



    if(!$msg) {
      $msg = 'ChatGPT prompt direction deleted successfully.';
    }
    set_flash_message($msg);
    redirect ('admin/chatgpt_prompt_direction');

  }
}
