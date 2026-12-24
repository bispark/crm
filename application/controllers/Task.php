<?php
/*
 * Created on February 02, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Task extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
   }


   public function index()
   {

     $this->load->model('tasks');
     $data =get_page_data();
     $data['selected_mi'] = 'task';
     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';

     $page = 1;


     $uris = array('task', 'index', 'page');
     $items_per_page =  get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('task_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('task_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('task_sort_col');
     $sort_order = $this->session->userdata('task_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;
     $filter_user_id = get_is_admin() ? '': get_user_id();

     $data['records'] = $this->tasks->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filter_user_id);

     $total_rows = $this->tasks->count_records($filter_user_id);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block'] = $this->load->view('task/script', array(), true);
     $data['page'] = $this->load->view('task/list_tasks', $data, true);
     $this->_load($data);
   }

 }
