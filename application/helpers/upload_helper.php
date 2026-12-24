<?php


/*
 * Created on May 25, 2023
 *
 * www.bispark.com
 *
 */


 function resize_image($w, $h, $src_folder, $src_name, $dest_folder, $thumb_name) {
   $ci = & get_instance();
   $config = array ();
   $config['image_library'] = 'gd2';
   $config['source_image'] = $src_folder . $src_name;
   $config['create_thumb'] = TRUE;
   $config['maintain_ratio'] = TRUE; //FALSE
   $config['width'] = $w;
   $config['height'] = $h;
   $config['thumb_marker'] = '';
   $config['new_image'] = 'tmp_thumb';
   $ci->load->library('image_lib');
   $ci->image_lib->initialize($config);
   if (!file_exists($dest_folder)) {
     mkdir($dest_folder, 0770, true);
   }
   $src_thumb_file = $src_folder . $config['new_image'];
   $dest_thumb_file = $dest_folder . $thumb_name;
   if (file_exists($src_thumb_file)) {
     @ unlink($src_thumb_file);
   }
   if (file_exists($dest_thumb_file)) {
     @ unlink($dest_thumb_file);
   }
   $errors_msg = "";
   if (!$ci->image_lib->resize()) {
     $errors_msg = $ci->image_lib->display_errors();
   }


   rename($src_thumb_file, $dest_thumb_file);



   $ci->image_lib->clear();
   return $errors_msg;
 }

 //27.01.2020
 function get_valid_image_instruction($w='', $h='') {
   $ci = & get_instance();
   $image_types = $ci->config->item('allowed_image_types');
   $min_width = $w ? $w : $ci->config->item('min_image_width');
   $min_height = $h ? $h :  $ci->config->item('min_image_height');
   $max_sz = $ci->config->item('max_image_file_size');

   return "Allowed formats (" . implode(', ', $image_types) . "). Max file size, $max_sz kb. Preferred image dimensions, $min_width px X $min_height px.";
 }
 function get_valid_short_message_attachment_instruction($w='', $h='') {
   $ci = & get_instance();
   $image_types = $ci->config->item('allowed_image_types');
   $min_width = $w ? $w : $ci->config->item('min_image_width');
   $min_height = $h ? $h :  $ci->config->item('min_image_height');
   $max_sz = $ci->config->item('short_message_max_image_file_size');

   return "Allowed " . implode(', ', $image_types) . ", $max_sz kb, $min_width px X $min_height px.";
 }

 function validate_image_upload($input_name) {
   $ci = & get_instance();
   $file_types = $ci->config->item('allowed_image_types');
   $min_width = $ci->config->item('min_image_width');
   $min_height = $ci->config->item('min_image_height');
   $max_sz = $ci->config->item('max_image_file_size');



   $path_info = pathinfo($_FILES[$input_name]['name']);

   $file_extn = $path_info['extension'];
   if (!in_array(strtolower($file_extn), $file_types)) {
     return "invalid file type - $file_extn";
   }

   $file_size = round($_FILES[$input_name]['size'] / 1024, 2);
   if ($file_size > $max_sz) {
     return "File size exceedes maximum allowed file size of $max_sz kb";
   }


   $D = @ getimagesize($_FILES[$input_name]['tmp_name']);
   if(!$D) {
     return "Something failed - not getting image dimensions.";
   }
   if ($D['0'] < $min_width || $D['1'] < $min_height) {
     return "Image dimensions exceede maximum allowed width or height";
   }


   return '';
 }


 function get_profile_image_folder() {
   return UPLOAD_PATH . 'profile' . DIRECTORY_SEPARATOR ;
 }
 function get_product_image_folder() {
   return UPLOAD_PATH . 'products' . DIRECTORY_SEPARATOR ;
 }

 function get_sm_attachment_folder($short_message_id) {
   return UPLOAD_PATH . 'short-messages' . DIRECTORY_SEPARATOR.$short_message_id. DIRECTORY_SEPARATOR;
 }


 function get_im_uploads_folder() {
   return UPLOAD_PATH . 'im' . DIRECTORY_SEPARATOR ;
 }


 function get_email_block_image_folder() {
   return UPLOAD_PATH . 'email_blocks' . DIRECTORY_SEPARATOR ;
 }
 function get_crm_temp_folder() {
   return UPLOAD_PATH . 'tmp' . DIRECTORY_SEPARATOR ;
 }

 function get_profile_image_path($file_name) {
   if ($file_name) {
     $image_file_path = get_profile_image_folder() . $file_name;
     if (file_exists($image_file_path) && is_file($image_file_path)) {
       return $image_file_path;
     }
   }
   return '';
 }
 function get_product_image_path($file_name) {
   if ($file_name) {
     $image_file_path = get_product_image_folder() . $file_name;
     if (file_exists($image_file_path) && is_file($image_file_path)) {
       return $image_file_path;
     }
   }
   return '';
 }

 function get_im_attachment_path($encoded_file_name) {
   if ($encoded_file_name) {
     $file_path = get_im_uploads_folder() . $encoded_file_name;
     if (file_exists($file_path) && is_file($file_path)) {
       return $file_path;
     }
   }
   return '';
 }

 function get_sm_attachment_path($short_message_attachment) {
   if ($short_message_attachment) {
     $attachment_file_path = get_sm_attachment_folder($short_message_attachment->short_message_id) . $short_message_attachment->file_name;
     if (file_exists($attachment_file_path) && is_file($attachment_file_path)) {
       return $attachment_file_path;
     }
   }
   return '';
 }


 function get_email_block_image_path($file_name) {
   if ($file_name) {
     $image_file_path = get_email_block_image_folder() . $file_name;
     if (file_exists($image_file_path) && is_file($image_file_path)) {
       return $image_file_path;
     }
   }
   return '';
 }




 function get_profile_image_url($user_id, $avatar="") {
   if(!$avatar) {
     $ci = & get_instance();
     $ci->load->model('users');
     $avatar = $ci->users->get_avatar ($user_id);
   }

   $avatar_path = get_profile_image_path($avatar);
   if($avatar_path) {
     $extension = pathinfo($avatar_path, PATHINFO_EXTENSION);
     return base_url('auth/avatar/').$user_id.".".$extension;
   }
   //default
   return IMAGE_URL.default_profile_img();
 }
 function get_product_image_url_for_product($product) {

   if(!is_null($product)) {
     $file_name = $product->image;

     $file_name_path = get_product_image_path($file_name);
     if($file_name_path) {
       return base_url('auth/product/').$product->part_number;
     }

   }

   //default
   return IMAGE_URL.default_product_img();
 }

 function get_im_image_url($encoded_file_name) {

     if($encoded_file_name) {
       $file_name_path = get_im_attachment_path($encoded_file_name);
       if($file_name_path) {
         return base_url('auth/im_image/').$encoded_file_name;
       }

     }

   //default
   return IMAGE_URL.default_product_img();
 }

 function get_sm_attachment_url($short_message_attachment) {
    $ci = & get_instance();
   if(!is_null($short_message_attachment)) {

     $file_name_path = get_sm_attachment_path($short_message_attachment);
     if($file_name_path) {
       return get_sm_attachment_url_by_attachment_id($short_message_attachment->id);
     }

   }
   //default
   return IMAGE_URL.default_sm_img();
 }

 function get_sm_attachment_url_by_attachment_id($short_message_attachment_id) {
   $ci = & get_instance();
    return $ci->config->item('crm_base_url').'auth/sm/'.$short_message_attachment_id;
 }



 function get_large_product_image_url_for_product($product) {

   if(!is_null($product)) {
     $file_name = $product->image;

     $file_name_path = get_product_image_path($file_name);
     if($file_name_path) {
       return base_url('auth/product_large/').$product->part_number;
     }

   }

   //default
   return IMAGE_URL.default_product_img();
 }

 function get_email_block_image_url_for_email_block($email_block) {

   if(!is_null($email_block)) {
     $file_name = $email_block->image;

     $file_name_path = get_email_block_image_path($file_name);
     if($file_name_path) {
       return base_url('auth/email_block/').$email_block->name;
     }

   }

   //default
   return IMAGE_URL.default_email_block_img();
 }


 function get_product_image_url($part_number) {
   $ci = & get_instance();
   $ci->load->model('products');
   $file_name = $ci->products->get_image ($part_number);

   $file_name_path = get_product_image_path($file_name);
   if($file_name_path) {
     return base_url('auth/product/').$part_number;
   }
   //default
   return IMAGE_URL.default_product_img();
 }


 function get_email_block_image_url($name) {
   $ci = & get_instance();
   $ci->load->model('email_blocks');
   $file_name = $ci->email_blocks->get_image ($name);

   $file_name_path = get_email_block_image_path($name);
   if($file_name_path) {
     return base_url('auth/email_block/').$name;
   }
   //default
   return IMAGE_URL.default_email_block_img();
 }


 function delete_profile_image($file_name) {
   if ($file_name) {
     $image_file_path = get_profile_image_folder() . $file_name;
     if($image_file_path) {
       @unlink( $image_file_path);
     }

   }
 }


 function delete_im_attachment($original_file_names_array, $id, $index) {
   $ci = & get_instance();

   $encoded_file_name = im_get_file_name_from_original($original_file_names_array, $id, $index);
   if ($encoded_file_name) {
     $file_name_path = get_im_attachment_path($encoded_file_name);
     if($file_name_path) {
       @unlink( $file_name_path);
     }

   }
 }
 function delete_product_image($file_name) {
   if ($file_name) {
     $image_file_path = get_product_image_folder() . $file_name;
     if ($image_file_path) {
       @unlink( $image_file_path);
     }
   }
 }

 function delete_email_block_image($file_name) {
   if ($file_name) {
     $image_file_path = get_email_block_image_folder() . $file_name;
     if ($image_file_path) {
       @unlink( $image_file_path);
     }
   }
 }

 function delete_sm_attachment($short_message_id, $file_name) {
   if ($file_name) {
     $file_path = get_sm_attachment_folder($short_message_id) . $file_name;
     if ($file_path) {
       @unlink( $file_path);
     }
   }
 }



 function reset_my_avatar() {
   $ci = & get_instance();
   $ci->session->set_userdata('my_avatar_url', '');
 }

 function default_profile_img () {
   return "profile-120x120.png";
 }
 function default_product_img () {
   return "product-150x120.png";
 }

 function default_sm_img() {
   return "sm-150x120.png";
 }
 function default_email_block_img () {
   return "email_block-450x450.png";
 }

 function get_has_avatar () {
   $avatar_url = get_my_avatar();
   return strpos(strtolower($avatar_url), default_profile_img() ) == FALSE;
 }

 function get_my_avatar() {
   $ci = & get_instance();

   $avatar_url = $ci->session->userdata('my_avatar_url');
   if(!$avatar_url) {
     $avatar_url = get_profile_image_url(get_user_id());
     $ci->session->set_userdata('my_avatar_url', $avatar_url);
   }
   return $avatar_url;
 }


 /////////
 /*
 function get_repair_request_attachment_folder($order_id) {
   //using absolute path - used for AWS file upload
   return FCPATH . 'uploads/repair_request' . DIRECTORY_SEPARATOR .$order_id.DIRECTORY_SEPARATOR;
 }*/

 function get_core_request_attachment_folder($core_request_id) {
   return UPLOAD_PATH . 'core_request' . DIRECTORY_SEPARATOR .$core_request_id.DIRECTORY_SEPARATOR;
 }

 function get_core_request_attachment_path($core_request_id, $file_name) {
   if ($file_name) {
     $file_path = get_core_request_attachment_folder($core_request_id) . $file_name;
     if (file_exists($file_path) && is_file($file_path)) {
       return $file_path;
     }
   }
   return '';
 }

 function validate_core_request_upload($input_name) {
   $ci = & get_instance();

   $max_sz = $ci->config->item('max_mail_attachment_size');
   $file_types = $ci->config->item('allowed_mail_attachment_types');



   $path_info = pathinfo($_FILES[$input_name]['name']);

   $file_extn = $path_info['extension'];
   if (!in_array(strtolower($file_extn), $file_types)) {
     return "invalid file type - $file_extn";
   }

   $file_size = round($_FILES[$input_name]['size'] / 1024, 2);
   if ($file_size > $max_sz) {
     return "File size exceedes maximum allowed file size of $max_sz kb";
   }

   return '';
 }

 function get_valid_core_attachment_instruction() {
   $ci = & get_instance();

   $max_sz_label = $ci->config->item('mail_attachment_size_label');
   $file_types = $ci->config->item('allowed_mail_attachment_types');


   return "Allowed formats (" . implode(', ', $file_types) . "). Max file size, $max_sz_label.";
 }

 function validate_report_request_form_attachment_upload($file_name, $file_extn, $file_size) {
   $ci = & get_instance();

   $max_sz = $ci->config->item('report_request_max_form_attachment_size');
   $file_types = $ci->config->item('report_request_allowed_form_attachment_extensions');



   if (!in_array(strtolower($file_extn), $file_types)) {
     return "invalid file type - $file_extn";
   }

   $file_size = round($file_size / 1024, 2);
   if ($file_size > $max_sz) {
     return "File size exceedes maximum allowed file size of $max_sz kb";
   }

   return '';
 }
 function report_request_get_valid_form_attachment_instruction() {
   $ci = & get_instance();
   $ci->load->helper('im');

   $extn_types = $ci->config->item('report_request_allowed_form_attachment_extensions');
   $max_sz_label = $ci->config->item('report_request_max_form_attachment_size_label');

   return "Allowed formats (" . implode(', ',   $extn_types) . "). Max. file size, $max_sz_label.";
 }

 function validate_report_request_diagnostics_attachment_upload($file_name, $file_extn, $file_size) {
   $ci = & get_instance();

   $max_sz = $ci->config->item('report_request_max_diagnostics_attachment_size');
   $file_types = $ci->config->item('report_request_allowed_diagnostics_attachment_extensions');



   if (!in_array(strtolower($file_extn), $file_types)) {
     return "invalid file type - $file_extn";
   }

   $file_size = round($file_size / 1024, 2);
   if ($file_size > $max_sz) {
     return "File size exceedes maximum allowed file size of $max_sz kb";
   }

   return '';
 }

 function report_request_get_valid_diagnostics_attachment_instruction() {
   $ci = & get_instance();
   $ci->load->helper('im');

   $extn_types = $ci->config->item('report_request_allowed_diagnostics_attachment_extensions');
   $max_sz_label = $ci->config->item('report_request_max_diagnostics_attachment_size_label');

   return "Allowed formats (" . implode(', ',   $extn_types) . "). Max. file size, $max_sz_label.";
 }



 function validate_im_attachment_upload($file_name, $file_extn, $file_size) {
   $ci = & get_instance();
   $ci->load->helper('im');

   $max_sz = $ci->config->item('im_max_attachment_size');
   $file_types = im_get_allowed_attachment_extensions();


   if (!in_array(strtolower($file_extn), $file_types)) {
     return "invalid file type - $file_extn";
   }

   $file_size = round($file_size / 1024, 2);
   if ($file_size > $max_sz) {
     return "File size exceedes maximum allowed file size of $max_sz kb";
   }

   return '';
 }



 function im_get_valid_attachment_instruction() {
   $ci = & get_instance();
   $ci->load->helper('im');

   $extn_types = im_get_allowed_attachment_extensions();
   $max_sz_label = $ci->config->item('im_max_attachment_size_label');

   return "Allowed formats (" . implode(', ',   $extn_types) . "). Max file size, $max_sz_label.";
 }

