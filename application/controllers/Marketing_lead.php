<?php
/*
 * Created on January 28, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Marketing_lead extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->library('form_validation');
     $this->load->library('user_validation');
     $this->load->model('marketing_leads');
     $this->load->model('import_logs');

     $error_delimiters = get_error_delimiters();
     $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

     //do not change this, object pointed to  form_obj is used by form_error helper!
     $this->form_validation = $this->user_validation;

   }


   public function index() {
     $data =get_page_data();
     $data['selected_mi'] = 'marketing_lead';

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata('marketing_lead_search_text', "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata('marketing_lead_search_text', $search_text? trim($search_text): '');
       }

     }

     $data["search_text"] = $this->session->userdata('marketing_lead_search_text');

     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';

     $page = 1;


     $uris = array('marketing_lead', 'index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('marketing_lead_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('marketing_lead_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('marketing_lead_sort_col');
     $sort_order = $this->session->userdata('marketing_lead_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;


     $exclude_completed = !get_is_admin();
     $data['records'] = $this->marketing_leads->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"], $exclude_completed);

     $total_rows = $this->marketing_leads->count_records($data["search_text"], $exclude_completed);

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block'] = $this->load->view('marketing_lead/script', array(), true);
     $data['search_block'] = $this->load->view('marketing_lead/search_block', $data, true);
     $data['page'] = $this->load->view('marketing_lead/list_marketing_leads', $data, true);
     $this->_load($data);
   }
   function search() {
     $this->session->set_userdata('marketing_lead_search_text', $this->session->userdata('global_search_text'));
     $this->index();
   }

   function notes($marketing_lead_id="") {
     $this->load->model('marketing_lead_notes');
     $data =get_page_data();
     $data['selected_mi'] = 'marketing_lead';
     $data['marketing_lead'] =  $marketing_lead_id ? $this->marketing_leads->get_by_pk($marketing_lead_id) : null;
     if(is_null($data['marketing_lead'])) {
       set_flash_message('Invalid marketing lead dataset.');
       redirect('marketing_lead/index');
     }


     $data['sort_col'] = 'modified';
     $data['sort_order'] = 'desc';

     $page = 1;

     $uris = array( 'marketing_lead', 'notes',  $marketing_lead_id,  'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('marketing_lead_notes_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('marketing_lead_notes_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('marketing_lead_notes_sort_col');
     $sort_order = $this->session->userdata('marketing_lead_notes_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;

     $callback_required = "";

     $data['records'] = $this->marketing_lead_notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$callback_required,$marketing_lead_id);



     $data['total_rows'] = $this->marketing_lead_notes->count_records($callback_required, $marketing_lead_id);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;
     $data['script_block'] = $this->load->view('marketing_lead/notes/script_notes', array(), true);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['page'] = $this->load->view('marketing_lead/notes/list_notes', $data, true);
     $this->_load($data);
   }

   function upload() {
     $data =get_page_data();
     $data['selected_mi'] = 'marketing_lead';
     $rules = 'trim';
     if(empty($_FILES['marketing_lead_csv']['name'])) {
       $rules = 'trim|required';
     }
     $this->form_validation->set_rules('marketing_lead_csv', 'Enquiry file in CSV format', $rules);


     try {
       if ($this->form_validation->run()) { // validation ok

         if(!isset($_FILES['marketing_lead_csv']) || $_FILES['marketing_lead_csv']['size'] <= 0) {
           throw new Exception ("Invalid file or the file is empty");
         }

         $message = validate_marketing_lead_csv_upload('marketing_lead_csv');


         if($message) {
           throw new Exception ($message);
         }

         $src_file_path  = $_FILES['marketing_lead_csv']['tmp_name'];


         $dest_file_name = time().'_'.$_FILES['marketing_lead_csv']['name'] ;
         $dest_folder = get_crm_temp_folder();

         if (!file_exists($dest_folder)) {
           mkdir($dest_folder, 0770, true);
         }

         $dest_file_path  = $dest_folder.$dest_file_name;

         if (file_exists($dest_file_path)) {
           @ unlink($dest_file_path);
         }

         @rename($src_file_path, $dest_file_path);


         if (!file_exists($dest_file_path)) {
           throw new Exception ('Error while copying the file upload.');
          }
          @chmod($dest_file_path, 0777);
          $values = array();
          $values['file_name'] = $dest_file_name;
          $values['status_id'] = Import_logs::PENDING;


          if(is_null($this->import_logs->create($values))) {
            throw new Exception ('Error while registering the file upload.');
          }


         set_flash_message("File  {$_FILES['marketing_lead_csv']['name']} uploaded successfully. Import is pending.");
         redirect('marketing_lead');

       }
     } catch (exception $excep) {
       $data['errors'][] = $excep->getMessage();
     }


     $data['import_logs'] = $this->import_logs->list_records(0, '', 'modified', 'desc');
     $data['total_rows'] = $this->import_logs->count_records();
     $data['script_block'] = $this->load->view('marketing_lead/script', array(), true);
     $data['import_logs_block'] = $this->load->view('marketing_lead/import_logs_block', $data, true);

     $data['page'] = $this->load->view('marketing_lead/list_import_logs', $data, true);
     $this->_load($data);
   }


    function download_sample_csv() {
      download_sample_csv(IMPORT_SAMPLES_PATH, 'marketing-leads-export-sample.csv');
    }

   function view_import_error($import_log_id='') {
     $import_log = $import_log_id ? $this->import_logs->get_by_pk($import_log_id) : null;
     if(is_null($import_log)) {
       set_flash_message("Invalid import log identifier.");
       redirect('marketing_lead/import_logs');

     }
     $error_file_name = str_replace('.csv', '-ERROR.txt', $import_log->file_name);
     header("Cache-Control: public");
     header("Content-Description: File Transfer");
     header('Content-disposition: attachment; filename=' . $error_file_name);
     header("Content-type: application/text");
     header("Content-Transfer-Encoding: binary");
     header('Content-Length: ' . strlen($import_log->error));
     echo $import_log->error;
     exit();


   }



 }
