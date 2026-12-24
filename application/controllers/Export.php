<?php
/*
* Created on July 01, 2023
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');



class Export extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_non_engineer_logged_in();
    $this->load->model('customers');
  }


 function new_accounts() {

   $date_from_dmy = $this->session->userdata('new_accounts_date_from_dmy');
   $date_to_dmy = $this->session->userdata('new_accounts_date_to_dmy');
   $sort_col = $this->session->userdata('new_accounts_sort_col');
   if(!$sort_col) {
     $sort_col = 'first_name';
   }
   $sort_order = $this->session->userdata('new_accounts_sort_order');

   if(!$sort_order) {
     $sort_order = 'asc';
   }

   $margin_secs = 24*60*60 - 1;
   $from_ts = $date_from_dmy ? strtotime($date_from_dmy)  : '';
   $to_ts = $date_to_dmy ? strtotime($date_to_dmy) + $margin_secs : '';

   $records = $this->customers->list_records_for_reports("", "", $sort_col, $sort_order,  $from_ts, $to_ts);
   if (empty ($records)) {
     set_flash_message('No records found.');
     redirect("report/new_accounts");
   }
   $col_names = array(
   "Company",	 "Contact Name",	"Address",	"Postcode",	"Country",	"Date A/c Opened",	"Customer Number",	"Email",	"Phone",	"Customer Type",	"Grade","Lead", "Created By"
   );
   $rows = array();
   foreach ($records as $customer) {
     $row =  array();
     $row[] = $customer->company;
     $row[] = $customer->first_name. " ".$customer->last_name;
     $row[] = str_replace("<br>","\r\n",get_customer_address_formatted($customer));
     $row[] = get_customer_zip($customer);

     $row[] = get_customer_country($customer);
     $row[] = date('d/m/Y',$customer->account_ts);
     $row[] = $customer->id;
     $row[] = $customer->email;
     $row[] = get_customer_phones($customer);
     $row[] = $customer->customer_type;
     $o = get_customer_grade($customer->account_type);
     $row[] = $o->label;
     $row[] = $customer->lead;
     $row[] = ucwords_null($customer->crm_user_first_name. " ".$customer->crm_user_last_name);
     $rows[] = $row;
   }


   $names = array("new-accounts");
   if($date_from_dmy) {
     $names[] = date("Y-m-d", $from_ts);

   }
   if($date_to_dmy) {
     $names[] = "to";
     $names[] = date("Y-m-d", $to_ts);
   }

   $file_name = @implode("-", $names).".csv";
   export_records( $file_name, $col_names,$rows);
 }

 function notes_history() {
   $this->load->model('notes');
   $date_from_dmy = $this->session->userdata('notes_history_date_from_dmy');
   $date_to_dmy = $this->session->userdata('notes_history_date_to_dmy');
   $sort_col = $this->session->userdata('notes_history_sort_col');
   if(!$sort_col) {
     $sort_col = 'created';
   }
   $sort_order = $this->session->userdata('notes_history_sort_order');

   if(!$sort_order) {
     $sort_order = 'desc';
   }

   $margin_secs = 24*60*60 - 1;
   $from_ts = $date_from_dmy ? strtotime($date_from_dmy)  : '';
   $to_ts = $date_to_dmy ? strtotime($date_to_dmy) + $margin_secs : '';

   $customer_id="";
   $callback_required="";
   $cond1 = "";
   $cond2 = "";

   if($from_ts) {
     $cond1 = "unix_timestamp (notes.created) >= $from_ts";
   }
   if($to_ts) {
     $cond2 = "unix_timestamp (notes.created) <= $to_ts";
   }

   $criteria = "$cond1$cond2";
   if($cond1 && $cond2) {
     $criteria = "$cond1 AND $cond2";
   }


   $records = $this->notes->list_records('', '', $sort_col, $sort_order, $callback_required, $customer_id, $criteria);



   if (empty ($records)) {
     set_flash_message('No records found.');
     redirect("report/notes_history");
   }
   $col_names = array(
   "Company",	 "Contact Name",		"Customer Number",	"Email",	"Customer Type",	"Grade","Content", "Date"
   );
   $rows = array();



   foreach ($records as $record) {
     $row =  array();
     $row[] = $record->customer_company;
     $row[] = ucwords_null($record->customer_first_name ." ".$record->customer_last_name);



     $row[] = $record->customer_id;
     $row[] = $record->customer_email;

     $row[] = $record->customer_account_type;
     $o = get_customer_grade($record->customer_account_type);
     $row[] = $o->label;
     $row[] = $record->text;
     $row[] =date('d/m/y', strtotime($record->created));
     $rows[] = $row;
   }


   $names = array("notes-list");
   if($date_from_dmy) {
     $names[] = date("Y-m-d", $from_ts);

   }
   if($date_to_dmy) {
     $names[] = "to";
     $names[] = date("Y-m-d", $to_ts);
   }

   $file_name = @implode("-", $names).".csv";
   export_records( $file_name, $col_names,$rows);
 }

 function feedback_stats() {
   $this->load->model('customers');

   $sort_col = $this->session->userdata('feedback_stats_sort_col');
   if(!$sort_col) {
     $sort_col = 'review_received_date';
   }
   $sort_order = $this->session->userdata('feedback_stats_sort_order');

   if(!$sort_order) {
     $sort_order = 'desc';
   }



   $records = $this->customers->list_review_records("", "", $sort_col, $sort_order);
   if (empty ($records)) {
     set_flash_message('No records found.');
     redirect("report/feedback_stats");
   }
   $col_names = array(
   "Review Received Date", "Company",	 "Contact Name",		"Customer Number",		"Feedback Platform",	"Product Review"
   );
   $rows = array();
   foreach ($records as $customer) {
     $row =  array();
     $row[] = get_date_formatted_dmy($customer->review_received_date);
     $row[] = $customer->company;
     $row[] = $customer->first_name. " ".$customer->last_name;
     $row[] = $customer->id;
    // $row[] = $customer->feedback_obtainer;
     $row[] = $customer->platform;
     $row[] = $customer->product_review;
     $rows[] = $row;
   }




   $file_name = "customer-feedback-stats.csv";
   export_records( $file_name, $col_names,$rows);
 }


 function customer_unsubscriptions() {
   $this->load->model('unsubscriptions');

   $sort_col = $this->session->userdata('customer_unsubscriptions_sort_col');
   if(!$sort_col) {
     $sort_col = 'modified';
   }
   $sort_order = $this->session->userdata('customer_unsubscriptions_sort_order');

   if(!$sort_order) {
     $sort_order = 'desc';
   }



   $records = $this->unsubscriptions->list_customer_records("", "", $sort_col, $sort_order);
   if (empty ($records)) {
     set_flash_message('No records found.');
     redirect("report/customer_unsubscriptions");
   }
   $col_names = array(
   "Company",	 "Contact Name",	"Address",	"Postcode",	"Country",	"Date A/c Opened",	"Customer Number",	"Email",	"Phone",	"Customer Type",	"Grade","Lead", "Unsubscription Date"
   );
   $rows = array();
   foreach ($records as $customer) {
     $row =  array();
     $row[] = $customer->company;
     $row[] = $customer->first_name. " ".$customer->last_name;
     $row[] = str_replace("<br>","\r\n",get_customer_address_formatted($customer));
     $row[] = get_customer_zip($customer);

     $row[] = get_customer_country($customer);
     $row[] = date('d/m/Y',$customer->account_ts);
     $row[] = $customer->id;
     $row[] = $customer->email;

     $row[] = get_customer_phones($customer);
     $row[] = $customer->customer_type;
     $o = get_customer_grade($customer->account_type);
     $row[] = $o->label;
     $row[] = $customer->lead;
    $row[] = $customer->unsubscription_ts ?  date('d/m/Y', $customer->unsubscription_ts): '';
     $rows[] = $row;
   }


   $names = array("customer-unsubscriptions");


   $file_name = @implode("-", $names).".csv";
   export_records( $file_name, $col_names,$rows);
 }

 function enquiry_unsubscriptions() {
   $this->load->model('unsubscriptions');

   $sort_col = $this->session->userdata('enquiry_unsubscriptions_sort_col');
   if(!$sort_col) {
     $sort_col = 'modified';
   }
   $sort_order = $this->session->userdata('enquiry_unsubscriptions_sort_order');

   if(!$sort_order) {
     $sort_order = 'desc';
   }



   $records = $this->unsubscriptions->list_enquiry_records("", "", $sort_col, $sort_order);
   if (empty ($records)) {
     set_flash_message('No records found.');
     redirect("report/enquiry_unsubscriptions");
   }
   $col_names = array(
   "Company",	 "Contact",	"Enquiry Number", "Job Title", 	"Email",	"Phone", "Address",	"Country", 	"Postcode",	"Industry", "Interest", "Unsubscription Date"
   );
   $rows = array();
   foreach ($records as $enquiry) {
     $row =  array();
     $row[] = $enquiry->company;
     $row[] = $enquiry->contact_name ? ucwords_null($enquiry->contact_name ) : '';
     $row[] = get_enquiry_number_formatted($enquiry->id);
     $row[] = ucwords_null($enquiry->job_title);

     $row[] = $enquiry->email;
     $row[] = $enquiry->phone;
     $row[] = $enquiry->address;
     $row[] = ucwords_null($enquiry->country);
     $row[] = $enquiry->postcode;
     $row[] = $enquiry->industry;
     $row[] = $enquiry->interest;
     $row[] = $enquiry->unsubscription_ts ?  date('d/m/Y', $enquiry->unsubscription_ts): '';

     $rows[] = $row;
   }


   $names = array("enquiry-unsubscriptions");


   $file_name = @implode("-", $names).".csv";
   export_records( $file_name, $col_names,$rows);
 }



 function fleet_spend() {
   $this->load->model("items");
   $sort_col = $this->session->userdata('fleet_spend_sort_col');
   if (!$sort_col) {
     $sort_col =   "company";
   }
   $sort_order = $this->session->userdata('fleet_spend_sort_order');
   if (!$sort_order) {
     $sort_order = "asc";
   }

   $filter_vehicle_type = $this->session->userdata('report_filter_vehicle_type');


   //$records = $this->customers->list_records(0, "", $sort_col, $sort_order);
   $records = array();

   $search_text=""; $from_ts=""; $to_ts=""; $cols = array();
   $criteria= "";
   if($filter_vehicle_type) {
       $criteria = " ".$filter_vehicle_type." <> ''";

   }

   /*if($filter_vehicle_type) {
     $vehicle_types = array($filter_vehicle_type);
     $records = $this->items->list_customers_by_vehicle_types(0, "", $sort_col, $sort_order, $vehicle_types);
   }*/

    $records = $this->customers->list_records(0, "", $sort_col, $sort_order, $search_text, $from_ts, $to_ts,  $cols, $criteria);


   if (empty ($records)) {
     set_flash_message('No records found.');
     redirect('report/fleet_spend');
   }

   $customer_fleet_spends = array();

   $customer_ids = array();
   foreach ($records as $customer) {
     $customer_ids[] = $customer->id;
   }
   if(!empty($customer_ids)) {
     $items = $this->items->list_items_by_customer_id($customer_ids);
     foreach($customer_ids as $customer_id) {
       $customer_fleet_spends[$customer_id] = get_spends_assoc($items, $customer_id);
     }
   }


   $col_names = array("Company",	 "Contact Name",	"Address", "Postcode", "Country", "Date Opened", "Customer Number", "Email", "Type of Customer",  "Lead", "Fleet", "Spend","Grade");

   $rows = array();
   foreach ($records as $customer) {
     $row =  array();
     $row[] = $customer->company;
     $row[] = $customer->first_name. " ".$customer->last_name;
     $row[] = str_replace("<br>","\r\n",get_customer_address_line($customer));
     $row[] = get_customer_zip($customer);

     $row[] = get_customer_country($customer);
     $row[] = date('d/m/y', $customer->account_ts);
     $row[] = $customer->id;
     $row[] = $customer->email;
     $row[] = $customer->customer_type;
     $o = get_customer_grade($customer->account_type);
     //$row[] = $o->label;
     $row[] = $customer->lead;
     if (empty($customer_fleet_spends[$customer->id])) {
       $row[] = "";
       $row[] = "";
       $row[] = $o->label;
       $rows[] = $row;
       continue;
     }

       $n_row = 1;
       foreach ($customer_fleet_spends[$customer->id] as $fleet=>$spend) {
         if($n_row == 1) {
           $row[] = $fleet;
           $row[] = $spend;
           $row[] = $o->label;
           $rows[] = $row;
         }
         else {
           $next_row = array();
           $n_cells = count($col_names) - 3;
           for ($i = 0; $i < $n_cells; $i++) {
             $next_row[] = "";
           }
           $next_row[] = $fleet;
           $next_row[] = $spend;
           $rows[] = $next_row;
         }
         $n_row++;
     }

   }

   $file_name = "fleet-spend.csv";
   export_records( $file_name, $col_names,$rows);
 }




   function product_fleet_spend() {
     $this->load->model('items');

     $sort_col = $this->session->userdata('product_fleet_spend_sort_col');
     if (!$sort_col) {
       $sort_col =   "company";
     }
     $sort_order = $this->session->userdata('product_fleet_spend_sort_order');
     if (!$sort_order) {
       $sort_order = "asc";
     }

      $filter_vehicle_type = $this->session->userdata('report_filter_vehicle_type_product_fleet_spend');



     $records = array();

     /*if($filter_vehicle_type) {
       $vehicle_types = array($filter_vehicle_type);
       $records = $this->items->list_customers_by_vehicle_types(0, "", $sort_col, $sort_order, $vehicle_types);
     }*/

     $search_text=""; $from_ts=""; $to_ts=""; $cols = array();
     $criteria= "";
     if($filter_vehicle_type) {
         $criteria = " ".$filter_vehicle_type." <> ''";

     }

       $records = $this->customers->list_records(0, "", $sort_col, $sort_order,  $search_text, $from_ts, $to_ts,  $cols, $criteria);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect('report/product_fleet_spend');
     }


     $brand_assoc = array();
     $brand_category_totals_assoc = array();
     $brand_totals_assoc = array();
     $brand_spends = array();

     $customer_ids = array();
     foreach ($records as $customer) {
       $customer_ids[] = $customer->id;
     }
     if(!empty($customer_ids)) {
         $items = $this->items->list_items_by_customer_id($customer_ids);
           foreach($customer_ids as $customer_id) {
             $arr = get_usage_assoc($items, $customer_id);
             $brand_assoc[$customer_id] = $arr["brand_assoc"];
             $brand_category_totals_assoc[$customer_id] = $arr["brand_category_totals_assoc"];
             $brand_totals_assoc[$customer_id] = $arr["brand_totals_assoc"];
             $brand_spends[$customer_id]  = $arr["brand_spends"];

           }
         }


         $col_names = array("Company",	 "Contact Name",	"Address", "Postcode", "Country", "Date Opened", "Customer Number", "Email", "Type of Customer", "Grade", "Lead", "Fleet","Spend", "Category", "Parts", "Quantity");

         $rows = array();
         foreach ($records as $customer) {
           $row =  array();
           $row[] = $customer->company;
           $row[] = $customer->first_name. " ".$customer->last_name;
           $row[] = str_replace("<br>","\r\n",get_customer_address_line($customer));
           $row[] = get_customer_zip($customer);

           $row[] =get_customer_country($customer);
           $row[] = date('d/m/y', $customer->account_ts);
           $row[] = $customer->id;
           $row[] = $customer->email;
           $row[] = $customer->customer_type;
           $o = get_customer_grade($customer->account_type);
           $row[] = $o->label;
           $row[] = $customer->lead;
           if (empty($brand_assoc[$customer->id])) {
             $rows[] = $row;
             continue;
           }

             foreach ($brand_assoc[$customer->id] as $brand=>$category_assoc) {
               if (empty($row)) {
                 $row = $this->_make_row(11);
               }
                 $row[] = $brand;
                 if(isset($brand_spends[$customer->id]) && isset($brand_spends[$customer->id][$brand])) {
                    $row[] = number_format($brand_spends[$customer->id][$brand], 2);
                 }
                 else {
                   $row[] = "";
                 }

                 foreach ($category_assoc as $product_category=>$part_assoc) {
                   if (empty($row)) {
                     $row = $this->_make_row(13);
                   }
                   $row[] = $product_category;

                    foreach ($part_assoc as $part=>$qty) {
                      if (empty($row)) {
                        $row = $this->_make_row(14);
                      }
                      $row[] = $part;
                      $row[] = $qty;
                      $rows[] = $row;
                      $row = array();
                    }
                 }
                  #$rows[] = $row;
                  #$row = array();
               }


           }

         $file_name = "product-fleet-spend.csv";
         export_records( $file_name, $col_names,$rows);
   }

   function next_contact_date($report_type="all") {
     $this->load->model('orders');
     $this->load->helper('automated');

     $filter_dmy = $this->session->userdata('contact_date_filter_dmy');
     $sort_col = $this->session->userdata('next_contact_date_sort_col');
     if(!$sort_col) {
       $sort_col = 'next_contact_ts';
     }
     $sort_order = $this->session->userdata('next_contact_date_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     //$criteria = "next_contact_ts >= '$filter_ts' AND next_contact_ts <> '0'";
       $criteria = get_next_contact_report_criteria($filter_ts, $report_type);

    // $cols = array("id", "company", "account_type", "next_contact_ts");
     $cols = array("id", "company","shipping_country", "account_type", "next_contact_ts", "total_closed", "total_spend", "lapsed_stage", "latest_order_closed_ts");


     $records = $this->customers->list_records("", "", $sort_col, $sort_order, "", "","", $cols, $criteria);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/next_contact_date/".$report_type);
     }
     $col_names = array( "Company","Grade",	"Customer Number","Latest Order Closed Date",	"Next Contact Date", "Lapsed Stage", "Closed Order Total", "Total Spend");

     $rows = array();
     foreach ($records as $customer) {
       $row =  array();
       $row[] = $customer->company;
       $o = get_customer_grade($customer->account_type);
       $row[] = $o->label;
       $row[] = $customer->id;
       $row[] = $customer->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($customer->latest_order_closed_ts): 'na';
       $row[] = date('d/m/Y', $customer->next_contact_ts);

       $row[] = get_lapsed_stage($customer->latest_order_closed_ts);
       $row[] = $customer->total_closed;
        $row[] = $customer->total_spend;

       $rows[] = $row;
     }

     $names = array("next-contact-date");


     if($report_type == 'calls') {
       $names = array("next-contact-calls");
     }
     else  if($report_type == 'emails') {
        $names = array("next-contact-emails");
     }
     else if($report_type == 'platinum') {
   			 $names = array("next-contact-platinum");
   	}

     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function account_review_date() {
      $this->load->model('orders');
     $filter_dmy = $this->session->userdata('account_review_date_filter_dmy');
     $sort_col = $this->session->userdata('account_review_date_sort_col');
     if(!$sort_col) {
       $sort_col = 'account_review_ts';
     }
     $sort_order = $this->session->userdata('account_review_date_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     //$criteria = "account_review_ts >= '$filter_ts' AND account_review_ts <> '0'";
     $criteria = "account_review_ts >= '$filter_ts' AND account_review_ts <> '0' AND account_review_completed=".VALUE_NO;


     $cols = array("id", "company", "account_type", "account_review_ts", "total_closed");

     $records = $this->customers->list_records("", "", $sort_col, $sort_order, "", "","", $cols, $criteria);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/account_review_date");
     }
     $col_names = array("Customer Number",	 "Company", "Grade", 	"Account Review Date", "Closed Order Total", "Overdue");

     $rows = array();
     foreach ($records as $customer) {
       $row =  array();
       $row[] = $customer->id;
       $row[] = $customer->company;
       $o = get_customer_grade($customer->account_type);
       $row[] = $o->label;
       $row[] = date('d/m/Y', $customer->account_review_ts);
    //   $row[] = $this->orders->count_closed( $customer->id);
      $row[] =  $customer->total_closed;
       $row[] = is_ts_overdue( $customer->account_review_ts) ? 'Yes' : 'No';

       $rows[] = $row;
     }

     $names = array("account-review-date");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function next_performance_review_date() {

     $filter_dmy = $this->session->userdata('next_performance_review_date_filter_dmy');
     $sort_col = $this->session->userdata('next_performance_review_date_sort_col');
     if(!$sort_col) {
       $sort_col = 'next_performance_review_date';
     }
     $sort_order = $this->session->userdata('next_performance_review_date_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ymd = $filter_dmy ? date('Y-m-d', strtotime($filter_dmy)) : 0;
     $criteria = "next_performance_review_date >= '$filter_ymd' AND next_performance_review_date > '1970-01-01' ";

     $cols = array("id", "company", "next_performance_review_date");

     $records = $this->customers->list_records("", "", $sort_col, $sort_order, "", "","", $cols, $criteria);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/next_performance_review_date");
     }
     $col_names = array("Customer Number",	 "Company",	"Next Performance Review Date", "Overdue");

     $rows = array();
     foreach ($records as $customer) {
       $row =  array();
       $row[] = $customer->id;
       $row[] = $customer->company;
       $row[] = date('d/m/Y', strtotime($customer->next_performance_review_date));
       $row[] = is_ts_overdue(strtotime($customer->next_performance_review_date)) ? 'Yes' : 'No';
       $rows[] = $row;
     }

     $names = array("next-performance-review-date");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function welcome_call_date() {

     $filter_dmy = $this->session->userdata('welcome_call_date_filter_dmy');
     $sort_col = $this->session->userdata('welcome_call_date_sort_col');
     if(!$sort_col) {
       $sort_col = 'welcome_call_ts';
     }
     $sort_order = $this->session->userdata('welcome_call_date_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     //$criteria = "welcome_call_ts >= '$filter_ts' AND welcome_call_ts <> '0'";
     $criteria = "welcome_call_ts >= '$filter_ts' AND welcome_call_ts <> '0' AND welcome_call_completed=".VALUE_NO;


     $cols = array("id", "company", "welcome_call_ts");

     $records = $this->customers->list_records("", "", $sort_col, $sort_order, "", "","", $cols, $criteria);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/welcome_call_date");
     }
     $col_names = array("Customer Number",	 "Company",	"Welcome Call Date", "Overdue");

     $rows = array();
     foreach ($records as $customer) {
       $row =  array();
       $row[] = $customer->id;
       $row[] = $customer->company;
       $row[] = date('d/m/Y', $customer->welcome_call_ts);
       $row[] = is_ts_overdue($customer->welcome_call_ts);

       $rows[] = $row;
     }

     $names = array("welcome-call-date");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function callback_results() {
     $this->load->model('notes');

     $filter_dmy = $this->session->userdata('callback_results_filter_dmy');
     $sort_col = $this->session->userdata('callback_results_sort_col');
     if(!$sort_col) {
       $sort_col = 'callback_result_ts';
     }
     $sort_order = $this->session->userdata('callback_results_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     $criteria = "notes.callback_result_ts >= '$filter_ts' AND notes.callback_result_ts <> '0'";

    $records =  $this->notes->list_records("", "", $sort_col, $sort_order, "", "", $criteria);


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/callback_results");
     }
     $col_names = array("Date",	 "CVE Agent", "Company", "Customer Number",  "Grade",	"Original Note", "Call Back Result Note", "Call Back Result Tag");

     $rows = array();
     foreach ($records as $note) {
       $row =  array();
       $row[] = $note->callback_result_ts > 0 ? utc_to_london_formatted_dmyhi($note->callback_result_ts): 'na';
       $row[] = ucwords_null($note->first_name. " ".$note->last_name);
       $row[] = ucwords_null($note->customer_company);
       $row[] = $note->customer_id;
       $o = get_customer_grade($note->customer_account_type);
       $row[] = $o->label;


       $row[] = $note->text;
       $row[] = $note->callback_result_text;
       $row[] = $note->callback_result_tag;

       $rows[] = $row;
     }

     $names = array("callback-results");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function callback_results_enquiry() {
     $this->load->model('enquiry_notes');

     $filter_dmy = $this->session->userdata('callback_results_enquiry_filter_dmy');
     $sort_col = $this->session->userdata('callback_results_enquiry_sort_col');
     if(!$sort_col) {
       $sort_col = 'callback_result_ts';
     }
     $sort_order = $this->session->userdata('callback_results_enquiry_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     $criteria = "enquiry_notes.callback_result_ts >= '$filter_ts' AND enquiry_notes.callback_result_ts <> '0'";

    $records =  $this->enquiry_notes->list_records("", "", $sort_col, $sort_order, "", "", $criteria);


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/callback_results");
     }
     $col_names = array("Date",	 "CVE Agent", "Company", "Enquiry Number", 	"Original Note", "Call Back Result Note", "Call Back Result Tag");

     $rows = array();
     foreach ($records as $note) {
       $row =  array();
       $row[] = $note->callback_result_ts > 0 ? utc_to_london_formatted_dmyhi($note->callback_result_ts): 'na';
       $row[] = ucwords_null($note->first_name. " ".$note->last_name);
       $row[] = ucwords_null($note->enquiry_company);
       $row[] = get_enquiry_number_formatted($note->enquiry_id);


       $row[] = $note->text;
       $row[] = $note->callback_result_text;
       $row[] = $note->callback_result_tag;

       $rows[] = $row;
     }

     $names = array("callback-results-enquiry");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }


   function welcome_call_results() {
     $this->load->model('notes');

     $filter_dmy = $this->session->userdata('welcome_call_results_filter_dmy');
     $sort_col = $this->session->userdata('welcome_call_results_sort_col');
     if(!$sort_col) {
       $sort_col = 'welcome_call_ts';
     }
     $sort_order = $this->session->userdata('welcome_call_results_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     $criteria = "notes.welcome_call_ts >= '$filter_ts' AND notes.welcome_call_ts <> '0'";

    $records =  $this->notes->list_records("", "", $sort_col, $sort_order, "", "", $criteria);


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/welcome_call_results");
     }
     $col_names = array("Date",	 "CVE Agent", "Company", "Customer Number",  "Grade",	"Original Note", "Welcome Call Result Note", "Welcome Call Result Tag");

     $rows = array();
     foreach ($records as $note) {
       $row =  array();
       $row[] = $note->welcome_call_ts > 0 ? utc_to_london_formatted_dmyhi($note->welcome_call_ts): 'na';
       $row[] = ucwords_null($note->first_name. " ".$note->last_name);
       $row[] = ucwords_null($note->customer_company);
       $row[] = $note->customer_id;
       $o = get_customer_grade($note->customer_account_type);
       $row[] = $o->label;


       $row[] = $note->text;
       $row[] = $note->welcome_call_result_text;
       $row[] = $note->welcome_call_result_tag;

       $rows[] = $row;
     }

     $names = array("welcome_call-results");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function lapsed_call_results() {
     $this->load->model('notes');

     $filter_dmy = $this->session->userdata('lapsed_call_results_filter_dmy');
     $sort_col = $this->session->userdata('lapsed_call_results_sort_col');
     if(!$sort_col) {
       $sort_col = 'lapsed_call_ts';
     }
     $sort_order = $this->session->userdata('lapsed_call_results_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     $criteria = "notes.lapsed_call_ts >= '$filter_ts' AND notes.lapsed_call_ts <> '0'";

    $records =  $this->notes->list_records("", "", $sort_col, $sort_order, "", "", $criteria);


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/lapsed_call_results");
     }
     $col_names = array("Date",	 "CVE Agent", "Company", "Customer Number",  "Grade",	"Original Note", "Lapsed Call Result Note", "Lapsed Call Result Tag");

     $rows = array();
     foreach ($records as $note) {
       $row =  array();
       $row[] = $note->lapsed_call_ts > 0 ? utc_to_london_formatted_dmyhi($note->lapsed_call_ts): 'na';
       $row[] = ucwords_null($note->first_name. " ".$note->last_name);
       $row[] = ucwords_null($note->customer_company);
       $row[] = $note->customer_id;
       $o = get_customer_grade($note->customer_account_type);
       $row[] = $o->label;


       $row[] = $note->text;
       $row[] = $note->lapsed_call_result_text;
       $row[] = $note->lapsed_call_result_tag;

       $rows[] = $row;
     }

     $names = array("lapsed_call-results");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function marketing_call_results() {
     $this->load->model('notes');

     $filter_dmy = $this->session->userdata('marketing_call_results_filter_dmy');
     $sort_col = $this->session->userdata('marketing_call_results_sort_col');
     if(!$sort_col) {
       $sort_col = 'marketing_call_ts';
     }
     $sort_order = $this->session->userdata('marketing_call_results_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     $criteria = "notes.marketing_call_ts >= '$filter_ts' AND notes.marketing_call_ts <> '0'";

    $records =  $this->notes->list_records("", "", $sort_col, $sort_order, "", "", $criteria);


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/marketing_call_results");
     }
     $col_names = array("Date",	 "CVE Agent", "Company", "Customer Number",  "Grade",	"Original Note", "Marketing Email Result Note", "Marketing Email Result Tag");

     $rows = array();
     foreach ($records as $note) {
       $row =  array();
       $row[] = $note->marketing_call_ts > 0 ? utc_to_london_formatted_dmyhi($note->marketing_call_ts): 'na';
       $row[] = ucwords_null($note->first_name. " ".$note->last_name);
       $row[] = ucwords_null($note->customer_company);
       $row[] = $note->customer_id;
       $o = get_customer_grade($note->customer_account_type);
       $row[] = $o->label;


       $row[] = $note->text;
       $row[] = $note->marketing_call_result_text;
       $row[] = $note->marketing_call_result_tag;

       $rows[] = $row;
     }

     $names = array("marketing_call-results");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function welcome_call_spend() {
     $this->load->model('notes');
     $this->load->model('orders');
     $this->load->model('items');

     $filter_dmy = $this->session->userdata('welcome_call_spend_filter_dmy');
     $sort_col = $this->session->userdata('welcome_call_spend_sort_col');
     if(!$sort_col) {
       $sort_col = 'welcome_call_ts';
     }
     $sort_order = $this->session->userdata('welcome_call_spend_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     $criteria = "notes.welcome_call_ts >= '$filter_ts' AND notes.welcome_call_ts <> '0'";

    $records =  $this->notes->list_records("", "", $sort_col, $sort_order, "", "", $criteria);
    foreach ($records as $record) {
       //$record->spend = $this->items->get_customer_spend($record->customer_id, $record->welcome_call_ts);
       $record->last_order_closed_ts = $this->orders->get_latest_order_closed_ts($record->customer_id);
    }



     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/welcome_call_spend");
     }
     $col_names = array("Welcome Call Date",	"Latest Order Closed Date", "Company",	"Customer Number", "Grade", "Spend");

     $rows = array();
     foreach ($records as $note) {
       $row =  array();
       $row[] = $note->welcome_call_ts > 0 ? utc_to_london_formatted_dmyhi($note->welcome_call_ts): 'na';
       $row[] = $note->last_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($note->last_order_closed_ts): 'na';
       $row[] = ucwords_null($note->customer_company);
       $row[] = $note->customer_id;
       $o = get_customer_grade($note->customer_account_type);
       $row[] = $o->label;
       $row[] = number_format($note->customer_total_spend, 2);


       $rows[] = $row;
     }

     $names = array("welcome-call-spend");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function lapsed_call_spend() {
     $this->load->model('notes');
     $this->load->model('orders');
     $this->load->model('items');

     $filter_dmy = $this->session->userdata('lapsed_call_spend_filter_dmy');
     $sort_col = $this->session->userdata('lapsed_call_spend_sort_col');
     if(!$sort_col) {
       $sort_col = 'lapsed_call_ts';
     }
     $sort_order = $this->session->userdata('lapsed_call_spend_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $filter_ts = $filter_dmy ? strtotime($filter_dmy) : 0;
     $criteria = "notes.lapsed_call_ts >= '$filter_ts' AND notes.lapsed_call_ts <> '0'";

    $records =  $this->notes->list_records("", "", $sort_col, $sort_order, "", "", $criteria);
    foreach ($records as $record) {
      // $record->spend = $this->items->get_customer_spend($record->customer_id, $record->lapsed_call_ts);
       $record->last_order_closed_ts = $this->orders->get_latest_order_closed_ts($record->customer_id);

       $record->count_open = $this->orders->count_open($record->customer_id);
    }



     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/lapsed_call_spend");
     }
     $col_names = array("Lapsed Call Date",	"Latest Order Closed Date", "Company", "Open Order Total",	"Customer Number","Grade", "Spend");

     $rows = array();
     foreach ($records as $note) {
       $row =  array();
       $row[] = $note->lapsed_call_ts > 0 ? utc_to_london_formatted_dmyhi($note->lapsed_call_ts): 'na';
       $row[] = $note->last_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($note->last_order_closed_ts): 'na';
       $row[] = ucwords_null($note->customer_company);
       $row[] = $note->count_open;
       $row[] = $note->customer_id;
       $o = get_customer_grade($note->customer_account_type);
       $row[] = $o->label;
       $row[] = number_format($note->customer_total_spend, 2);


       $rows[] = $row;
     }

     $names = array("lapsed-call-spend");
     if($filter_dmy) {
       $names[] = date ("Y-m-d", strtotime($filter_dmy));

     }

     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   ////////////


   function spend_since_campaign($campaign_id, $campaign_send_ts=0) {
     $this->load->model("items");
     $this->load->model("orders");
     $this->load->helper("mailchimp");

     $records = array();

     $resp = fetch_mc_campaign_sent_to ($campaign_id, 0, 999);

     if(!$resp || !isset($resp->total_items)) {
       loge ("Something failed, error while fetching mailchimp campaign sent-to : ".print_r($resp, true));
       set_flash_message('Something failed, error while fetching mailchimp campaign sent-to.');
       redirect("report/spend_since_campaign/$campaign_id/$campaign_send_ts");
     }else {

       foreach ($resp->sent_to as $sent_to) {
         $customer = $this->customers->get_by_email($sent_to->email_address, array('id', 'company'));
         if(is_null($customer)) {
           continue;
         }
         $o = new StdClass;
         $o->company_name = $customer->company;
         $o->email = $sent_to->email_address;
         $o->customer_id = $customer->id;
         $o->customer_total_spend = $this->items->get_customer_spend($customer->id, $campaign_send_ts);
         $o->open_count = $sent_to->open_count;

         $records[] = $o;

       }

     }



     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/spend_since_campaign/$campaign_id/$campaign_send_ts");
     }
     $col_names = array("Company",	"Customer Number", "Email Opened", "Open Order Total",	"Spends Since Campaign");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = ucwords_null($record->company_name);
       $row[] = $record->customer_id;
       $row[] = $record->open_count > 0 ? 'Yes' : 'No';
       $row[] = $this->orders->count_open($record->customer_id);

       $row[] = number_format($record->customer_total_spend, 2);


       $rows[] = $row;
     }

     $campaign_title = "";
     $info_resp = get_mc_campaign_info($campaign_id);
     if($info_resp && isset($info_resp->settings)) {
       $campaign_title = $info_resp->settings->title ? $info_resp->settings->title : $info_resp->settings->subject_line;
     }

     $names = array("spend_since_campaign");
     if($campaign_title) {
       $names[] = $campaign_title;
     }


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function traffic_lights() {
     $this->load->model('orders');


     $sort_col = $this->session->userdata('traffic_lights_sort_col');
     if(!$sort_col) {
       $sort_col = 'max_closed_ts';
     }
     $sort_order = $this->session->userdata('traffic_lights_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }

    $records = $this->orders->list_latest_closed_orders("", "", $sort_col,$sort_order );
     foreach ($records  as $record) {
       $orders_with_service_types = $this->orders->list_closed_dates_and_service_types($record->customer_id);
       $o = get_customer_score($orders_with_service_types);
       $record->traffic_light = $o->traffic_light;
       $record->open_order_count = $this->orders->count_open($record->customer_id);

       $record->score_grade = $o->score_grade;
       $record->avg_days_per_order = $o->avg_days_per_order;
       $record->days_since_last_order = $o->days_since_last_order;
     }



     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/traffic_lights");
     }
     $col_names = array(	"Latest Order Closed Date", "Company", "Open Order Total",	"Customer Number", "Grade","Repair Order Score", "Average Time Between Repairs (Days)", "Days Since Last Repair", "Spend", "Traffic Light");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
      // $row[] = $record->max_api_ts > 0 ? utc_to_london_formatted_dmyhi($record->max_api_ts): 'na';
      //30.04.2024
      $row[] = $record->max_closed_ts > 0 ? utc_to_london_formatted_dmyhi($record->max_closed_ts): 'na';

       $row[] = ucwords_null($record->customer_company);
       $row[] = $record->open_order_count;
       $row[] = $record->customer_id;
       $o = get_customer_grade($record->customer_account_type);
       $row[] = $o->label;
       $row[] = $record->score_grade;
       $row[] = $record->avg_days_per_order;
       $row[] = $record->days_since_last_order;
       $row[] = number_format($record->customer_total_spend, 2);
       $row[] = ucfirst($record->traffic_light);


       $rows[] = $row;
     }

     $names = array("traffic-lights");


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function email_open() {
     $this->load->model('campaign_messages');


     $sort_col = $this->session->userdata('email_open_report_sort_col');
     if(!$sort_col) {
       $sort_col = 'modified';
     }
     $sort_order = $this->session->userdata('email_open_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


    $records = $this->campaign_messages->list_sent_customer_messages_by_campaign_type("", "", $sort_col, $sort_order);




     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/email_open");
     }
     $col_names = array(	"Company", "Contact", "Email",	"Grade", "Customer Type","Customer Number", "Country", "Subject", "Email Sent Date", "Open Count");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->customer_company ? ucwords_null($record->customer_company) : 'na';

       $row[] = $record->customer_first_name ? ucwords_null($record->customer_first_name ." ". $record->customer_last_name) : '';
       $row[] = $record->customer_email;
        $o = get_customer_grade($record->customer_account_type);
       $row[] = $o->label;

       $row[] = $record->customer_type;
       $row[] = $record->customer_id;
       $row[] = $record->customer_shipping_country ? $record->customer_shipping_country :  $record->customer_billing_country;
       $row[] = $record->subject;

      // $row[] = $record->performance;
      // $row[] = $record->score;
       $row[] = $record->sent_ts > 0 ? utc_to_london_formatted_dmyhi($record->sent_ts): '';

       $row[] = $record->open_count;


       $rows[] = $row;
     }

     $names = array("email-open");


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function product_codes() {
     $this->load->model('parts');
     $this->load->model('excluded_parts');



     $sort_col = $this->session->userdata('product_codes_report_sort_col');
     if(!$sort_col) {
       $sort_col = 'part_number';
     }
     $sort_order = $this->session->userdata('product_codes_sort_order');
     if(!$sort_order) {
       $sort_order = 'asc';
     }

     $search_text = $this->session->userdata('product_code_search_text');


     $skip_excludes = true;
     $excluded_part_numbers = $this->excluded_parts->list_part_numbers();

    $records = $this->parts->list_product_codes_for_report("", "", $sort_col, $sort_order, $skip_excludes, $excluded_part_numbers, $search_text);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/product_codes");
     }
     $col_names = array(	"Part Number","Part Description", "Make", "Model",	"Year", "Date Created", "On Webiste");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->part_number;
       $row[] = $record->name;

       $row[] = $record->make;
       $row[] = $record->model;


       $row[] = $record->year;
       $row[] = ($record->product_created_ts && $record->product_created_ts > 0) ? date('d/m/Y', $record->product_created_ts) : '';

       $row[] = $record->is_on_website == VALUE_YES? 'Yes' : 'No';
       $rows[] = $row;
     }

     $names = array("make-model");


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function part_numbers() {
     $this->load->model('parts');
     $this->load->model('excluded_parts');



     $sort_col = $this->session->userdata('part_numbers_report_sort_col');
     if(!$sort_col) {
       $sort_col = 'part_number';
     }
     $sort_order = $this->session->userdata('part_numbers_sort_order');
     if(!$sort_order) {
       $sort_order = 'asc';
     }


     $excluded_part_numbers = $this->excluded_parts->list_part_numbers();

    $search_text = $this->session->userdata('part_number_search_text');


     $records = $this->parts->list_part_numbers_for_report("", "", $sort_col, $sort_order, $excluded_part_numbers, $search_text);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/part_numbers");
     }

/*
     foreach ($records as $record) {
       $record->number_of_makes =  $this->items->count_vehicle_makes_having_part_number($record->part_number);
       $record->max_min_price_arr =  $this->items->get_max_min_price0($record->part_number);
     }*/

     $col_names = array(	"Part Number","Part Description", "Vehicle Type", "Product Term", "Price",	"On Make/Model Report", "Date Created", "On Webiste");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->part_number;
       $row[] = $record->name;

       $row[] = $record->vehicle_type;

       $row[] = $record->product_term;
      // $row[] = number_format($record->total_price0, 2);
      $value = "";
      if($record->min_price0) {
        $value = number_format( $record->max_price0, 2);
      }
      if($record->max_price0) {
        if($value) {
          $value .= "|";
        }
        $value .= number_format( $record->max_price0, 2);
      }
      /*
       if($record->min_price0 == $record->max_price0) {
         $row[] = number_format( $record->max_price0, 2);
       }
       else {
         $row[] = number_format( $record->min_price0, 2). '|' . number_format( $record->max_price0, 2);
       }*/

       $row[] = $value;

       $row[] = $record->number_of_makes > 0 ? 'Yes' : 'No';


      // $row[] = $record->make? 'Yes' : 'No';
       $row[] = ($record->product_created_ts && $record->product_created_ts > 0) ? date('d/m/Y', $record->product_created_ts) : '';
        $row[] = $record->is_on_website == VALUE_YES? 'Yes' : 'No';
       $rows[] = $row;
     }

     $names = array("part_numbers");


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function frequency_amber() {
     $this->load->model('customers');


     $sort_col = $this->session->userdata('frequency_amber_report_sort_col');
     if(!$sort_col) {
       $sort_col = 'modified';
     }
     $sort_order = $this->session->userdata('frequency_amber_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }

     $criteria = " delay_percent >= '9' AND  delay_percent <= '11' ";
     $records = $this->customers->list_records("", "", $sort_col, $sort_order, "", "", "", array(), $criteria);


     foreach ($records as $record) {
       $o = get_customer_score_by_customer_id($record->id);
       $record->score= $o->score;


      // $o = get_customer_performance_and_style($record->id);
       $record->performance = $record->performance_score;

     }




     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/frequency_amber");
     }
     $col_names = array(	"Company", "Contact", "Email",	"Grade", "Customer Type","Customer Number", "Country", "Performance", "Frequency", "Fleet");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->company ? ucwords_null($record->company) : 'na';

       $row[] = $record->first_name ? ucwords_null($record->first_name ." ". $record->last_name) : '';
       $row[] = $record->email;
        $o = get_customer_grade($record->account_type);
       $row[] = $o->label;

       $row[] = $record->customer_type;
       $row[] = $record->id;

       $row[] = get_customer_country($record);


       $row[] = $record->performance;
       $row[] = $record->score;


       $row[] = @implode(", ", get_customer_fleets($record));


       $rows[] = $row;
     }

     $names = array("frequency-amber");


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }
   function lapsed_customers($stage=1, $grade_type = Customers:: ANY_GRADE, $customer_country=Customers::ANY_COUNTRY) {
     $this->load->model('customers');
     $this->load->model('campaign_messages');
     $this->load->helper('automated');


     $sort_col = $this->session->userdata('automated_lapsed_customers_sort_col');
     if(!$sort_col) {
       $sort_col = 'customers.id';
     }
     $sort_order = $this->session->userdata('automated_lapsed_customers_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }

     //$cols = array();
     //$criteria= "lapsed_stage = '$stage'";
     $criteria = get_lapsed_customer_criteria($stage, $grade_type, $customer_country);

     $records = $this->customers->list_records_lapsed("", "", $sort_col, $sort_order,  $criteria);


    // $records = $this->customers->list_records("", "", $sort_col, $sort_order, "", "", "", $cols, $criteria);

     foreach ($records as $customer) {
       $o = get_customer_score_by_customer_id($customer->id);
       $customer->score = $o->score;
       //$o = get_customer_performance_and_style($customer->id);
       $customer->performance = $customer->performance_score;

     }


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("automated/lapsed_customers/".$stage.'/'.$grade_type);
     }
     $col_names = array(	"Company", "Contact", "Email",	"Grade", "Customer Type","Customer Number", "Country", "Performance", "Frequency","Total Spend", "Latest Order Closed Date", "Latest Note Date", "Latest Message Date", "Lapsed",  "Email Ref. Last 90 Days", "Fleet");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->company ? ucwords_null($record->company) : 'na';

       $row[] = $record->first_name ? ucwords_null($record->first_name ." ". $record->last_name) : '';
       $row[] = $record->email;
        $o = get_customer_grade($record->account_type);
       $row[] = $o->label;

       $row[] = $record->customer_type;
       $row[] = $record->id;

       $row[] = get_customer_country($record);


       $row[] = $record->performance;
       $row[] = $record->score;
       $row[] = number_format($record->total_spend, 2);


       $row[] = $record->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_order_closed_ts): 'na';
       $row[] = $record->latest_note_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_note_ts): 'na';
       $row[] = $record->latest_message_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_message_ts): 'na';


      $row[] =  get_lapsed_duration_label($stage, $record->latest_order_closed_ts);

      $row[] = $record->email_reference_90;

      $row[] = @implode(", ", get_customer_fleets($record));


       $rows[] = $row;
     }

     $grade_category = "";

     if($grade_type == Customers:: NON_BRONZE_NON_COPPER_GRADE ) {
       $grade_category = "non-bronze-non-copper";
     }
     else if($grade_type == Customers::BRONZE_GRADE ) {
       $grade_category = "bronze";
     }
     else if($grade_type == Customers::COPPER_GRADE ) {
       $grade_category = "copper";
     }


     $names = array("lapsed-stage-".$stage, $grade_category);


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function auto_lapsed_customers($stage=1) {
     $this->load->model('customers');
     $this->load->model('campaign_messages');
     $this->load->helper('automated');


     $sort_col = $this->session->userdata('auto_lapsed_customers_sort_col');
     if(!$sort_col) {
       $sort_col = 'customers.id';
     }
     $sort_order = $this->session->userdata('auto_lapsed_customers_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $criteria = get_auto_lapsed_customer_criteria($stage);

     $records = $this->customers->list_records_lapsed("", "", $sort_col, $sort_order,  $criteria);


    // $records = $this->customers->list_records("", "", $sort_col, $sort_order, "", "", "", $cols, $criteria);

     foreach ($records as $customer) {
       $o = get_customer_score_by_customer_id($customer->id);
       $customer->score = $o->score;
       $customer->performance = $customer->performance_score;

     }


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("automated/lapsed_customers/".$stage.'/'.$grade_type);
     }
     $col_names = array(	"Company", "Contact", "Email",	"Grade", "Customer Type","Customer Number", "Country", "Performance", "Frequency","Total Spend", "Latest Order Closed Date", "Latest Note Date", "Latest Message Date", "Lapsed",  "Email Ref. Last 90 Days", "Fleet", "Next Email Flow Template", "Next Schedule Date");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->company ? ucwords_null($record->company) : 'na';

       $row[] = $record->first_name ? ucwords_null($record->first_name ." ". $record->last_name) : '';
       $row[] = $record->email;
        $o = get_customer_grade($record->account_type);
       $row[] = $o->label;

       $row[] = $record->customer_type;
       $row[] = $record->id;

       $row[] = get_customer_country($record);


       $row[] = $record->performance;
       $row[] = $record->score;
       $row[] = number_format($record->total_spend, 2);


       $row[] = $record->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_order_closed_ts): 'na';
       $row[] = $record->latest_note_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_note_ts): 'na';
       $row[] = $record->latest_message_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_message_ts): 'na';


      $row[] =  get_lapsed_duration_label($stage, $record->latest_order_closed_ts);

      $row[] = $record->email_reference_90;

      $row[] = @implode(", ", get_customer_fleets($record));

      $effective_email_flow_template = get_effective_email_flow_template($record);

      $record->next_message_template_name = '';
      if($effective_email_flow_template) {
        $record->next_message_template_name = "[".$effective_email_flow_template->priority."] ".$effective_email_flow_template->template_name;
      }
     $row[] = $record->next_message_template_name;

     $next_schedule_ts = $record->email_flow_schedule_date ? strtotime($record->email_flow_schedule_date) : get_next_schedule_ts_excluding_weekend($record->last_email_flow_email_ts);
     $row[] = $next_schedule_ts > 0 ? date('d/m/Y', $next_schedule_ts): '';


      $rows[] = $row;
     }




     $names = array("auto-lapsed-stage-".$stage);


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }
   function lapsed_enquiries() {
     $this->load->model('enquiries');
     $this->load->helper('automated');


     $sort_col = $this->session->userdata('automated_lapsed_enquiries_sort_col');
     if(!$sort_col) {
       $sort_col = 'enquiries.id';
     }
     $sort_order = $this->session->userdata('automated_lapsed_enquiries_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $criteria = get_lapsed_enquiry_criteria();

     $before_next_stage_ts =  time() - (28 * $this->config->item('days_to_ts_factor'));

     $records = $this->enquiries->list_records_lapsed("", "", $sort_col, $sort_order,  $before_next_stage_ts, $criteria);

     foreach ($records  as $record) {
       $record = update_records_with_has_email_else_where($record);
     }


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("automated/lapsed_enquiries");
     }
     $col_names = array(	"Company", "Contact", "Enquiry Number",	 "Enquiry Date", "Linkedin",  "Job Title", "Email", "Email Present Anywhere Else", "Phone", "Address", "Country", "Postcode", "Industry", "Interest","Registration Number", "Message", "Completed", "Agent Action", "Latest Message Date", "Email Ref. Last 90 Days", "Notes");

     $rows = array();
     foreach ($records as $enquiry) {
       $row =  array();
       $row[] = $enquiry->company ? ucwords_null($enquiry->company) : 'na';

       $row[] = $enquiry->contact_name ? ucwords_null($enquiry->contact_name ) : '';

       $row[] = get_enquiry_number_formatted($enquiry->id);
       $row[] = $enquiry->api_ts ? utc_to_london_formatted_dmyhi($enquiry->api_ts): utc_to_london_formatted_dmyhi(strtotime($enquiry->created));

       $row[] = has_linkedin_profile_to_label($enquiry->has_linkedin_profile);
       $row[] = ucwords_null($enquiry->job_title);
       $row[] = $enquiry->email;
       $row[] = $enquiry->has_email_else_where ? 'Yes' : 'No' ;
       $row[] = $enquiry->phone;
       $row[] = $enquiry->address;
       $row[] = ucwords_null($enquiry->country);
       $row[] = $enquiry->postcode;
       $row[] = $enquiry->industry;
       $row[] = $enquiry->interest;
       $row[] = $enquiry->vrm;
       $row[] = $enquiry->message;
       $row[] = $enquiry->is_completed == VALUE_YES ? 'Yes': 'No';
       $row[] = $enquiry->agent_action;
       $row[] = $enquiry->latest_message_ts > 0 ? utc_to_london_formatted_dmyhi($enquiry->latest_message_ts): 'na';

       $row[] = $enquiry->email_reference_90;
       $row[] = $enquiry->note;
       $rows[] = $row;
     }

     $names = array("lapsed-enquiry");


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

   function order_history($customer_id) {
     $this->load->model('items');

     $sort_col = $this->session->userdata('order_history_sort_col');
     if(!$sort_col) {
       $sort_col = 'items.order_id';
     }
     $sort_order = $this->session->userdata('order_history_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }


     $records = $this->items->list_items_with_vehicle_details("", "", $sort_col, $sort_order, $customer_id);




     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("customer/details/".$customer_id."/order_history");
     }
     $col_names = array(	"Order Closed Date", "Order Number", "Part Number",	"Description", "Service Type","Chassis Number", "Reg Number", "Make", "Model","Year");

     $rows = array();
     foreach ($records as $order_item) {
       $row =  array();
       $row[] = $order_item->closed_ts > 0 ? utc_to_london_formatted_dmyhi($order_item->closed_ts): 'na';

       $row[] = $order_item->order_id;
       $row[] = $order_item->part_number;
       $row[] = $order_item->description;
       $row[] = $order_item->service_type;
       $row[] = $order_item->vin;
       $row[] = $order_item->vrm;
       $row[] = $order_item->make;
       $row[] = $order_item->model;
       $row[] = $order_item->year;

       $rows[] = $row;
     }

     $names = array("order-history");


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }


   function catalog_sent_dates($report_type="customer_report") {
    $this->load->model('catalog_requests');
    $this->load->helper('catalog');

     $sort_col = $this->session->userdata('catalog_sent_dates_sort_col_'.$report_type);
     if(!$sort_col) {
       $sort_col = 'catalog_requests.sent_ts';
       if($report_type =="customers_last_catalog_report") {
         $sort_col = 'latest_sent_ts';
       }
     }
     $sort_order = $this->session->userdata('catalog_sent_dates_sort_order_'.$report_type);
     if(!$sort_order) {
       $sort_order = 'desc';
     }

     $records = array();
     if($report_type == 'customer_report') {
       $records  = $this->catalog_requests->list_records_for_customer_report("", "", $sort_col, $sort_order);
       foreach ($records as $record) {
          $record = catalog_update_customer_fleet_and_performance($record);
       }

     }
     else if($report_type == 'customers_last_catalog_report') {
       $records  = $this->catalog_requests->list_records_for_customers_last_catalog_report("", "", $sort_col, $sort_order);
       foreach ($records as $record) {
         $record = catalog_update_customer_fleet_and_performance($record);
         $o = $this->catalog_requests->get_latest_sent_record($record->customer_id);
         $record->latest_template_name = is_null($o) ? '': $o->template_name;

       }
     }
     else if($report_type == 'non_customer_report') {
       $records  = $this->catalog_requests->list_records_for_non_customer_report("", "", $sort_col, $sort_order);
     }
     else { //customer_not_sent_report
       $catalog_sent_customer_ids = $this->catalog_requests->list_customer_ids_from_catalogs_sent();

       $records = $this->customers->list_records_catalog_not_sent("", "", $sort_col, $sort_order, $catalog_sent_customer_ids);
       foreach ($records as $record) {
         /*$record->customer_fleets = get_customer_fleets($record);
         $o = get_customer_score_by_customer_id($record->id);
         $record->customer_score_badge = $o->score;

         $o = get_performance_score_style($record->performance_score);
         $record->performance_badge = get_score_badge($record->performance_score, $o->color); */
         $record->customer_id = $record->id;
         $record = catalog_update_customer_fleet_and_performance($record);

       }

     }

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/catalog_sent_dates/$report_type");
     }
     $col_names = array();
     if($report_type == 'customer_report' || $report_type == 'customers_last_catalog_report') {
       $col_names = array(	"Last Catalogue Sent Date", "Catalogue Template Sent", "Company");
       $col_names[] = "Customer Number";
       $col_names = array_merge($col_names, array("Contact Name","Country","Customer Type", "Grade", "Customer Score", "Customer Frequency", "Latest Order Closed Date","Total Spend", "Fleet"));
     }
     /*else if($report_type == 'customers_last_catalog_report') {
       $col_names = array(	"Last Catalogue Sent Date", "Catalogue Template Sent", "Company");
       $col_names[] = "Customer Number";
       $col_names = array_merge($col_names, array("Contact Name","Country","Customer Type", "Grade", "Customer Score", "Customer Frequency", "Latest Order Closed Date","Total Spend", "Fleet"));
     }*/
     else if($report_type == 'non_customer_report') {
       $col_names = array(	"Last Catalogue Sent Date", "Catalogue Template Sent", "Company");
       $col_names[] = "Enquiry Number";
       $col_names[] = "Contact Name";
     }
     else if($report_type == 'customer_not_sent_report') {
       $col_names = array("Company",	"Customer Number", "Contact Name","Country", "Customer Type", "Grade", "Customer Score", "Customer Frequency","Latest Order Closed Date","Total Spend", "Fleet");

     }

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       if($report_type == 'customer_report' || $report_type == 'non_customer_report') {
         $row[] = $record->sent_ts > 0 ? utc_to_london_formatted_dmyhi($record->sent_ts): '';

         $row[] = $record->template_name;
       }
       else if($report_type == 'customers_last_catalog_report') {
         $row[] = $record->latest_sent_ts > 0 ? utc_to_london_formatted_dmy($record->latest_sent_ts): '';

         $row[] = $record->latest_template_name;
       }
       $row[] = $record->company;
       if($report_type == 'customer_report' || $report_type == 'customers_last_catalog_report') {
         $row[] = $record->customer_id;
       }
       else if($report_type == 'customer_not_sent_report') {
         $row[] = $record->id;
       }
       else if($report_type == 'non_customer_report') {
         $row[] = get_enquiry_number_formatted($record->enquiry_id);
       }

       $row[] = $record->first_name ||  $record->last_name  ? ucwords_null($record->first_name." ", $record->last_name): '';

       if($report_type == 'customer_report' || $report_type == 'customer_not_sent_report' || $report_type == 'customers_last_catalog_report') {
         $row[] = get_customer_country($record);
         $row[] = $record->customer_type;
         $o = get_customer_grade($record->account_type);
         $row[] = $o->label;
         $row[] = $record->performance_score;
         $row[] = $record->customer_score_badge;
         $row[] = $record->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmy($record->latest_order_closed_ts): 'na';
         $row[] = $record->total_spend ? number_format($record->total_spend, 2): '0.00';
         $row[] = @implode(", ", $record->customer_fleets);
       }

       $rows[] = $row;
     }

     $name = str_replace ("_", "-", "catalog-sent-dates-".$report_type);


     $file_name = "$name.csv";
     export_records( $file_name, $col_names,$rows);
   }

   function job_notes() {
     $this->load->model('orders');
     $this->load->model('items');
     $this->load->model('fixably_notes');


     $sort_col = $this->session->userdata('job_notes_report_sort_col');
     if(!$sort_col) {
       $sort_col = 'modified';
     }
     $sort_order = $this->session->userdata('job_notes_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }

     $filter = array('is_closed' => VALUE_YES, 'is_draft' => VALUE_NO);
     $cols = array('id', 'make');

     $records = $this->orders->list_records("", "", $sort_col, $sort_order, $filter, $cols);
     foreach ($records as $record) {
       $items = $this->items->list_order_part_numbers_name_and_quantity($record->id, $this->config->item("order_item_exclude_patterns"));
       $record->parts = array();
       foreach ($items as $item) {
         $record->parts[] = $item->part_number. " ~ ".$item->name;
       }
       $record->diagnosis_notes = $this->fixably_notes->list_notes_for_order($record->id, array('diagnosis'));
       $record->resolution_notes = $this->fixably_notes->list_notes_for_order($record->id, array('resolution'));
       $record->detailed_notes = $this->fixably_notes->list_notes_for_order($record->id, array('detailed'));
     }




     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("report/job_notes");
     }
     //, "Detailed Note"
     $col_names = array(	"Job Number", "Vehicle Make", "Product Code & Description", "Diagnosis Note",	"Resolution Note");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->id;
       $row[] = $record->make;


       $row[] =implode("\n", $record->parts);
       $row[] = implode("\n", array_column($record->diagnosis_notes, 'text'));
       $row[] = implode("\n", array_column($record->resolution_notes, 'text'));
      // $row[] = implode("\n", array_column($record->detailed_notes, 'text'));

       $rows[] = $row;
     }


     $file_name = "job-notes.csv";
     export_records( $file_name, $col_names,$rows);
   }






   function _make_row($cell_offset) {
     $row = array();
     for ($i = 0; $i < $cell_offset; $i++) {
       $row[] = "";
     }

     return $row;
   }


}
