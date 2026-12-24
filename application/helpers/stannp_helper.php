<?php
/*
 * Created on July 12, 2025
 *
 * www.bispark.com
 *
 */




function stannp_list_templates () {
  $ci = & get_instance();

  //$last_ts =  intval($ci->session->user_data('stannp_list_templates_call_ts'));
//  $t_lapsed =  time() - $last_ts;

  $headers = [ 'Accept: application/json'];

  $ws_url = $ci->config->item('stannp_api_url')."templates/list?api_key=".$ci->config->item('stannp_api_key');
  $resp = json_decode( curl($ws_url, $headers));

  if(!$resp) {
    throw new Exception ("stannp_list_templates: Something failed, no results returned.");
  }
  if(isset($resp->error) && $resp->error) {
    throw new Exception ("stannp_list_templates: error, ".$resp->error);
  }

  $ret = array();
  foreach ($resp->data as $template) {
    $ret[] = (object) array('id' => $template->id, 'name' => $template->template_name);

  }
  return $ret;
}

function stannp_refresh_catalog_templates() {
  $ci = & get_instance();
  $ci->load->model('catalog_templates');
  $n = 0;

  $stannp_templates = stannp_list_templates();
  $ci->catalog_templates->truncate();
  foreach ($stannp_templates as $stannp_template) {
    $catalog_template = $ci->catalog_templates->get_by_pk($stannp_template->id);
    if(is_null($catalog_template)) {
      $ci->catalog_templates->create(array('id'=>$stannp_template->id, 'name'=> $stannp_template->name));
      $n++;
    }
    else {
      $ci->catalog_templates->update($stannp_template->id, array('name'=> $stannp_template->name));
    }
  }
  return $n;
}

/*
curl "https://api-eu1.stannp.com/v1/letters/create" \
-u {API_KEY}: \
-d "test=1" \
-d "file=https://www.stannp.com/assets/samples/letter-heading.pdf" \
-d "recipient[title]=Mr" \
-d "recipient[firstname]=John" \
-d "recipient[lastname]=Smith" \
-d "recipient[address1]=123 Sample Street" \
-d "recipient[address2]=Sampleland" \
-d "recipient[town]=Sampletown" \
-d "recipient[postcode]=AB12 3CD" \
-d "recipient[country]=GB" \
-d "tags=used.for.reporting" \
-d "addons=first_class"



*/

function stannp_create_request($catalog_request) {
    $ci = & get_instance();
    $ws_url = $ci->config->item('stannp_api_url')."postcards/create";

    $post_array = array("api_key"=>$ci->config->item('stannp_api_key'));
    if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
      $post_array["test"] = 1;
    }

    $post_array["template"] = $catalog_request->template_id;
    $post_array["recipient[title]"] = $catalog_request->name_prefix;
    $post_array["recipient[firstname]"] = $catalog_request->first_name;
    $post_array["recipient[lastname]"] = $catalog_request->last_name;
    $post_array["recipient[company]"] = $catalog_request->company;
    $post_array["recipient[address1]"] = $catalog_request->address1;
    $post_array["recipient[address2]"] = $catalog_request->address2;
    if($catalog_request->city) {
        $post_array["recipient[town]"] = $catalog_request->city;
    }

    $post_array["recipient[country]"] = $catalog_request->country;
    $post_array["recipient[postcode]"] = $catalog_request->postcode;
    $post_array["tags"] = $catalog_request->internal_reference;

    $post_array["post_unverified"] = "true";
    $post_array["size"] = "A5";
    if($catalog_request->is_first_class == VALUE_YES) {
    //  $post_array["addons"] = "first_class";
      $post_array["addons"] = "FIRST_CLASS";
    }




    $headers = [ 'Accept: application/json'];
    if(ENVIRONMENT == "production") {
      $resp = json_decode( curl($ws_url, $headers, $post_array));

      if(!$resp) {
        $msg = "stannp_create_request: Something failed, no results returned.";
        loge($msg);
        throw new Exception ($msg);
      }
      if(isset($resp->error) && $resp->error) {
        $msg = "stannp_create_request: error, ".$resp->error;
        loge($msg);
        throw new Exception ($msg);
      }
    }

    return true;
}
