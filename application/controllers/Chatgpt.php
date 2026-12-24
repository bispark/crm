<?php
/*
* Created on April 25, 2026
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');



class Chatgpt extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_non_engineer_logged_in();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('chatgpt_queries');
    $this->load->model('chatgpt_prompt_directions');
    $this->load->helper('chatgpt');


    $error_delimiters = get_error_delimiters();
    $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

    //do not change this, object pointed to  form_obj is used by form_error helper!
    $this->form_validation = $this->user_validation;

  }


  public function index() {
    $data =get_page_data();
    $data['selected_mi'] = 'chatgpt';

    $this->form_validation->set_rules('chatgpt_prompt_direction_text', 'prompt direction', $this->config->item('chatgpt_prompt_direction_text_rules'));
    $this->form_validation->set_rules('query', 'query', $this->config->item('chatgpt_query_rules'));

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      try {
        if ($this->form_validation->run()) { // validation ok

          $values = array ();
          $values['user_id'] = get_user_id();

          $values['chatgpt_prompt_direction_text'] = $this->input->post('chatgpt_prompt_direction_text', TRUE);
          $values['query'] = $this->input->post('query', TRUE);

          $prompt = $values['chatgpt_prompt_direction_text']."\n".$values['query'];
          $values['response'] = chatgpt_get_response($prompt);

          $id = $this->chatgpt_queries->create($values);
          if(is_null($id )) {
            throw new Exception ("Error while creating the query.");
          }
          redirect('chatgpt/view_response/'.$id);

        }
      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

    }

    $data = $this->_list_query_records($data);

    $data['chatgpt_prompt_directions'] = $this->chatgpt_prompt_directions->list_records('text', 'asc') ;



    $data['query_dlg_block'] =$this->load->view('chatgpt/query_dlg_block', $data, true);

    $data['page'] = $this->load->view('chatgpt/main', $data, true);

    $this->_load($data);
  }

  function view_response($chatgpt_query_id="") {
    $data =get_page_data();
    $data['selected_mi'] = 'chatgpt';

    $data['chatgpt_query'] = ($chatgpt_query_id != '') ? $this->chatgpt_queries->get_by_pk($chatgpt_query_id) : null;
    if(is_null($data['chatgpt_query'])) {
      set_flash_message("No such query found.");
      redirect('chatgpt/index');
    }

    $data['script_block'] = $this->load->view('chatgpt/script', array(), true);
    $data['page'] = $this->load->view('chatgpt/view_response', $data, true);

    $this->_load($data);
  }

  function _list_query_records($data) {
    $data['sort_col'] = 'id';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array( 'chatgpt', 'index', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('chatgpt_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('chatgpt_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('chatgpt_sort_col');
    $sort_order = $this->session->userdata('chatgpt_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }



    $offset = $page - 1;
    $user_id = get_is_admin() ? "" : get_user_id();

    $data['chatgpt_queries'] = $this->chatgpt_queries->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $user_id);




    $total_rows = $this->chatgpt_queries->count_records($user_id);

    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['chatgpt_queries']) -1;


    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;
    $data['total_rows'] = $total_rows;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;

    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['script_block'] = $this->load->view('chatgpt/script', array(), true);
    $data['queries_table_block'] =$this->load->view('chatgpt/queries_table_block', $data, true);
    return $data;
  }

}
