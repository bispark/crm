<?php
/*
* Created on February 14, 2024
*
* Bispark Software Services
* www.bispark.com
*/


function get_variables_substituted($str, $receiver_first_name, $receiver_last_name, $receiver_company, $to_email="", $sender_id="", $key_val_assoc = array()) {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->helper('campaign');

  $avatar = '<img width="96px" src="'.get_profile_image_url($sender_id ? $sender_id : get_user_id()).'" />';
  $review_bar =
  '<table  role="presentation" border="0" cellspacing = "0" width="100%">'.
  '<tr>'.
  '<td><a href="'.$ci->config->item('facebook_review_url').'"> <img width="140px" src="'.IMAGE_URL.'review-us-on-facebook.png'.'"   title="review us on Facebook" /></a></td>'.
  '<td><a href="'.$ci->config->item('google_review_url').'"> <img width="130px" src="'.IMAGE_URL.'review-us-on-google.png'.'"   title="review us on Google" /></a></td>'.
  '<td><a href="'.$ci->config->item('trustpilot_review_url').'"> <img width="150px" src="'.IMAGE_URL.'review-us-on-trustpilot.png'.'"   title="review us on Trustpilot" /></a></td>'.
  '</tr>'.
  '</table>';

  $first_name = get_first_name();
  $full_name = get_first_name(). " ".get_last_name();

  if($sender_id) {
    $sender = $ci->users->get_by_pk($sender_id);
    $first_name = $sender->first_name;
    $full_name = $sender->first_name. " ".($sender->last_name ? $sender->last_name : '');
  }

 $from_arr = array(
    "[[first_name]]",
    "[[last_name]]",
    "[[company]]",
    "[[sender_first_name]]",
    "[[sender_full_name]]",
    "[[sender_avatar]]",
    "[[review_bar]]",
    "[[unsubscribe_link]]"
  );


  $to_arr = array(
    ucfirst_null($receiver_first_name),
    ucfirst_null($receiver_last_name),
    ucwords_null($receiver_company),
    ucwords_null($first_name),
    ucwords_null($full_name),
    $avatar,
    $review_bar,
    get_unsubscribe_link($to_email)
  );

  foreach ($key_val_assoc as $key=>$val) {
    if (str_contains($str, $key)) {
      $from_arr[] =$key;
      $to_arr[] = $val;
    }
  }

  return @str_replace($from_arr, $to_arr, $str);
}



function get_product_term_vehicle_make_substituted ($str, $customer_id) {
  $from_arr = array();
  $to_arr = array();

  if (str_contains($str, "[[product_term]]") || str_contains($str, "[[vehicle_make]]") ||  str_contains($str, "[[vehicle_make_and_product_term]]")) {
    $for_latest_order = true;
    $assoc = get_customer_vehicle_type_and_product_term($customer_id, $for_latest_order);

    $from_arr[] ="[[product_term]]";
    $to_arr[] = $assoc["product_term"];

    $from_arr[] ="[[vehicle_make]]";
    $to_arr[] = $assoc["vehicle_type"];

    $from_arr[] ="[[vehicle_make_and_product_term]]";
    if($assoc["vehicle_type"] == "multiple" || $assoc["product_term"] == "multiple") {
      $to_arr[] = "multiple";
    }
    else {
      $to_arr[] = $assoc["vehicle_type"]. " ".$assoc["product_term"];
    }
  }
    return @str_replace($from_arr, $to_arr, $str);

}

function get_template_variables_and_values ($receiver_first_name, $receiver_last_name, $receiver_company, $to_email="", $sender_id="", $key_val_assoc = array(), $customer_id = '') {
  $first_name = get_first_name();
  $full_name = get_first_name(). " ".get_last_name();

  if($sender_id) {
    $sender = $ci->users->get_by_pk($sender_id);
    $first_name = $sender->first_name;
    $full_name = $sender->first_name. " ".($sender->last_name ? $sender->last_name : '');
  }

  $ret = array (
    'first_name' => ucfirst_null($receiver_first_name),
    'last_name' => ucfirst_null($receiver_last_name),
    'company'=> ucwords_null($receiver_company),
    'sender_first_name' => ucwords_null($first_name),
    'sender_full_name' => ucwords_null($full_name)
  );

  foreach ($key_val_assoc as $key=>$val) {
    $key_name = str_replace( array('[[', ']]'), '',$key);
    $ret[$key_name] = $val;
  }
  if($customer_id) {
    $for_latest_order = true;
    $assoc = get_customer_vehicle_type_and_product_term($customer_id, $for_latest_order);

    $ret['product_term'] = $assoc["product_term"];
    $ret['vehicle_type'] = $assoc["vehicle_type"];
    if($assoc["vehicle_type"] == "multiple" || $assoc["product_term"] == "multiple") {
      $ret['vehicle_make_and_product_term'] = "multiple";
    }
    else {
      $ret['vehicle_make_and_product_term'] = $assoc["vehicle_type"]. " ".$assoc["product_term"];
    }

  }
  return $ret;
}


