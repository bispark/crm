<?php
/*
* Created on June 30, 2025
*
* www.bispark.com
*
*/

function im_get_group_icon ($group_id, $style="") {
  $ci = & get_instance();
  $ci->load->model('internal_message_groups');

  $color_names = array('red', 'darkblue', 'darkgreen', 'brown', 'darkmagenta', 'darkslategray', 'firebrick', 'orangered');
  $limit = count($color_names);
  $group_ids = $ci->internal_message_groups->list_ids($limit);
  $posn = array_search($group_id, $group_ids);

  $color = "black";
  if($posn !== false && $posn < count($color_names)) {
    $color = $color_names[$posn];
  }
  $style .= $style."color:$color;";
  //return '<i style="font-size: 1.7rem; color: red; margin-left: 0.7rem;" class="bi bi-alphabet">A</i>';
  //return '<i style="font-size: 1.7rem; color: red; margin-left: 0.7rem;" class="bi bi-circle-fill">A</i>';
  return   '<i style="'.$style.';" class="bi bi-person-plus"></i>';

}

function im_get_nav_block() {
  $ci = & get_instance();
  $nav_block = $ci->load->view('im/nav_block', array(), true);
  return $nav_block;
}






function im_message_brief ($content) {
  $cont = "";
  if($content) {
    $content =  trim($content);
    if(im_get_is_html_image($content) ) {
      return im_decode_html_image($content);
    }


    if($content == "[[thumbs-up]]") {
      return im_decode($content);
    }
    if(in_array($content, array_values(im_get_emojis()))) {
      return im_decode($content);
    }

    //max emoji length can be 100 chars <i> ... </i>, truncating can break tags.
    $do_truncate = true;
    $html_tags = array('<a', '<i', '<p', '<div', '<img');
    foreach ($html_tags as $html_tag ) {
      if(str_contains($content, $html_tag)) {
        $do_truncate = false;
        break;
      }
    }
    $cont = $content;
    if($do_truncate) {
      $content = strip_tags($content);
      $cont = (strlen($content) > 80) ? substr($content, 0, 80)."..." : $content;
    }

  }
  return $cont;
}

function im_encode_html_image($content) {
  return 'IM_HTML_IMAGE '.$content;
}
function im_get_is_html_image ($content) {
  return $content && str_starts_with($content, 'IM_HTML_IMAGE');
}
function im_decode_html_image ($content) {
   return str_replace('IM_HTML_IMAGE', '', $content);
}

function im_decode($cont) {
  if(im_get_is_html_image($cont) ) {
    return im_decode_html_image($cont);
  }

  $regex = '/\b(?:https?:\/\/|www\.)\S+\b/i';
  preg_match_all($regex, $cont, $matches);

  $replace_strs = array();
  if (!empty($matches[0])) {
    foreach ($matches[0] as $url) {
      $href_url = $url;
      if(str_starts_with(strtolower($url), "www")) {
        $href_url = "https://$url";
      }
      $replace_strs[$url] = '<a style="color: inherit;" href="'.$href_url.'" target="_blank" > '.$url.'</a>';

    }
  }
  if(!empty($replace_strs)) {
    $cont = str_replace(array_keys($replace_strs), array_values($replace_strs), $cont);
  }
  $emojis = im_get_emojis();

  $emoji_icons = array();
  foreach ($emojis as $emoji_name => $value) {
    $emoji_icons[] = '<i title="'.im_get_emoji_title($emoji_name).'" class="bi bi-'.$emoji_name.' im-emoji-icon" ></i>';
  }
  $cont =  str_replace(array_values($emojis), $emoji_icons, $cont);

  return str_replace("[[thumbs-up]]", '<i  class="bi bi-hand-thumbs-up im-emoji-icon"></i>', $cont);
}

function im_get_emoji_title ($key) {
  return str_replace("emoji-", "", $key);
}

