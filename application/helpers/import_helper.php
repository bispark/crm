<?php
/*
 * Created on January 28, 2024
 *
 * www.bispark.com
 *
 */


 function import_enquiries_csv ($csv_file) {
   $ci = & get_instance();
   $ci->load->model('enquiries');
   $n_cols = 11;
   $row_num = 0;
   $error_messages = array();

   if (($handle = fopen($csv_file, "r")) !== FALSE) {
     while (!feof($handle)) {
       $row = fgetcsv($handle, 0, ",", "\"", "\\");
       $row_num++;
       if (empty ($row)) {
         continue;
       }
       if ($row_num == 1) {
         $col_names = $row;

         if (count($col_names) != $n_cols) {
           $error_messages[] = " $row_num : invalid format, column count does not match.";
           break;
         }
         continue;
       }




       $values = array();
       $values['api_ts'] = isset($row[0]) ? strtotime(str_replace ('@',',',$row[0])) : 0;

       $values['contact_name'] = isset($row[1]) ? $row[1]: '';
       $values['company'] = isset($row[2]) ? $row[2] : '';
       $values['job_title'] = isset($row[3]) ? $row[3] : '';
       $values['vrm'] = isset($row[4]) ? $row[4] : '';
       $values['country'] = isset($row[5]) ? $row[5] : '';
       $values['interest'] = isset($row[6]) ? $row[6] :'';
       $values['email'] = isset($row[7]) ? $row[7] : '';
       $values['phone'] = isset($row[8]) ? $row[8] : '';
       $values['industry'] = isset($row[9]) ? $row[9] : '';
       $values['message'] = isset($row[10]) ? $row[10] : '';

       $is_duplicate = $ci->enquiries->get_is_duplicate($values);
       $id = '';
       if(!$is_duplicate) {
         $id = $ci->enquiries->create($values);
       }

       if(!$id) {
         $error_messages[] = "$row_num : Duplicate or error while importing: ".print_r($row, true);
         continue;

       }

     }
     fclose($handle);
   }
   return $error_messages;
 }

 function import_marketing_leads_csv ($csv_file) {
   $ci = & get_instance();
   $ci->load->model('marketing_leads');
   $n_cols = 11;
   $row_num = 0;
   $error_messages = array();

   if (($handle = fopen($csv_file, "r")) !== FALSE) {
     while (!feof($handle)) {
       $row = fgetcsv($handle, 0, ",", "\"", "\\");
       $row_num++;
       if (empty ($row)) {
         continue;
       }
       if ($row_num == 1) {
         $col_names = $row;

         if (count($col_names) != $n_cols) {
           $error_messages[] = " $row_num : invalid format, column count does not match.";
           break;
         }
         continue;
       }





       $values = array();
       $values['campaign_name'] = isset($row[0]) ? $row[0]: '';
       $values['contact_name'] = isset($row[1]) ? $row[1]: '';
       $values['company'] = isset($row[2]) ? $row[2] : '';
       $values['job_title'] = isset($row[3]) ? $row[3] : '';
       $values['address'] = isset($row[4]) ? $row[4] :'';
       $values['city'] = isset($row[5]) ? $row[5] :'';
       $values['country'] = isset($row[6]) ? $row[6] : '';
       $values['postcode'] = isset($row[7]) ? $row[7] : '';
       $values['industry'] = isset($row[8]) ? $row[8] : '';
       $values['vehicles'] = isset($row[9]) ? $row[9] : '';
       $values['sites'] = isset($row[10]) ? $row[10] : '';

       $is_duplicate = $ci->marketing_leads->get_is_duplicate($values);
       $id = '';
       if(!$is_duplicate) {
         $id = $ci->marketing_leads->create($values);
       }

       if(!$id) {
         $error_messages[] = "$row_num : Duplicate or error while importing: ".print_r($row, true);
         continue;

       }

     }
     fclose($handle);
   }
   return $error_messages;
 }