function get_product_substituted($cont) {
  $ci = & get_instance();

  $products = _get_products_from_tags($cont);
  foreach ($products as $product) {
    if(!preg_match('/\<p\>(.*?)\<\/p\>/s', $product->description, $passage_matches)) {
      //continue;
    }

    $data = array('product'=>$product);
    if(count($passage_matches) > 1) {
      $data['product_description_passage'] = $passage_matches[1];
      $product_faults = str_replace($passage_matches[0], '', $product->description);
      if($product_faults) {
        $data['product_faults'] = $product_faults;

      }
    }
    $cont_block = $ci->load->view('customer/messages/product_mail_template', $data, TRUE);
    $cont =str_replace ('[[product_'.$product->part_number.']]', $cont_block, $cont);
  }
  return $cont;

}




function get_multiple_email_blocks_substituted($cont, $horizonatal = true) {
  $ci = & get_instance();

  $pattern = $horizonatal ? "^\[\[(.*?)\]\]^" : "^\{\{(.*?)\}\}^" ;
  $matches = array();


  if(preg_match_all($pattern,$cont, $matches)) {
    if(count($matches) > 1) {

      foreach ($matches[1] as $multiple_email_block_tag_str) {
        //$multiple_email_block_tag_str =  emailblock_x,email_block_y ....
        $email_blocks = _get_multiple_email_blocks($multiple_email_block_tag_str);
        if(empty($email_blocks)) {
          continue;
        }
        $data = array('email_blocks'=>$email_blocks);

        $template = $horizonatal ? 'horizontal' : 'vertical';

        $cont_block = $ci->load->view("customer/messages/{$template}_email_block_template", $data, TRUE);
        $start = $horizonatal ? "[[" : "{{" ;
          $end = $horizonatal ? "]]" : "}}" ;
          $cont =str_replace ($start.$multiple_email_block_tag_str.$end, $cont_block, $cont);
        }

      }

    }
    return $cont;

  }

  function _get_products_from_tags($cont) {
    $ci = & get_instance();
    $ci->load->model('products');
    $products = array();
    $pattern = "^\[\[(.*?)\]\]^";

    $matches = array();


    if(preg_match_all($pattern,$cont, $matches)) {
      if(count($matches) > 1) {
        foreach ($matches[1] as $product_tag) {
          $part_number = str_replace('product_', '', $product_tag);

          if(!$part_number) {
            continue;
          }
          $product = $ci->products->get_by_part_number(trim($part_number));

          if(is_null($product)) {
            continue;
          }
          $products[] = $product;
        }
      }
    }
    return $products;
  }

  //e.g., emailblock_x,email_block_y ....
  function _get_multiple_email_blocks($multiple_email_block_tag_str) {
    $ci = & get_instance();
    $ci->load->model('email_blocks');

    $email_blocks = array();
    $email_block_tags = @explode(",",  $multiple_email_block_tag_str);
    foreach ($email_block_tags as $email_block_tag) {
      $name = str_replace('emailblock_', '', $email_block_tag);

      if(!$name) {
        continue;
      }
      $email_block = $ci->email_blocks->get_by_name(trim($name));

      if(is_null($email_block)) {
        continue;
      }
      $email_blocks[] = $email_block;
    }
    return $email_blocks;
  }

  function get_can_delete_message_template($template_id) {
    $ci = & get_instance();
    $ci->load->model('campaigns');
    return !$ci->campaigns->get_is_template_used($template_id);

  }

  function get_excluded_message_template_id() {
    $ci = & get_instance();
    $ci->load->model('message_templates');
    $id = $ci->message_templates->get_excluded_id();
    if(is_null($id)) {
      $id = $ci->message_templates->create(array('name'=>'pseudo', 'subject'=>'', 'content'=>'', 'exclude'=>VALUE_YES));
    }
    return $id;
  }

  function get_context_template_assoc  () {
    $ci = & get_instance();
    $ci->load->model('message_templates');
    $context_templates = $ci->message_templates->list_records('name', 'asc', '', array('context_id', 'vehicle_make_id', 'name', 'id'));

    $context_template_assoc = array();

    foreach ($context_templates as $ct) {
      //$key = !$ct->context_id ? "General" : get_message_template_context_label($ct->context_id);
    //  if(!$ct->context_id) {
      //  continue;
    //  }
      $key = $ct->context_id;

      if(!isset($context_template_assoc[$key])) {
        $context_template_assoc[$key] = array();
      }
      $context_template_assoc[$key][] = $ct;

    }
    return $context_template_assoc;
  }