function im_get_emojis () {
  return array (
    'emoji-smile' =>'[[emoji-smile]]',
    'emoji-laughing' =>'[[emoji-laughing]]',
    'emoji-smile-upside-down' =>'[[emoji-smile-upside-down]]',
    'emoji-wink' =>'[[emoji-wink]]',
    'emoji-frown' =>'[[emoji-frown]]',
    'emoji-angry' =>'[[emoji-angry]]',
    'emoji-dizzy' =>'[[emoji-dizzy]]',
    'emoji-sunglasses' =>'[[emoji-sunglasses]]',
    'emoji-heart-eyes' =>'[[emoji-heart-eyes]]',
    'emoji-expressionless' =>'[[emoji-expressionless]]',
    //  'hand-thumbs-up' =>'[[hand-thumbs-up]]',

  );

}

function im_get_allowed_attachment_types () {
  return  array("image/png", "image/jpg", "image/jpeg","application/x-tar","application/pdf","text/plain","text/csv","application/vnd.ms-excel","application/vnd.openxmlformats-officedocument.wordprocessingml.document","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","application/msword","application/zip","application/x-zip-compressed");
}

function im_get_allowed_attachment_extensions () {
  $mime_types = im_get_allowed_attachment_types();
  $extn_types = array('xlsx');
  foreach ($mime_types as $mime_type) {
    $arr = @explode("/",  $mime_type);
    if(count($arr) > 1) {
      $type_str = $arr[1];
      if(str_contains($type_str, "excel") || str_contains($type_str, "sheet")) {
        $type_str = "excel";
      }
      else if(str_contains($type_str, "word") ) {
        $type_str = "docx";
      }
      $extn_types[] = $arr[1];
    }
  }
  return $extn_types;
}




function im_get_file_name_from_original($original_file_names_array, $id, $index) {
  if(empty($original_file_names_array)) {
    return '';
  }
  if(!isset($original_file_names_array[$index]) || !$original_file_names_array[$index]) {
    return '';
  }

  $words = @explode(".", $original_file_names_array[$index]);
  $extn = end($words);
  return "$id-$index.$extn";
}

function im_get_date_time_formatted($ts) {
  return utc_to_london_formatted_hi($ts)."    |    ".utc_to_london_formatted_day_name_or_dmy($ts);
}
function im_get_attachment_icon($encoded_file_name) {
  if($encoded_file_name) {
    $file_path = get_im_attachment_path($encoded_file_name);
    if ($file_path && file_exists($file_path)) {
      //$mime_type = mime_content_type($file_path);
      $file_path = strtolower($file_path);
      if(preg_match('(png|jpeg|jpg)', $file_path) === 1)   {
        return '<img src="'.get_im_image_url($encoded_file_name).'" /><br>';
      }

      if(preg_match('(pdf)', $file_path) === 1)   {
        return '<i class="bi bi-file-earmark-pdf"></i>';
      }
      if(preg_match('(plain)', $file_path) === 1)   {
        return '<i class="bi bi-file-earmark-text"></i>';
      }
      if(preg_match('(csv)', $file_path) === 1)   {
        return '<i class="bi bi-file-earmark-spreadsheet"></i>';
      }
      if(preg_match('(x-tar|zip)', $file_path) === 1)   {
        return '<i class="bi bi-file-zip"></i>';
      }
      if(preg_match('(excel|sheet)', $file_path) === 1)   {
        return '<i class="bi bi-file-spreadsheet"></i>';
      }
      if(preg_match('(document|msword)', $file_path) === 1)   {
        return '<i class="bi bi-file-word"></i>';
      }
      return '<i class="bi bi-paperclip"></i>';
    }
  }


  return false;
}

//$selected_user_id is to_user_id in non-group cases

function im_get_can_download_file($from_user_id, $selected_user_id, $to_group_id="") {
  $ci = & get_instance();
  $ci->load->model("internal_message_groups");


  if($to_group_id) {
    if(!$ci->internal_message_groups->get_is_user_in_group(get_user_id(), $to_group_id)) {
      return false;
    }
    return true; //user is in group, hence return TRUE;
  }
  return ($from_user_id == get_user_id() || $selected_user_id == get_user_id());
}