function import_leadinfo_companies_csv($csv_file) {
  $ci = & get_instance();
  $ci->load->model('leadinfo_details');
  $ci->load->helper('leadinfo');
  $min_n_cols = 6;
  $row_num = 0;
  $error_messages = array();

  $assoc = array();
  //Lead score,Company Name,Tags,City,Province,Distance,Country,Employees,Branch,Pages,Sessions,Duration

  if (($handle = fopen($csv_file, "r")) !== FALSE) {
    while (!feof($handle)) {
      $row = fgetcsv($handle, 0, ",", "\"", "\\");
      $row_num++;
      if (empty ($row)) {
        continue;
      }

      if ($row_num == 1) {
        $col_names = $row;

        if (count($col_names) < $min_n_cols) {
          $error_messages[] = " $row_num : invalid format, too few columns..";
          break;
        }

        for ($n = 0; $n < count($col_names); $n++) {
          if(isset($row[$n])) {
            $column_heading = $row[$n];
            if($column_heading == 'Company Name') {
              $assoc['COMPANY_INDEX'] = $n;
            }
            else if($column_heading == 'Lead score') {
              $assoc['SCORE_INDEX'] = $n;
            }
            else if($column_heading == 'Comments') {
              $assoc['COMMENTS_INDEX'] = $n;
            }
            else if($column_heading == 'Email address') {
              $assoc['EMAIL_INDEX'] = $n;
            }
            else if($column_heading == 'Street') {
              $assoc['STREET_INDEX'] = $n;
            }
            else if($column_heading == 'Postal code') {
              $assoc['POSTCODE_INDEX'] = $n;
            }
            else if($column_heading == 'Tags') {
              $assoc['TAGS_INDEX'] = $n;
            }
            else if($column_heading == 'City') {
              $assoc['CITY_INDEX'] = $n;
            }
            else if($column_heading == 'Province') {
              $assoc['STATE_INDEX'] = $n;
            }
            else if($column_heading == 'Country') {
              $assoc['COUNTRY_INDEX'] = $n;
            }
            else if($column_heading == 'Employees') {
              $assoc['EMPLOYEE_COUNT_INDEX'] = $n;
            }
            else if($column_heading == 'Employees in group') {
              $assoc['EMPLOYEE_TOTAL_INDEX'] = $n;
            }
            else if($column_heading == 'Pages') {
              $assoc['PAGE_INDEX'] = $n;
            }
            else if($column_heading == 'Branch') {
              $assoc['INDUSTRY_INDEX'] = $n;
            }
            else if($column_heading == 'Founded') {
              $assoc['FOUNDED_INDEX'] = $n;
            }
            else if($column_heading == 'Sales volume') {
              $assoc['SALES_INDEX'] = $n;
            }
            else if($column_heading == 'VAT') {
              $assoc['VAT_INDEX'] = $n;
            }
            else if($column_heading == 'URL') {
              $assoc['WEBSITE_INDEX'] = $n;
            }
            else if($column_heading == 'Link to inbox') {
              $assoc['LINK_INDEX'] = $n;
            }
            else if($column_heading == 'Sessions') {
              $assoc['SESSIONS_INDEX'] = $n;
            }
            else if($column_heading == 'Duration') {
              $assoc['DURATION_INDEX'] = $n;
            }
            else if($column_heading == 'Phone number') {
              $assoc['PHONE_INDEX'] = $n;
            }
            else if($column_heading == 'Twitter') {
              $assoc['TWITTER_INDEX'] = $n;
            }
            else if($column_heading == 'Facebook') {
              $assoc['FACEBOOK_INDEX'] = $n;
            }
            else if($column_heading == 'Linkedin') {
              $assoc['LINKEDIN_INDEX'] = $n;
            }
            else if($column_heading == 'Instagram') {
              $assoc['INSTAGRAM_INDEX'] = $n;
            }
            else if($column_heading == 'First visit') {
              $assoc['FIRST_VISIT_INDEX'] = $n;
            }
            else if($column_heading == 'Last visit') {
              $assoc['LAST_VISIT_INDEX'] = $n;
            }



          }


        }
        continue;
      }

      $values = array();

      $values['company'] = isset($assoc['COMPANY_INDEX']) ? $row[$assoc['COMPANY_INDEX']] : '';
      $values['comments'] = isset($assoc['COMMENTS_INDEX']) ? $row[$assoc['COMMENTS_INDEX']] : '';
      $values['email'] = isset($assoc['EMAIL_INDEX']) ? $row[$assoc['EMAIL_INDEX']] : '';


      $values['country'] =isset($assoc['COUNTRY_INDEX']) ? $row[$assoc['COUNTRY_INDEX']] : '';
      $values['state'] = isset($assoc['STATE_INDEX']) ? $row[$assoc['STATE_INDEX']] : '';
      $values['city'] = isset($assoc['CITY_INDEX']) ? $row[$assoc['CITY_INDEX']] : '';
      $values['address1'] = isset($assoc['STREET_INDEX']) ? $row[$assoc['STREET_INDEX']] : '';
      $values['postcode'] = isset($assoc['POSTCODE_INDEX']) ? $row[$assoc['POSTCODE_INDEX']] : '';

      $values['page_count'] = isset($assoc['PAGE_INDEX']) ? $row[$assoc['PAGE_INDEX']] : 0;
      $values['session_count'] = isset($assoc['SESSIONS_INDEX']) ? $row[$assoc['SESSIONS_INDEX']] : 0;
      $values['duration'] = isset($assoc['DURATION_INDEX']) ? $row[$assoc['DURATION_INDEX']] : 0;

      $values['tags'] = isset($assoc['TAGS_INDEX']) ? $row[$assoc['TAGS_INDEX']] : '';
      $values['first_visit_ts'] = isset($assoc['FIRST_VISIT_INDEX']) ? strtotime($row[$assoc['FIRST_VISIT_INDEX']]) : 0;
      $values['last_visit_ts'] = isset($assoc['LAST_VISIT_INDEX']) ? strtotime($row[$assoc['LAST_VISIT_INDEX']]) : 0;




      $values['employee_count'] = isset($assoc['EMPLOYEE_COUNT_INDEX']) ? $row[$assoc['EMPLOYEE_COUNT_INDEX']] : 0;
      $values['employee_total'] = isset($assoc['EMPLOYEE_TOTAL_INDEX']) ? $row[$assoc['EMPLOYEE_TOTAL_INDEX']] : 0;

      $values['vat_number'] = isset($assoc['VAT_INDEX']) ? $row[$assoc['VAT_INDEX']] : '';
      $values['website'] = isset($assoc['WEBSITE_INDEX']) ? $row[$assoc['WEBSITE_INDEX']] : '';
      $values['leadinfo_link'] = isset($assoc['LINK_INDEX']) ? $row[$assoc['LINK_INDEX']] : '';
      $values['sales_volume'] = isset($assoc['SALES_INDEX']) ? $row[$assoc['SALES_INDEX']] : '';



      $values['founding_year'] = isset($assoc['FOUNDED_INDEX']) ? $row[$assoc['FOUNDED_INDEX']] : '';
      $values['linkedin'] = isset($assoc['LINKEDIN_INDEX']) ? $row[$assoc['LINKEDIN_INDEX']] : '';
      $values['twitter'] = isset($assoc['TWITTER_INDEX']) ? $row[$assoc['TWITTER_INDEX']] : '';
      $values['facebook'] = isset($assoc['FACEBOOK_INDEX']) ? $row[$assoc['FACEBOOK_INDEX']] : '';
      $values['instagram'] = isset($assoc['INSTAGRAM_INDEX']) ? $row[$assoc['INSTAGRAM_INDEX']] : '';
      $values['phone'] = isset($assoc['PHONE_INDEX']) ? $row[$assoc['PHONE_INDEX']] : '';
      $values['industry'] = isset($assoc['INDUSTRY_INDEX']) ? $row[$assoc['INDUSTRY_INDEX']] : '';

      if($values['linkedin']) {
        $values['has_linkedin_profile'] = VALUE_YES;
      }


      //$is_duplicate = $ci->leadinfo_details->get_is_duplicate($values);
    //  $is_duplicate = $ci->leadinfo_details->get_is_duplicate(array('company'=>  $values['company']));
      $leadinfo_detail = $ci->leadinfo_details->get_by_company_name( $values['company'], array('id'));
      $is_duplicate = !is_null($leadinfo_detail);
      $id = '';
      if(!$is_duplicate) {
        $id = $ci->leadinfo_details->create($values);
      }
      else {
        $id = $leadinfo_detail->id;
        $ci->leadinfo_details->update($id, $values);
      }

      if(isset($values['tags']) && $values['tags']) {

        $page_urls = get_leadinfo_page_urls($values['tags']);
        $first_visit_ts = 0;
        if(isset($values['first_visit_ts'])) {
          $first_visit_ts = $values['first_visit_ts'];
        }

        if($id && !empty($page_urls)) {
          foreach ($page_urls as $page_url) {
            $page_view_id = create_unique_lead_info_page_view($id, $page_url, $first_visit_ts);
            if($page_view_id) {
                logi("import_leadinfo_companies_csv: created page view: $page_url for ".$values['company']);
            }
          }
        }

      }

      if(!$id) {
        $error_messages[] = "$row_num : Duplicate {$values['company']} or error while importing: ".print_r($row, true);
        continue;

      }

    }
    fclose($handle);
  }
  return $error_messages;

}

