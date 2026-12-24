<?php
/*
 * Created on July 09, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Order_file extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_admin();
     $this->load->library('form_validation');
     $this->load->library('user_validation');
     //$this->load->model('orders');
     $this->load->model('order_files');
     //$this->load->helper('upload');
     //$this->load->helper('fixably');
     $this->load->helper('order_upload');



     $error_delimiters = get_error_delimiters();
     $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

     //do not change this, object pointed to  form_obj is used by form_error helper!
     $this->form_validation = $this->user_validation;

   }


   public function index() {
     $data =get_page_data();
     $data['selected_mi'] = 'order_file';


     $data['sort_col'] = 'api_ts';
     $data['sort_order'] = 'desc';


     $page = 1;
      $uris = array('admin', 'order_file', 'index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('order_file_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('order_file_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('order_file_sort_col');
     $sort_order = $this->session->userdata('order_file_sort_order');


     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;


     $data['records'] = $this->order_files->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);


     $total_rows = $this->order_files->count_records();

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;



     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

     $data['script_block'] = $this->load->view('admin/order_file/script', array(), true);
     $data['upload_block'] = $this->load->view('admin/order_file/upload_block', $data, true);
     $data['page'] = $this->load->view('admin/order_file/list_order_files', $data, true);
     $this->_load($data);
   }

   function upload() {
     $data =get_page_data();
     $data['selected_mi'] = 'order_file';
     $rules = 'trim';
     if(empty($_FILES['order_files']['name'][0])) {
       $rules = 'trim|required';
     }
     $this->form_validation->set_rules('order_files[]', 'Order files', $rules);

     try {
       if ($this->form_validation->run()) { // validation ok

         $errors = array();

     		if(!isset($_FILES["order_files"]) || count($_FILES["order_files"]) <= 0) {
     			$errors[] =  "No file selected.";
          throw new Exception ("No file selected.");
     		}

        $success_file_names = array();

     		foreach ($_FILES['order_files']['tmp_name'] as $key => $value) {
     			$tmp_upload_path = $_FILES['order_files']['tmp_name'][$key];
     			$uploaded_file_name = $_FILES['order_files']['name'][$key];
          $file_size = $_FILES['order_files']['size'][$key];

          $arr = order_upload_verify_file ($uploaded_file_name, $file_size);
          if(isset($arr['error']) && $arr['error']) {
            $errors[] = $arr['error'];
            continue;
          }

          if(!isset($arr['order_id']) || !$arr['order_id']) {
              $errors[] = "Something failed - no order ID extracted.";
              continue;
          }
          /*
     			$ext = pathinfo($uploaded_file_name,PATHINFO_EXTENSION);
     			$file_size = $_FILES['order_files']['size'][$key];

          $arr = @explode("-", $uploaded_file_name);
          $is_valid_order = false;
          $order_id ="";

          if(isset($arr[0]) && is_numeric($arr[0])) {
            $order_id = (int)$arr[0];
            if($this->orders->get_is_id_exists($order_id)) {
              $is_valid_order = true;
            }
          }
          if (!$is_valid_order) {
            $errors[] =  "No valid order number found in the file name - $uploaded_file_name.";
            continue;
          }

          if($this->order_files->count_by_order_id_file_name($order_id, $uploaded_file_name) > 0 ) {
            $errors[] =  "File -  $uploaded_file_name already uploaded to the order: $order_id.";
            continue;
          }


     			$error = validate_order_file_upload($uploaded_file_name, $ext, $file_size);
     			if($error) {
     				$errors[] = $error;
            continue;
     			}
          */


          try {
            $success_file_names[] = order_upload_create($arr['order_id'], $uploaded_file_name, $tmp_upload_path, Order_files:: UPLOAD_BY_WEB);

          }
          catch (exception $excep) {
            $errors[] =  $excep->getMessage();
            continue;
          }


     		}

      //  if(!empty($errors)) {
        //  throw new Exception ("Error while uploading files: ".@implode("<br> ", $errors));
      //  }

        $message = "";
        if(!empty($success_file_names)) {
          $message = "Files  ".@implode(", ", $success_file_names). " uploaded successfully.<br>";
        }
        if(!empty($errors)) {
         $e_message =  "Error while uploading files:<br> ".@implode("<br> ", $errors);
         loge($e_message);
         $message .= "<div class=\"text-danger\">$e_message</div>";
        }

        set_flash_message($message);
        redirect('admin/order_file');
       }
     } catch (exception $excep) {
       $data['errors'][] = $excep->getMessage();
       //$is_error = true;
       //set_flash_message("Something failed: ".$excep->getMessage(), $is_error);
     }

     return $this->index();

   }



 }
