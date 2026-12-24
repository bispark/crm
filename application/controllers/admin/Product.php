<?php
/*
 * Created on May 27, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



  class Product extends Base_Controller {

    function __construct()
    {
      parent::__construct();
      //check_admin();
      check_logged_in();
      $this->load->library('form_validation');
      $this->load->library('user_validation');
      $this->load->model('products');
      $this->load->model('linked_products');
      $this->load->model('parts');

      $error_delimiters = get_error_delimiters();
      $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

      //do not change this, object pointed to  form_obj is used by form_error helper!
      $this->form_validation = $this->user_validation;

    }


    public function index()
    {

      $data =get_page_data();
      $data['selected_mi'] = 'product';

      if ($this->input->server('REQUEST_METHOD') === 'POST') {
        if($this->input->post("clear")) {
          $this->session->set_userdata('product_search_text', "");
        }
        else {
          $search_text = $this->input->post("search_text");
          $this->session->set_userdata('product_search_text', $search_text? trim($search_text): '');
        }

      }

      $data["search_text"] = $this->session->userdata('product_search_text');


      $data['sort_col'] = 'sequence';
      $data['sort_order'] = 'asc';

      $page = 1;

      $uris = array('admin', 'product', 'index', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(4);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('product_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('product_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('product_sort_col');
      $sort_order = $this->session->userdata('product_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }


      $offset = $page - 1;
      $part_numbers=array();
      $category="";
      $subcategory="";

      $data['records'] = $this->products->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $part_numbers, $category,$subcategory, $data["search_text"]);

      foreach ($data['records'] as $record) {
        $record->linked_part_numbers =  $this->linked_products->get_child_part_numbers($record->id);
        $record->vehicle_type = $this->parts->get_vehicle_type_by_part_number($record->part_number);
      }



      $total_rows = $this->products->count_records($part_numbers, $category, $subcategory, $data["search_text"]);

      $pagination_link_db = site_url().implode('/', $uris) . "/";

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['current_page'] = $page;
      $data['items_per_page'] = $items_per_page;
      $data['total_rows'] = $total_rows;

      $data['num_display_entries'] = 6;
      $data['pagination_link_db'] = $pagination_link_db;

      $data['search_block'] = $this->load->view('admin/product/search_block', $data, true);
      $data['script_block'] = $this->load->view('admin/product/script', array(), true);
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
      $data['page'] = $this->load->view('admin/product/list_products', $data, true);


      $this->_load($data);
    }

    function search_part($search_text="") {
      $search_text = decode_special_characters(urldecode( $search_text));
      $product = $search_text ? $this->products->get_by_part_or_oem_part_number($search_text) : null;

      if(is_null($product)) {
        set_flash_message('No such product defined in the CVE CRM.', true);
        redirect ('admin/product');
      }
      redirect ('admin/product/details/'.rawurlencode($product->part_number));
    }

    function details ($part_number, $vehicle_details_id="") {
      $this->load->model('vehicle_details');
      $this->load->model('items');
      $this->load->helper('reg_data');
      $data =get_page_data();
      $data['selected_mi'] = 'product';



      $part_number = urldecode($part_number);

      $data['product'] = null;
      $data['total_units'] = 0;
      $data['performance_arr'] = array();
      if($part_number) {
        $data['product'] = $this->products->get_by_part_number($part_number);
        $data['total_units'] = $this->items->count_by_part_number($part_number);
        $service_types = get_service_types();
        foreach ($service_types as $service_type) {
          $count = $this->items->count_by_part_number($part_number, $service_type);
          if($data['total_units'] > 0) {
            $perf = intval(100* $count/$data['total_units']);
            if($perf > 0) {
              $data['performance_arr'][$service_type] = $perf;
            }

          }

        }
      }

      if(is_null($data['product'])) {
        set_flash_message('No such product defined in the CVE CRM.', true);
        redirect ('admin/product');
      }
      $data['linked_part_numbers'] = $this->linked_products->get_child_part_numbers($data['product']->id);

      $data['make'] ="";
      $data['model'] = "";
      $data['year'] = "";

      if($vehicle_details_id) {
        $vehicle_details = $vehicle_details_id ? $this->vehicle_details->get_by_pk($vehicle_details_id) : null;
        if(!is_null($vehicle_details)) {
          $data['make'] = $vehicle_details->make;
          $data['model'] = $vehicle_details->model;
          $data['year'] = $vehicle_details->year;
        }

      }
      else {
        $arr = get_make_model_year_by_part_number($part_number);
        $data['make'] = $arr['make'];
        $data['model'] = $arr['model'];
        $data['year'] = $arr['year'];
      /*  $mmy_records = $this->items->list_make_model_year_by_part_number($part_number);

        $n_parts = count($mmy_records);
        if($n_parts == 1){

          $data['make'] = $mmy_records[0]->make;
          $data['model'] = $mmy_records[0]->model;
          $data['year'] = $mmy_records[0]->year;
        }
        else if($n_parts > 1) {
          $data['make'] = "Multiple";
          $data['model'] = "Multiple";
          $data['year'] = "Multiple";
        }*/
      }




      $data['script_block'] = $this->load->view('admin/product/script', array(), true);
      $data['page'] = $this->load->view('admin/product/details', $data, true);
      $this->_load($data);
    }

    function linked_products ($product_id='') {
      $data =get_page_data();
      $data['selected_mi'] = 'product';
      $data['sort_col'] = 'products.name';
      $data['sort_order'] = 'asc';

      if(!$product_id || !$this->products->get_is_valid_product_id($product_id)) {
        set_flash_message('Invalid product identifier.');
        redirect('admin/product');
      }
      $data['product_id'] = $product_id;

      $page = 1;


      $uris = array('admin', 'product', 'linked_products',$product_id, 'page');
      $items_per_page =  get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(5);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('order_item_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('order_item_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('linked_products_sort_col');
      $sort_order = $this->session->userdata('linked_products_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }


      $offset = $page - 1;

      $data['records'] = $this->linked_products->list_child_products( $offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $product_id);
      $total_rows = $this->linked_products->count_child_products($product_id);

      $pagination_link_db = site_url().implode('/', $uris) . "/";

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['current_page'] = $page;
      $data['items_per_page'] = $items_per_page;
      $data['total_rows'] = $total_rows;

      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;



      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

      $data['script_block'] = $this->load->view('admin/product/script', array(), true);
      $data['page'] = $this->load->view('admin/product/list_linked_products', $data, true);


      $this->_load($data);
    }

    function link_product($parent_product_id="") {
      $data = get_page_data();
      $data['selected_mi'] = 'product';

      if(!$parent_product_id || !$this->products->get_is_valid_product_id($parent_product_id)) {
        set_flash_message('Invalid product identifier.');
        redirect('admin/product');
      }

      $this->form_validation->set_rules('part_numbers', 'part number(s)', $this->config->item('linked_product_part_numbers_rules'));

      try {
        if ($this->form_validation->run()) { // validation ok

          $part_numbers = @explode(",", $this->input->post('part_numbers'));
          $part_numbers = array_filter(array_map('trim', $part_numbers)); //remove empty values

          $n = 0;
          foreach ($part_numbers as $part_number) {
            $child_id =  $this->products->get_id_by_part_number($part_number);
            if(!$child_id ) {
              continue;
            }
            if($this->linked_products->get_is_child_product($parent_product_id, $child_id)) {
              continue;
            }
            $ret = $this->linked_products->create(array('parent_id'=>$parent_product_id, 'child_id' =>$child_id));
            if($ret) {
              $n++;
            }
          }



          //if($n <= 0) {
          //throw new Exception ("Error while linking product.");
          //  }

          $data['message'] = $n > 0 ? 'Product linked successfully.'  : 'No new products were linked.';

          set_flash_message($data['message']);

          redirect('admin/product/linked_products/'.$parent_product_id);
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }
      return $this->linked_products($parent_product_id);

    }

    function unlink_product ($link_id= "") {
      $data = get_page_data();
      $data['selected_mi'] = 'product';

      $data['linked_product'] = ($link_id != '') ? $this->linked_products->get_by_pk($link_id) : null;



      if (is_null($data['linked_product']) ) {

        set_flash_message('Error while unlinking the product. No such dataset exists.');
        redirect ('admin/product');
      }
      else {
        if (!$this->linked_products->delete($link_id )) {
          set_flash_message('Error while unlinking the product.');
          redirect ('admin/product/linked_products/'.$data['linked_product']->parent_id);
        }

      }


      set_flash_message('Product unlinked successfully.');
      redirect ('admin/product/linked_products/'.$data['linked_product']->parent_id);

    }

    function duplicate($id_org = '') {
      $data = get_page_data();

      $product_org = $id_org ?  $this->products->get_by_pk($id_org) : null;
      if(is_null($product_org)) {
        set_flash_message("Invalid product identifier.");
        redirect('admin/product');
      }

      $values = array ();

      $values['name'] = $product_org->name;
      $values['description'] = $product_org->description;

      $tokens =@explode("-copy-", $product_org->part_number);
      $prefix = count($tokens) > 0 ? $tokens[0] : $product_org->part_number;
      $duplicate_part_number = $prefix."-copy-".time();

      $values['part_number'] = $duplicate_part_number;

      $values['url'] = $product_org->url;
      $values['sequence'] = $product_org->sequence;
      $values['price'] = $product_org->price;
      $values['category'] = $product_org->category;
      $values['subcategory'] = $product_org->subcategory;
      $values['oem_part_numbers'] = $product_org->oem_part_numbers;
      $values['equivalent_part_numbers'] = $product_org->equivalent_part_numbers;



      $values['is_repair'] = $product_org->is_repair;
      $values['is_exchange'] = $product_org->is_exchange;
      $values['is_new'] = $product_org->is_new;

      $values['faults'] = $product_org->faults;
      $values['additional_services'] = $product_org->additional_services;
      $values['services'] = $product_org->services;


      $id_duplicate = $this->products->create($values);


      //copy images

      $file_path_org = get_product_image_path($product_org->image);

      if($file_path_org) {
        $file_path_duplicate = str_replace($id_org, $id_duplicate, $file_path_org);
        $ext = pathinfo($file_path_duplicate, PATHINFO_EXTENSION);
        $file_name_duplicate = strtolower($id_duplicate.".$ext") ;

        if( !copy($file_path_org, $file_path_duplicate) ) {
          set_flash_message('Error while duplicating the product image file.');
          redirect('admin/product');
        }
        $this->products->update($id_duplicate, array('image'=>$file_name_duplicate));

        //check for large image
        $file_name_large = get_large_file_name($product_org->image);
        if($file_name_large) {
          $file_path_org_large = get_product_image_path($file_name_large);
          if(file_exists($file_path_org_large)) {
            $file_path_duplicate_large = str_replace($id_org, $id_duplicate, $file_path_org_large);
            if( !copy($file_path_org, $file_path_duplicate) ) {
              set_flash_message('Error while duplicating the product large image file.');
              redirect('admin/product');
            }
          }
        }
      }
      $this->session->set_userdata('product_search_text', $product_org->part_number);
      set_flash_message('Product duplicated successfully.');
      redirect('admin/product');

    }


  }