function im_setup_user_menu_attributes($for_user_id, $user) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');

  $user->im_type = "user";
  $user->latest_im = $ci->internal_messages->get_latest_message_between_users($for_user_id, $user->id);
  if($user->latest_im) {
    if($user->latest_im->original_file_names) {
      $user->latest_im->original_file_names = im_message_brief(str_replace(",",", ", $user->latest_im->original_file_names));
    }

    $user->latest_im->content = im_message_brief($user->latest_im->content);
  }
  $user->unread_count = $ci->internal_messages->count_unread_user_messages($for_user_id, $user->id);

  return $user;
}

function im_setup_group_menu_attributes($for_user_id, $group) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');

  $group->im_type = "group";
  $group->latest_im = $ci->internal_messages->get_latest_message_from_group($group->id);
  if($group->latest_im) {
    if($group->latest_im->original_file_names) {
      $group->latest_im->original_file_names = im_message_brief(str_replace(",",", ", $group->latest_im->original_file_names));
    }

    $group->latest_im->content = im_message_brief($group->latest_im->content);
  }

  $group->unread_count = im_count_unread_group_mesages($for_user_id, array($group->id));

  return $group;
}

function im_get_user_and_group_list_dropdown () {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('internal_message_groups');

  $for_user_id = get_user_id();
  //$exclude_emails = array($ci->config->item('pseudo_mailchimp_account_email'));

  //$users = $ci->users->list_active_im_users($for_user_id, $exclude_emails);
  //30.09.2026
  $users = im_get_allowed_im_users($for_user_id);

  foreach ($users as $user) {
    $user = im_setup_user_menu_attributes($for_user_id, $user);
  }
  $groups = $ci->internal_message_groups->list_active_im_groups($for_user_id);
  foreach ($groups as $group) {
    $group = im_setup_group_menu_attributes($for_user_id, $group);
  }

  $users_and_groups =  array_merge($users, $groups);
  usort($users_and_groups, function($ug1, $ug2) {
    $ts1 = $ug1->latest_im ?  $ug1->latest_im->sent_ts : 0;
    $ts2 = $ug2->latest_im ?  $ug2->latest_im->sent_ts : 0;

    return $ts1 >= $ts2 ? -1 : 1;
  });

  return $ci->load->view('im/user_and_group_list_dropdown', array('users_and_groups' => $users_and_groups), true);
}

function im_count_unread_group_mesages($for_user_id, $group_ids) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');
  $group_messages_count = empty($group_ids) ? 0 : $ci->internal_messages->count_user_group_messages($for_user_id, $group_ids);
  $read_group_messages_count = empty($group_ids) ? 0 : $ci->internal_messages->count_read_group_messages($for_user_id, $group_ids);
  return ($group_messages_count - $read_group_messages_count);
}
function im_count_unread_all($for_user_id) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');
  $ci->load->model('internal_message_groups');

  $user_unread_count = $ci->internal_messages->count_unread_user_messages($for_user_id);

  $for_group_ids =  $ci->internal_message_groups->get_user_group_ids($for_user_id);
  $group_unread_count = im_count_unread_group_mesages($for_user_id, $for_group_ids);

  return $user_unread_count + $group_unread_count;
}

function im_set_message_read ($message_id, $for_user_id) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');
  $ci->load->model('internal_message_reads');
  if(!$ci->internal_message_reads->get_is_read($message_id, $for_user_id)) {
    $ci->internal_message_reads->create(array('user_id' =>$for_user_id, 'internal_message_id' => $message_id, 'read_ts' =>time()));
  }
}
function im_set_user_messages_read_bulk($for_user_id, $from_user_id="") {
  $ci = & get_instance();
  $ci->load->model('internal_messages');
  $ci->load->model('internal_message_reads');
  $unread_message_ids = $ci->internal_messages->list_unread_user_message_ids($for_user_id, $from_user_id);
  foreach ($unread_message_ids as $unread_message_id) {
    $ci->internal_message_reads->create(array('user_id' => $for_user_id, 'internal_message_id' => $unread_message_id, 'read_ts' =>time()));
  }
}