/*
 function delete_repair_request_attachment_folder($order_id) {
   $folder_path = get_repair_request_attachment_folder($order_id);
   if ($folder_path) {
     @unlink( $folder_path);
   }
 }*/

 function delete_core_request_attachment($core_request_id, $file_name) {
   if ($file_name) {
     $file_path = get_core_request_attachment_folder($core_request_id) . $file_name;
     if ($file_path) {
       @unlink( $file_path);
     }
   }
 }
 function upload_core_request_attachment( $src_folder, $src_name, $dest_folder, $dest_name) {
   $ci = & get_instance();
   $errors_msg = "";

   if (!file_exists($dest_folder)) {
     mkdir($dest_folder, 0770, true);
   }

   $src_file = $src_folder . $src_name;
   $dest_file = $dest_folder . $dest_name;

   if (file_exists($dest_file)) {
     @ unlink($dest_file);
   }
   rename($src_file, $dest_file);
   return $errors_msg;
 }


///////////

function validate_enquiry_csv_upload($input_name) {
  $ci = & get_instance();

  $max_sz = $ci->config->item('enquiry_import_size');
  $file_types = array('csv');



  $path_info = pathinfo($_FILES[$input_name]['name']);

  $file_extn = $path_info['extension'];

  if (!in_array(strtolower($file_extn), $file_types)) {
    return "invalid file type - $file_extn";
  }

  $file_size = round($_FILES[$input_name]['size'] / 1024, 2);
  if ($file_size > $max_sz) {
    return "File size exceedes maximum allowed file size of $max_sz kb";
  }

  return '';
}