function get_category_template_assoc  ($type_id = '') {
  $ci = & get_instance();
  $ci->load->model('message_templates');
  $category_templates = $ci->message_templates->list_records('name', 'asc', '', array('category', 'name', 'id'), $type_id);

  $category_template_assoc = array();

  foreach ($category_templates as $ct) {
    $key = !$ct->category ? "General" : ucwords($ct->category);

    if(!isset($category_template_assoc[$key])) {
      $category_template_assoc[$key] = array();
    }
    $category_template_assoc[$key][] = $ct;

  }
  return $category_template_assoc;
}

function get_is_twilio_template ($content) {
  return str_contains($content, 'HX');
}

/*
function get_message_template_vehicle_make_label_assoc () {
  $ci = & get_instance();
  $ci->load->model('message_templates');
  return array (
    Message_templates::VEHICLE_MAKE_ANY => "Any",
    Message_templates::VEHICLE_MAKE_MERCEDES => "Mercedes",
    Message_templates::VEHICLE_MAKE_DAF => "DAF",
    Message_templates::VEHICLE_MAKE_MAN => "MAN",
    Message_templates::VEHICLE_MAKE_SCANIA => "Scania",
    Message_templates::VEHICLE_MAKE_VOLVO => "Volvo",
    Message_templates::VEHICLE_MAKE_IVECO => "IVECO",
    Message_templates::VEHICLE_MAKE_RENAULT => "Renault",
  );
}

function get_message_template_vehicle_make_label ($vehicle_make_id) {
  $ci = & get_instance();
  $ci->load->model('message_templates');

  $assoc = get_message_template_vehicle_make_label_assoc();

  return isset($assoc[$vehicle_make_id]) ? $assoc[$vehicle_make_id] : 'Any';


}
*/


function get_message_template_context_label_assoc () {
  $ci = & get_instance();
  $ci->load->model('message_templates');
  return array (
    Message_templates::CONTEXT_TYPE_ANY => "General",
    Message_templates::CONTEXT_VEHICLE_SPECIFIC => "Vehicle Specific",
    Message_templates::CONTEXT_ECU => "ECU",
    Message_templates::CONTEXT_TRANSMISSION => "Transmission",
    Message_templates::CONTEXT_ICL_MULTIMEDIA => "ICL / Multimedia",
    Message_templates::CONTEXT_ADBLUE => "Adblue",
  );
}

function get_message_template_context_label ($context_id) {
  $ci = & get_instance();
  $ci->load->model('message_templates');

  $assoc = get_message_template_context_label_assoc();

  return isset($assoc[$context_id]) ? $assoc[$context_id] : 'Any';

}

function get_call_plus_template_type_label($call_plus_type_id) {
  $ci = & get_instance();
  $ci->load->model('message_templates');
  $call_plus_type_label = "";
  if($call_plus_type_id == Message_templates::CALL_PLUS_TYPE_NONE) {
    $call_plus_type_label = "Neither";
  }
  else if($call_plus_type_id == Message_templates::CALL_PLUS_TYPE_EMAIL) {
    $call_plus_type_label = "Email";
  }
  else if($call_plus_type_id == Message_templates::CALL_PLUS_TYPE_REVIEW) {
    $call_plus_type_label = "Review";
  }
  else if($call_plus_type_id == Message_templates::CALL_PLUS_TYPE_REPAIR) {
    $call_plus_type_label = "Repair";
  }
  else if($call_plus_type_id == Message_templates::CALL_PLUS_TYPE_WARRANTY) {
    $call_plus_type_label = "Warranty";
  }
  return $call_plus_type_label;

}