//todo -performance improvement
function im_set_group_messages_read_bulk($for_group_id, $for_group_user_id) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');
  $ci->load->model('internal_message_reads');
  $message_ids = $ci->internal_messages->list_group_message_ids($for_group_id,  $for_group_user_id);

  foreach ($message_ids as $message_id) {
    if(!$ci->internal_message_reads->get_is_read( $message_id,  $for_group_user_id)) {
      $ci->internal_message_reads->create(array('user_id' => $for_group_user_id, 'internal_message_id' => $message_id, 'read_ts' =>time()));
    }

  }
}

function im_delete_message ($im) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');

  if (!$ci->internal_messages->delete(
    $im->id
  )) {
    throw new Exception("Error while deleting the message");
  }
  if($im->original_file_names) {
    $original_file_names_array = @explode(",", $im->original_file_names);
    for ($i = 0; $i < count($original_file_names_array); $i++) {
      delete_im_attachment($original_file_names_array, $im->id, $i);
    }

  }
}

function im_is_hidden_message($message_id, $for_user_id) {
  $ci = & get_instance();
  $ci->load->model('internal_message_hides');
  return $ci->internal_message_hides->get_is_hidden($message_id, $for_user_id);
}

function im_hide_message($message_id, $for_user_id) {
  $ci = & get_instance();
  $ci->load->model('internal_message_hides');

  if(!im_is_hidden_message($message_id, $for_user_id)) {
    $ret = $ci->internal_message_hides->create(array('internal_message_id' => $message_id, 'user_id' => $for_user_id));
    if(is_null($ret)) {
      throw new Exception ("Error while hiding message, #".$message_id);
    }
  }

}

function im_get_user_and_group_list_updates ($for_user_id, $from_ts) {
  $ci = & get_instance();
  $ci->load->model('internal_messages');
  $ci->load->model('internal_message_reads');

  $ret = array ( 'user_list' => array(), 'group_list' => array());


  //$exclude_emails = array($ci->config->item('pseudo_mailchimp_account_email'));
  //$users = $ci->users->list_active_im_users($for_user_id, $exclude_emails, $from_ts);

  $users = im_get_allowed_im_users($for_user_id, $from_ts);

  foreach ($users as $user) {
    $values = array();
    $values['id'] = $user->id;


    $values['latest_im_ts_formatted'] =  convert_ts_to_time_ago($user->latest_im_ts);
    $im = $ci->internal_messages->get_latest_message_between_users($for_user_id, $user->id);
    $values['message_brief'] = "";
    if($im) {
      $values['message_brief'] = $im->original_file_names ? im_message_brief(str_replace(",",", ", $im->original_file_names)) : '';
      if($im->content) {

        $values['message_brief'] = im_message_brief($im->content);
      }
    }
    $values['unread_count'] = $ci->internal_messages->count_unread_user_messages($for_user_id, $user->id);
    $ret['user_list'][] = $values;
  }

  $groups =  $ci->internal_message_groups->list_active_im_groups($for_user_id, $from_ts);
  foreach ($groups as $group) {
    $values = array();
    $values['id'] = $group->id;

    $values['latest_im_ts_formatted'] =  convert_ts_to_time_ago($group->latest_im_ts);
    $im = $ci->internal_messages->get_latest_message_from_group($group->id);
    $values['message_brief'] = "";
    if($im) {
      $values['message_brief'] = $im->original_file_names ? im_message_brief(str_replace(",",", ", $im->original_file_names)) : '';
      if($im->content) {

        $values['message_brief'] = im_message_brief($im->content);
      }
    }
    $values['unread_count'] = im_count_unread_group_mesages($for_user_id, array($group->id));
    $ret['group_list'][] = $values;
  }

  return $ret;
}

