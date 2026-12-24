<script>

<?php if (get_allow_cloudtalk_popup() == VALUE_YES): ?>

  var  cloudtalk_timer = setInterval(function(){
     check_cloudtalk_calls();
  }, <?=$this->config->item('cloudtalk_alert_interval_seconds')*1000?>);
  if(!cloudtalk_timer) {
    console.log("Something failed, could not setup call monitoring");
  }
<?php endif; ?>


function check_cloudtalk_calls() {

  var notification_block = `<?=$this->load->view('call_log/cloudtalk_alert', array(), TRUE)?>`;
  var url = BASE_URL+"ajax_call_log/get_cloudtalk_notification";
  crm.util.ajax_exec('none',  url, {}, function (message) {

    var o = JSON.parse(message);
    var customer_link = "";
    var href = "";
    if(o.call_plus_url && o.call_uuid) {
      alert(o.call_plus_url);
      close_cloudtalk_alert(o.call_uuid);
      window.open(o.call_plus_url, "_blank");
    }

    if(o.customer_id) {
      href = BASE_URL + 'customer/details/'+o.customer_id;
      var customer_link = '<a href="'+href+ '"><i  class="ms-4 bi bi-arrow-up-right-square"> </i></a>';
    }
    notification_block = notification_block.replace("[[customer_link]]", customer_link);
    if(o.call_uuid) {
        notification_block = notification_block.replace("[[call_uuid]]", o.call_uuid);
    }
    if(o.phone) {
    //  notification_block = notification_block.replace("[[phone]]", o.phone);
      var strs = [o.phone];
      if(o.company) {
        strs.push(o.company);
      }
      /*if(o.contact_name) {
        strs.push(o.contact_name);
      }*/

      if(o.first_name) {
        var contact_name = o.first_name + " " + (o.last_name ? o.last_name: "");
        strs.push(contact_name);
      }

      var caller_details = strs.join(' | ');
      if(href) {
        caller_details = '<a href="'+href+ '">'+caller_details+'</a>';
      }
      notification_block = notification_block.replace("[[caller_details]]", caller_details);
    }
    else {
      notification_block = "";
    }


  //  console.log("check_cloudtalk_calls " + JSON.stringify(o));
    $j("#cloudtalk_alert").html(notification_block);
  });
}

function close_cloudtalk_alert (call_uuid) {
  var update_url = BASE_URL+"ajax_call_log/close_cloudtalk_notification/";
  crm.util.ajax_exec('main',  update_url, {call_uuid:call_uuid},
  function(message) {
    $j("#cloudtalk_alert").html('');
  }
);
}


</script>
