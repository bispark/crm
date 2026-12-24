<?php
/*
 * Created on February 01, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Missed_opportunity extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->model('missed_opportunities');
   }


   public function index()
   {
     $data =get_page_data();
     $data['selected_mi'] = 'missed_opportunity';

     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';

     $page = 1;


     $uris = array( 'missed_opportunity','index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('missed_opportunity_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('missed_opportunity_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('missed_opportunity_sort_col');
     $sort_order = $this->session->userdata('missed_opportunity_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }
    


     $offset = $page - 1;


     $data['records'] = $this->missed_opportunities->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);


     $data['total_rows'] = $this->missed_opportunities->count_records( );


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['script_block'] = $this->load->view('missed_opportunity/script', array(), true);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


     $data['page'] =   $this->load->view('missed_opportunity/list_missed_opportunities', $data, true);

     $this->_load($data);
   }



 }
