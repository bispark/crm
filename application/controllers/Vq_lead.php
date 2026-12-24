<?php
/*
 * Created on January 27, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Vq_lead extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->model('vq_leads');

   }


   public function index() {
     $data =get_page_data();
     $data['selected_mi'] = 'vq_lead';

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata('vq_lead_search_text', "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata('vq_lead_search_text', $search_text? trim($search_text): '');
       }

     }

     $data["search_text"] = $this->session->userdata('vq_lead_search_text');


     $data['sort_col'] = 'potential_ts';
     $data['sort_order'] = 'desc';

     $page = 1;


     $uris = array('vq_lead', 'index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('vq_lead_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('vq_lead_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('vq_lead_sort_col');
     $sort_order = $this->session->userdata('vq_lead_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;

     $exclude_completed = !get_is_admin();

     $filter = array ('exclude_completed' => $exclude_completed, 'is_potential' => VALUE_YES, 'search_text'=>$data["search_text"]);



     $data['records'] = $this->vq_leads->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filter);

     $total_rows = $this->vq_leads->count_records( $filter);

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block'] = $this->load->view('vq_lead/script', array(), true);
     $data['search_block'] = $this->load->view('vq_lead/search_block', $data, true);
     $data['page'] = $this->load->view('vq_lead/list_vq_leads', $data, true);
     $this->_load($data);
   }
   function search() {
     $this->session->set_userdata('vq_lead_search_text', $this->session->userdata('global_search_text'));
     $this->index();
   }

   function notes($vq_lead_id="") {
     $this->load->model('vq_lead_notes');
     $data =get_page_data();
      $data['selected_mi'] = 'vq_lead';
     $data['vq_lead'] =  $vq_lead_id ? $this->vq_leads->get_by_pk($vq_lead_id) : null;
     if(is_null($data['vq_lead'])) {
       set_flash_message('Invalid vq_lead dataset.');
       redirect('vq_lead/index');
     }


     $data['sort_col'] = 'modified';
     $data['sort_order'] = 'desc';

     $page = 1;

     $uris = array( 'vq_lead', 'notes',  $vq_lead_id,  'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('vq_lead_notes_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('vq_lead_notes_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('vq_lead_notes_sort_col');
     $sort_order = $this->session->userdata('vq_lead_notes_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;

     $callback_required = "";

     $data['records'] = $this->vq_lead_notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$callback_required,$vq_lead_id);



     $data['total_rows'] = $this->vq_lead_notes->count_records($callback_required, $vq_lead_id);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;
     $data['script_block'] = $this->load->view('vq_lead/notes/script_notes', array(), true);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['page'] = $this->load->view('vq_lead/notes/list_notes', $data, true);
     $this->_load($data);
   }



 }