function import_leadinfo_page_views_csv($csv_file) {
  $ci = & get_instance();
  $ci->load->model('leadinfo_details');
  $ci->load->model('leadinfo_page_views');
  $min_n_cols = 4;
  $row_num = 0;
  $error_messages = array();

  $assoc = array();

  if (($handle = fopen($csv_file, "r")) !== FALSE) {
    while (!feof($handle)) {
      $row = fgetcsv($handle, 0, ",", "\"", "\\");
      $row_num++;
      if (empty ($row)) {
        continue;
      }

      if ($row_num == 1) {
        $col_names = $row;


        if (count($col_names) < $min_n_cols) {
          $error_messages[] = " $row_num : invalid format, too few columns..";
          break;
        }

        for ($n = 0; $n < count($col_names); $n++) {

          if(isset($row[$n])) {
            $column_heading = $row[$n];

            //contorl character in heading
            $column_heading_for_name = substr($column_heading, 3);

            if($column_heading == 'Name' || $column_heading_for_name == 'Name') {
              $assoc['COMPANY_INDEX'] = $n;
            }
            else if($column_heading == 'Visiting time') {
              $assoc['VISITING_TIME_INDEX'] = $n;
            }
            else if($column_heading == 'Page URL') {
              $assoc['PAGE_URL_INDEX'] = $n;
            }
            else if($column_heading == 'Page title') {
              $assoc['PAGE_TITLE_INDEX'] = $n;
            }
            else if($column_heading == 'Duration') {
              $assoc['DURATION_INDEX'] = $n;
            }
            else if($column_heading == 'Referrer') {
              $assoc['REFERRER_INDEX'] = $n;
            }

          }


        }
        $col_indexes = array_keys($assoc);

        if(!in_array('COMPANY_INDEX', $col_indexes) || !in_array('PAGE_URL_INDEX', $col_indexes)) {
          $error_messages[] = "Invalid  CSV format - Name, Page URL ... columns missing.";
          break;
        }
        continue;
      }



      $company_name = isset($assoc['COMPANY_INDEX']) ? $row[$assoc['COMPANY_INDEX']] : '';

      $leadinfo_detail = $company_name ? $ci->leadinfo_details->get_by_company_name($company_name, array('id')) : null;

       if(is_null($leadinfo_detail)) {
          $error_messages[] = " $row_num : Company name is blank ...";
         continue;
       }

      $values = array();

      $values['leadinfo_details_id'] = $leadinfo_detail->id;

      $values['url'] = isset($assoc['PAGE_URL_INDEX']) ? $row[$assoc['PAGE_URL_INDEX']] : '';
      $values['visit_ts'] = isset($assoc['VISITING_TIME_INDEX']) ? strtotime($row[$assoc['VISITING_TIME_INDEX']]) : 0;

      $values['duration'] =isset($assoc['DURATION_INDEX']) ? $row[$assoc['DURATION_INDEX']] : '';
      $values['page_title'] = isset($assoc['PAGE_TITLE_INDEX']) ? $row[$assoc['PAGE_TITLE_INDEX']] : '';
      $values['referrer'] = isset($assoc['REFERRER_INDEX']) ? $row[$assoc['REFERRER_INDEX']] : '';

      $is_duplicate = $ci->leadinfo_page_views->get_is_duplicate($values);


      $id = '';
      if(!$is_duplicate) {
        $id = $ci->leadinfo_page_views->create($values);
      }

      if(!$id) {
        $error_messages[] = "$row_num : Duplicate or error while importing: ".print_r($row, true);
        continue;

      }

    }
    fclose($handle);
  }
  return $error_messages;

}



 function import_fleet_details_csv ($csv_file) {
   $ci = & get_instance();
   $ci->load->model('customers');
   $ci->load->model('fleet_details');

   $n_cols = 9;
   $row_num = 0;
   $error_messages = array();

   if (($handle = fopen($csv_file, "r")) !== FALSE) {
     while (!feof($handle)) {
       $row = fgetcsv($handle, 0, ",", "\"", "\\");
       $row_num++;
       if (empty ($row)) {
         continue;
       }
       if ($row_num == 1) {
         $col_names = $row;

         if (count($col_names) != $n_cols) {
           $error_messages[] = " $row_num : invalid format, column count does not match.";
           break;
         }
         continue;
       }


       $values = array();
       $values['fleet_number'] = isset($row[0]) ? $row[0]: '';
       $values['specification'] = isset($row[1]) ? $row[1]: '';
       $values['reg_number'] = isset($row[2]) ? $row[2] : '';
       if($values['reg_number']) {
         $is_duplicate = $ci->fleet_details->get_is_duplicate_reg_number($values['reg_number']);
         if($is_duplicate) {
           $error_messages[] = "$row_num : Duplicate registration number while importing: ".print_r($row, true);
           continue;
         }
       }
       $values['make'] = isset($row[3]) ? $row[3] :'';
       $values['year'] = isset($row[4]) ? $row[4] :'';
       $values['haulier'] = isset($row[5]) ? $row[5] : '';
       $values['livery'] = isset($row[6]) ? $row[6] : '';




       $is_duplicate = $ci->fleet_details->get_is_duplicate($values);
       $id = '';
       if(!$is_duplicate) {
         $values['customer_id'] = isset($row[7]) ? $row[7] : '';
         if(!$values['customer_id']) {
           $contact_number =  isset($row[8]) ? $row[8] : '';
           if($contact_number) {
            $values['customer_id']=  $ci->customers->get_customer_id_by_phone_approx($contact_number);
           }
         }
         $id = $ci->fleet_details->create($values);
       }

       if(!$id) {
         $error_messages[] = "$row_num : Duplicate or error while importing: ".print_r($row, true);
         continue;

       }

     }
     fclose($handle);
   }
   return $error_messages;
 }