function im_get_allowed_im_users($for_user_id, $from_ts = '') {
  $ci = & get_instance();
  $ci->load->model('users');
  $exclude_emails = array($ci->config->item('pseudo_mailchimp_account_email'));
  $active_im_users = $ci->users->list_active_im_users($for_user_id, $exclude_emails, $from_ts);

  $allowed_im_receiver_ids_str = $ci->users->get_allowed_im_receiver_ids($for_user_id);
  $allowed_receiver_ids_for_user = $allowed_im_receiver_ids_str ?  @explode(",", $allowed_im_receiver_ids_str): array();

  $allowed_users = array();
  foreach ($active_im_users as $active_im_user) {

    if(!empty($allowed_receiver_ids_for_user)) {
      $is_allowed_receiver_for_user = in_array($active_im_user->id, $allowed_receiver_ids_for_user);
      if(!$is_allowed_receiver_for_user) {
        continue;
      }
    }


    //
    $allowed_receiver_ids_for_active_im_user = $active_im_user->allowed_im_receiver_ids ?  @explode(",", $active_im_user->allowed_im_receiver_ids): array();
    if(!empty($allowed_receiver_ids_for_active_im_user)) {
      $is_allowed_receiver_for_active_im_user = in_array($for_user_id, $allowed_receiver_ids_for_active_im_user);
      if(!$is_allowed_receiver_for_active_im_user) {
        continue;
      }
    }

    $allowed_users[] = $active_im_user;
  }

  return $allowed_users;
}

//thanks to https://www.codexworld.com/how-to/convert-timestamp-to-time-ago-format-in-php/
function convert_ts_to_time_ago($ts, $short = true){
  $SECOND = 1;
  $MINUTE = 60 * $SECOND;
  $HOUR = 60 * $MINUTE;
  $DAY = 24 * $HOUR;
  $MONTH = 30 * $DAY;


  $before = time() - $ts;


  if($before < 0){
    return "not yet";
  }

  if($short){
    if($before < 1 * $MINUTE){
      return ($before <5) ? "Just now" : $before . " seconds ago";
    }

    if($before < 2 * $MINUTE){
      return "1 minute ago";
    }

    if($before < 45 * $MINUTE){
      return floor($before / 60) . " minutes ago";
    }

    if($before < 90 * $MINUTE){
      return "1 hour ago";
    }

    if($before < 24 * $HOUR){
      return floor($before / 60 / 60). " hours ago";
    }

    if($before < 48 * $HOUR){
      return "1 day ago";
    }

    if($before < 30 * $DAY){
      return floor($before / 60 / 60 / 24) . " days ago";
    }

    if($before < 12 * $MONTH){
      $months = floor($before / 60 / 60 / 24 / 30);
      return $months <= 1 ? "1 month ago" : $months . " months ago";
    }else{
      $years = floor  ($before / 60 / 60 / 24 / 30 / 12);
      return $years <= 1 ? "1 year ago" : $years." years ago";
    }
  }

  if($before < 1 * $MINUTE){
    return ($before <= 1) ? "just now" : $before . " seconds ago";
  }

  if($before < 2 * $MINUTE){
    return "a minute ago";
  }

  if($before < 45 * $MINUTE){
    return floor($before / 60) . " minutes ago";
  }

  if($before < 90 * $MINUTE){
    return "an hour ago";
  }

  if($before < 24 * $HOUR){
    return (floor($before / 60 / 60) == 1 ? 'about an hour' : floor($before / 60 / 60).' hours'). " ago";
  }

  if($before < 48 * $HOUR){
    return "yesterday";
  }

  if($before < 30 * $DAY){
    return floor($before / 60 / 60 / 24) . " days ago";
  }

  if($before < 12 * $MONTH){
    $months = floor($before / 60 / 60 / 24 / 30);
    return $months <= 1 ? "1 month ago" : $months . " months ago";
  }else{
    $years = floor  ($before / 60 / 60 / 24 / 30 / 12);
    return $years <= 1 ? "1 year ago" : $years." years ago";
  }

  return "$time";
}

function im_post_to_group($group_name, $message) {
  $ci = & get_instance();
  $ci->load->model('internal_message_groups');
  $ci->load->model('internal_messages');

  $group = $ci->internal_message_groups->get_by_name($group_name);
  if(is_null($group)) {
    loge("im_post_to_group: no group by name $group_name exists.");
  }
  $values = array();
  $values['user_id'] = $group->admin_user_id;
  $values['to_group_id'] = $group->id;
  $values['content'] = $message;
  $values['sent_ts'] = time();

  return $ci->internal_messages->create($values);
}