function get_valid_enquiry_csv_instruction() {
  $ci = & get_instance();

  $max_sz_label = $ci->config->item('enquiry_import_size_label');


  return "Allowed formats text/csv. Max file size, $max_sz_label.";

}

////
function validate_leadinfo_csv_upload($input_name) {
  $ci = & get_instance();

  $max_sz = $ci->config->item('leadinfo_import_size');
  $file_types = array('csv');



  $path_info = pathinfo($_FILES[$input_name]['name']);

  $file_extn = $path_info['extension'];

  if (!in_array(strtolower($file_extn), $file_types)) {
    return "invalid file type - $file_extn";
  }

  $file_size = round($_FILES[$input_name]['size'] / 1024, 2);
  if ($file_size > $max_sz) {
    return "File size exceedes maximum allowed file size of $max_sz kb";
  }

  return '';
}



function get_valid_leadinfo_csv_instruction() {
  $ci = & get_instance();

  $max_sz_label = $ci->config->item('leadinfo_import_size_label');


  return "Allowed formats text/csv. Max file size, $max_sz_label.";

}

/////////
function validate_fleet_detail_csv_upload($input_name) {
  $ci = & get_instance();

  $max_sz = $ci->config->item('fleet_detail_import_size');
  $file_types = array('csv');



  $path_info = pathinfo($_FILES[$input_name]['name']);

  $file_extn = $path_info['extension'];

  if (!in_array(strtolower($file_extn), $file_types)) {
    return "invalid file type - $file_extn";
  }

  $file_size = round($_FILES[$input_name]['size'] / 1024, 2);
  if ($file_size > $max_sz) {
    return "File size exceedes maximum allowed file size of $max_sz kb";
  }

  return '';
}

