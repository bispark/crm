<?php
/*
 * Created on May 08, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Fleet_detail extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->library('form_validation');
     $this->load->library('user_validation');
     $this->load->model('fleet_details');
     $this->load->helper('fleet_detail');


     $error_delimiters = get_error_delimiters();
     $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

     //do not change this, object pointed to  form_obj is used by form_error helper!
     $this->form_validation = $this->user_validation;

   }


   public function index() {
     $data =get_page_data();
     $data['selected_mi'] = 'fleet_detail';


     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';
     $data['filter_haulier'] = '';
     $data['filter_make'] = '';

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {

         $this->session->set_userdata('fleet_detail_filter_haulier', "");
         $this->session->set_userdata('fleet_detail_filter_make', "");

       }
       else {

       $filter_haulier = $this->input->post("filter_haulier");
       $this->session->set_userdata('fleet_detail_filter_haulier', $filter_haulier);

       $filter_make = $this->input->post("filter_make");
       $this->session->set_userdata('fleet_detail_filter_make', $filter_make);
     }
     }

     $filter_haulier = $this->session->userdata('fleet_detail_filter_haulier');
     $filter_make = $this->session->userdata('fleet_detail_filter_make');

     if ($filter_haulier) {
       $data['filter_haulier'] = $filter_haulier;
     }

     if ($filter_make) {
       $data['filter_make'] = $filter_make;
     }

     $uris = array('fleet_detail', 'index', 'page');
     $customer_id = "";
     $data = fleet_detail_get_data($data, $uris, $customer_id, $filter_haulier, $filter_make);

     $data['haulier_count_assoc'] = $this->fleet_details->get_haulier_count_assoc();
     $data['make_count_assoc'] = $this->fleet_details->get_make_count_assoc();

     $data['script_block'] = $this->load->view('fleet_detail/script', array(), true);
     $data['upload_block'] = $this->load->view('fleet_detail/upload_block', $data, true);
     $data['filter_block'] = $this->load->view('fleet_detail/filter_block', $data, true);
     $data['page'] = $this->load->view('fleet_detail/list_fleet_details', $data, true);
     $this->_load($data);
   }

   function upload() {
     $this->load->helper('import');

     $data =get_page_data();
     $data['selected_mi'] = 'fleet_detail';
     $rules = 'trim';
     if(empty($_FILES['fleet_detail_csv']['name'])) {
       $rules = 'trim|required';
     }
     $this->form_validation->set_rules('fleet_detail_csv', 'Fleet details file in CSV format', $rules);


     try {
       if ($this->form_validation->run()) { // validation ok

         if(!isset($_FILES['fleet_detail_csv']) || $_FILES['fleet_detail_csv']['size'] <= 0) {
           throw new Exception ("Invalid file or the file is empty");
         }

         $message = validate_fleet_detail_csv_upload('fleet_detail_csv');


         if($message) {
           throw new Exception ($message);
         }

         $src_file_path  = $_FILES['fleet_detail_csv']['tmp_name'];

         $original_file_name = $_FILES['fleet_detail_csv']['name'];

         $error_messages = import_fleet_details_csv($src_file_path);

          if(!empty($error_messages)) {
            throw new Exception ("Error while importing the file: $original_file_name <br> ".@implode(",<br>", $error_messages));
          }


         set_flash_message("File  $original_file_name imported successfully.");


       }
     } catch (exception $excep) {
       $data['errors'][] = $excep->getMessage();
       $is_error = true;
       set_flash_message("Something failed: ".$excep->getMessage(), $is_error);
     }

      redirect('fleet_detail');

   }


    function download_sample_csv() {
      download_sample_csv(IMPORT_SAMPLES_PATH, 'fleet-info-sample.csv');
    }

 }
