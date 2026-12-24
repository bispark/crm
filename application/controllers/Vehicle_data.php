<?php
/*
 * Created on March 05, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Vehicle_data extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_logged_in();
     $this->load->model('vehicle_details');
     $this->load->model('items');
     $this->load->model('settings');
     $this->load->model('excluded_parts');
     $this->load->model('message_templates');
     $this->load->helper('reg_data');
     $this->load->helper('template');
   }

   //$reg_number = "YA66XKW";
  // $vin_number = "WDB96342320077581"; //WBA3Y32080D458721// NLTRJTK7R01000036

   public function index() {
     $data =get_page_data();
     $data['selected_mi'] = 'vehicle_data';


     $is_reg_lookup = true;

     if ($this->input->server('REQUEST_METHOD') === 'POST') {

       if($this->input->post("clear")) {
         //clear
         $this->session->set_userdata('vehicle_data_search_text', "");
         $this->_clear_make_model_year();
       }
       else if($this->input->post("reg_lookup")) {
         $search_text = $this->input->post("search_text");
         $search_text = $search_text? trim($search_text): '';
         $this->session->set_userdata('vehicle_data_search_text', $search_text);
         //clear
         $this->_clear_make_model_year();

       } else if($this->input->post("make_model_year")) {
         $filter_make = $this->input->post("filter_make");
         $filter_model = $this->input->post("filter_model");
         $filter_year = $this->input->post("filter_year");



         $this->session->set_userdata('vehicle_data_make', $filter_make);
         $this->session->set_userdata('vehicle_data_model', $filter_model);
         $this->session->set_userdata('vehicle_data_year', $filter_year);
         //clear
         $this->session->set_userdata('vehicle_data_search_text', "");
         $is_reg_lookup = false;
       }

     }

     $data["search_text"] = $this->session->userdata('vehicle_data_search_text');
     if($data["search_text"]) {
       $data["search_text"] = preg_replace('/\s+/', '', $data["search_text"]);
     }



     $data['makes'] = array_filter($this->vehicle_details->get_distinct_cols('make', 'asc'));
     $data['models'] = array_filter($this->vehicle_details->get_distinct_cols('model', 'asc'));
     $data['years'] =  array_filter($this->vehicle_details->get_distinct_cols('year', 'desc'));




     $data['vehicle_data'] = array();
     $data['subtitle'] = "";
     $data['vehicle_details_id'] = null;

     $data['reg_followup_vrm'] = "";
     $data['reg_followup_make'] =  "";
     $data['reg_followup_model'] = "";
     $data['reg_followup_year'] = "";
     $data['reg_followup_euro_status'] = "";

     if($data["search_text"]) {
       $search_key = 'key_VRM';
       if( strlen($data["search_text"]) > 7) {
         $search_key = 'key_VIN';
       }

       $resp = reg_lookup($search_key, $data["search_text"]);

       if($resp && isset($resp->Response) && isset($resp->Response->StatusCode) && $resp->Response->StatusCode == 'Success') {
         $data['vehicle_data'] = $resp->Response->DataItems;

         $len = 0;
         $is_date = false;
         $is_styled=true;
         $make = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Make'), $len, $is_date, $is_styled);
         $model = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Model'), $len, $is_date, $is_styled);
         $year = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'YearOfManufacture'), $len, $is_date, $is_styled);
         $vrm = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Vrm'), $len, $is_date, $is_styled);
         $data['subtitle'] =  "<b>$vrm</b> - ".$year. " ".$make.", ".$model;

         $is_styled = false;
         $data['reg_followup_make'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Make'), $len, $is_date, $is_styled);
         $data['reg_followup_model'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Model'), $len, $is_date, $is_styled);
         $data['reg_followup_year'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'YearOfManufacture'), $len, $is_date, $is_styled);
         $data['reg_followup_vrm'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Vrm'), $len, $is_date, $is_styled);
         $data['reg_followup_euro_status'] = get_vehicle_data($data['vehicle_data'], array('TechnicalDetails', 'General', 'EuroStatus'), $len, $is_date, $is_styled);



         $values = extract_vehicle_data_values_from_reg_lookup_response($resp);
         if(!empty($values)) {

           $record=  $this->vehicle_details->get_by_vrm($values['vrm']);
           if(is_null($record)) {
            $data['vehicle_details_id'] =  $this->vehicle_details->create($values);
           }
           else {
             $this->vehicle_details->update($record->id, $values);
             $data['vehicle_details_id'] = $record->id;
           }

           $this->session->set_userdata('vehicle_data_make', $values['make']);
           $this->session->set_userdata('vehicle_data_model',  $values['model']);
           $this->session->set_userdata('vehicle_data_year',  $values['year']);

         }

       }

     }


     $data["filter_make"] = $this->session->userdata('vehicle_data_make');
     $data["filter_model"] = $this->session->userdata('vehicle_data_model');
     $data["filter_year"] = $this->session->userdata('vehicle_data_year');

     if(!$data["search_text"] && $data["filter_make"]) {
       $is_reg_lookup = false;
     }



     $arr = array();
     if($data["filter_make"]) {
       $arr = $this->_get_category_popular_parts($data["filter_make"], $data["filter_model"], $data["filter_year"]);
     }

    // var_dump($arr);
    // exit();


     $data['product_categories'] = isset($arr['product_categories']) ? $arr['product_categories']: array();
     $data['category_popular_part_assoc'] = isset($arr['category_popular_part_assoc']) ? $arr['category_popular_part_assoc']: array();
     $data['part_number_product_assoc'] = isset($arr['part_number_product_assoc']) ?$arr['part_number_product_assoc']: array();
     $data['cat_subcat_assoc'] = isset($arr['cat_subcat_assoc']) ? $arr['cat_subcat_assoc']: array();
     //for reg followup combo
     $data['all_part_number_product_assoc'] = isset($arr['all_part_number_product_assoc']) ?$arr['all_part_number_product_assoc']: array();



     $data['script_block1'] = $this->load->view('vehicle_data/script', array(), true);
     $data['script_block2'] = $this->load->view('vehicle_data/script_enquiry_search', array(), true);
     $data['script_block'] = $data['script_block1']. " ".$data['script_block2'];

     $data['search_block'] = $this->load->view('vehicle_data/search_block', $data, true);

     /*
     $data['popular_products'] = array_values($data['part_number_product_assoc']);
     $data['popular_part_numbers'] =  array_column( $data['popular_products'], 'part_number');
     */

     $data['popular_products'] = array_values($data['all_part_number_product_assoc']);
     $data['popular_part_numbers'] =  array_column( $data['popular_products'], 'part_number');



     $data['reg_followup_part_number'] = "";
     $data['all_products'] = VALUE_NO;
     $data['extended_products'] = array();

     $data['selected_message_template_id'] = $this->settings->get_value(Settings::REG_FOLLOWUP_TEMPLATE_ID);
     $data['category_template_assoc_email'] = get_category_template_assoc(MESSAGE_TYPE_EMAIL);
     $data['category_template_assoc_mms'] = get_category_template_assoc(MESSAGE_TYPE_MMS);
     $data['category_template_assoc_whatsapp'] = get_category_template_assoc(MESSAGE_TYPE_WHATSAPP);


     $data['unique_email'] = generate_unique_email();

     $data['reg_followup_dlg'] = $this->load->view('vehicle_data/reg_followup_dlg', $data, true);


     $data['data_block'] = $is_reg_lookup ?
      $this->load->view('vehicle_data/reg_lookup_data_block', $data, true) :
      $this->load->view('vehicle_data/parts_data_block', $data, true);

     $data['page'] = $this->load->view('vehicle_data/list_data', $data, true);
     $this->_load($data);
   }

   function cve_parts($make="any", $model="any", $year="any", $category="any", $subcategory="any") {

     $this->load->model('products');

     $data =get_page_data();
     $data['selected_mi'] = 'vehicle_data';
     $data['sort_col'] = 'part_number';
     $data['sort_order'] = 'asc';

     $make = urldecode($make);
     $data['make'] = $make;

     $model = urldecode($model);
     $data['model'] = $model;

     $year = urldecode($year);
     $data['year'] = $year;



     $category = urldecode($category);
     $data['category'] = $category;


     $subcategory = urldecode($subcategory);
     $data['subcategory'] = $subcategory;
/*
     if(!$make || !$model  || !$year) {
       set_flash_message("Invalid make/model/year.");
       redirect ('vehicle_data/index');
     }
*/

     if(!$category) {
       set_flash_message("Invalid product category.");
       redirect ('vehicle_data/index');
     }

     $page = 1;




     $uris = array('vehicle_data', 'cve_parts',urlencode($make),urlencode($model),urlencode($year), urlencode($category), urlencode($subcategory));

     $data['uri_str'] = urldecode(@implode('/', $uris));
     $uris[] = 'page';
     $items_per_page =  get_table_rows_per_page(5);

     $get = $this->uri->uri_to_assoc(count($uris));
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('cve_parts_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('cve_parts_sort_order', $get['sort_order']);
     }



     $sort_col = $this->session->userdata('cve_parts_sort_col');
     $sort_order = $this->session->userdata('cve_parts_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $data['subcategories'] = ($category && $category != 'any') ? array_filter($this->products->list_subcategories($category)) : array();




     $offset = $page - 1;

     $make_arg = ($make == 'any') ? "": $make;
     $model_arg = ($model == 'any') ? "": $model;
     $year_arg = ($year == 'any') ? "": $year;

     $all_vehicle_details = $this->vehicle_details->get_vin_vrm_records(get_vehicle_make_variations($make_arg), $model_arg, $year_arg);
     $reg_numbers =  array_filter(array_column($all_vehicle_details, 'vrm'));

    // $chassis_numbers =  array_filter(array_column($all_vehicle_details, 'vin'));



    // $part_numbers= $this->items->get_part_numbers_by_vin_or_vrm($chassis_numbers, $reg_numbers);
     $part_numbers= $this->items->get_part_numbers_by_vrm($reg_numbers);
     $excluded_part_numbers = $this->excluded_parts->list_part_numbers();

     $part_numbers = array_diff($part_numbers, $excluded_part_numbers);

     $category_arg = $category == 'any' ? "": $category;
     $subcategory_arg = $subcategory == 'any' ? "": $subcategory;

     $data['records'] = $this->products->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $part_numbers, $category_arg, $subcategory_arg);
     //var_dump( $subcategory);
     //exit();
     $total_rows = $this->products->count_records($part_numbers, $category_arg, $subcategory_arg);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['page'] = $this->load->view('vehicle_data/list_cve_parts', $data, true);
     $this->_load($data);

   }

   function _get_category_popular_parts($make="", $model="", $year="") {
     $product_categories = array();
     $cat_subcat_assoc = array();
     $category_popular_part_assoc = array();
     $part_number_product_assoc = array();

     $skip_excludes = true;
     $excluded_part_numbers = $this->excluded_parts->list_part_numbers();



     $cats_subcats = get_product_categories($make, $model, $year, $skip_excludes, $excluded_part_numbers);

     $product_categories = array_unique(array_filter(array_column($cats_subcats, 'category')));

     foreach ($cats_subcats as $cats_subcat) {
       $cat = $cats_subcat->category;
       $subcat = $cats_subcat->subcategory;
       if(!isset($cat_subcat_assoc[$cat])) {
         $cat_subcat_assoc[$cat] = array();
       }
        $cat_subcat_assoc[$cat][] = $subcat;
     }

     if(!empty( $product_categories)) {
       foreach ($product_categories as $category) {
         $popular_item = $this->items->get_part_with_max_count_by_category_make_model_year($category, get_vehicle_make_variations($make), $model, $year, $skip_excludes, $excluded_part_numbers);
         if(!is_null($popular_item)) {
           $category_popular_part_assoc[$category] = $popular_item;
           if(!isset($part_number_product_assoc[$popular_item->part_number])) {
             $part_number_product_assoc[$popular_item->part_number] = $this->products->get_by_part_number($popular_item->part_number);
           }
         }
       }
     }

     $all_part_number_product_assoc = $this->items->get_all_parts_by_make_model_year(get_vehicle_make_variations($make), $model, $year, $skip_excludes, $excluded_part_numbers);

     return array('product_categories' =>$product_categories, 'cat_subcat_assoc' => $cat_subcat_assoc,
   'category_popular_part_assoc' => $category_popular_part_assoc, 'part_number_product_assoc' => $part_number_product_assoc,
 'all_part_number_product_assoc' => $all_part_number_product_assoc);


   }
   function _clear_make_model_year() {
     $this->session->set_userdata('vehicle_data_make', "");
     $this->session->set_userdata('vehicle_data_model',  "");
     $this->session->set_userdata('vehicle_data_year', "");
   }





 }