function get_valid_fleet_detail_csv_instruction() {
  $ci = & get_instance();

  $max_sz_label = $ci->config->item('fleet_detail_import_size_label');


  return "Allowed formats text/csv. Max file size, $max_sz_label.";

}

//////////////

function validate_order_file_upload($file_name, $file_extn, $file_size) {
  $ci = & get_instance();




  $max_sz = $ci->config->item('max_order_file_size');
  $file_types = $ci->config->item('order_file_allowed_extensions');


  if (!in_array(strtolower($file_extn), $file_types)) {
    return "$file_name ~ Invalid file type - $file_extn";
  }

  $file_size = round($file_size / 1024, 2);
  if ($file_size > $max_sz) {
    return "$file_name ~ File size exceedes maximum allowed file size of $max_sz kb";
  }

  return '';
}

function get_valid_order_file_instruction() {
  $ci = & get_instance();
  $extn_types = $ci->config->item('order_file_allowed_extensions');
  $max_sz_label = $ci->config->item('order_file_max_size_label');

  return "Allowed formats (" . implode(', ',   $extn_types) . "). Max file size, $max_sz_label.";

}


////////////

function validate_marketing_lead_csv_upload($input_name) {
  $ci = & get_instance();

  $max_sz = $ci->config->item('marketing_lead_import_size');
  $file_types = array('csv');



  $path_info = pathinfo($_FILES[$input_name]['name']);

  $file_extn = $path_info['extension'];

  if (!in_array(strtolower($file_extn), $file_types)) {
    return "invalid file type - $file_extn";
  }

  $file_size = round($_FILES[$input_name]['size'] / 1024, 2);
  if ($file_size > $max_sz) {
    return "File size exceedes maximum allowed file size of $max_sz kb";
  }

  return '';
}


function get_valid_marketing_lead_csv_instruction() {
  $ci = & get_instance();

  $max_sz_label = $ci->config->item('marketing_lead_import_size_label');


  return "Allowed formats text/csv. Max file size, $max_sz_label.";

}

function get_large_file_name($file_name) {
  $file_name_large = "";
  $arr = @explode(".", $file_name);
  if(count($arr) > 1) {
    $file_name_large = $arr[0].'_large.'.$arr[1];
  }
  return $file_name_large;
}

/*
function get_is_image_file($file_path) {
  if ($file_path && file_exists($$file_path)) {
    $mime_type = mime_content_type($file_path);
    return preg_match('(png|jpeg)', $file_path) === 1 ;
  }
  return false;
}*/
