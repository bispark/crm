<script>

var VALUE_YES = <?=VALUE_YES?>;
var VALUE_NO = <?=VALUE_NO?>;

<?php if (get_allow_im_popup() == VALUE_YES): ?>
var  im_check_message_timer = setInterval(im_check_message_alert, <?=$this->config->item('im_alert_interval_seconds')*1000?>);
if(!im_check_message_timer) {
  console.log("Something failed, could not setup message monitoring");
}

<?php endif; ?>

function im_check_message_alert() {


  if ($j.trim($j('#im_alert').html()) !== '') {
    return;
  }


  var url = BASE_URL+"ajax_im/check_message_alert";

  var ajax = new XMLHttpRequest();
  var formData = new FormData();

  ajax.addEventListener("error", function (evt) {
    console.log("im_check_message_alert: An error occurred while transferring the file.");
  });
  ajax.addEventListener("abort", function (evt) {
    console.log("im_check_message_alert: The transfer has been canceled by the user.");
  });
  ajax.addEventListener("load", function (evt) {
  //  console.log("im_check_message_alert: The transfer is complete. " );
    im_process_alert(ajax);
  });


  ajax.open('POST', url);
  ajax.send(formData);
}


function im_process_alert(ajax) {
  var parser = new DOMParser();
  var xmlDoc = parser.parseFromString(ajax.responseText, 'text/xml');
  var status = crm.util.get_tag_value(xmlDoc, 'status');
  var message = crm.util.get_tag_value(xmlDoc, 'message');
  var message2 = crm.util.get_tag_value(xmlDoc, 'message2');


  if(status == 'ok') {
    var sender_user_id = "";
    var sender_group_id = "";

    if(message2) {
      var o = JSON.parse(message2);
      $j(".im-total-unread-count").html(o.total_unread);
      if(o.total_unread > 0) {
        $j(".im-total-unread-count").show();

      }
      else {
        $j(".im-total-unread-count").hide();
      }
      update_fav_icon(o.total_unread);

      sender_user_id = o.from_user_id;
      sender_group_id = o.for_group_id;
    }


      message = message.trim();
    if(message) {

        var current_selected_user_id =  $j("input#selected_user_id").val();
        var current_selected_group_id =  $j("input#selected_group_id").val();

        var redirect_im_alert = parseInt($j("input#redirect_im_alert").val());
        if(redirect_im_alert == VALUE_YES) {

          if(sender_user_id && current_selected_user_id != sender_user_id) {
            window.location.href = BASE_URL+ 'im/index/user/'+ sender_user_id;
          }
          else if(sender_group_id && current_selected_group_id != sender_group_id) {
            window.location.href = BASE_URL+ 'im/index/group/'+ sender_group_id;
          }
        }
        else {
          if( (sender_user_id && (current_selected_user_id != sender_user_id)) || (sender_group_id && (current_selected_group_id != sender_group_id)) ) {
            $j("#im_alert").html(message);
            im_play_alert_sound();
          }


        }



        //console.log("+++++++redirect_im_alert " );
    }


  }
  else if(status == 'error' && message) {
    console.log('im_process_incoming_message: something failed: '+ message);
  }

}



function im_set_message_read (id) {
  var update_url = BASE_URL+"ajax_im/set_message_read/";
  crm.util.ajax_exec('main',  update_url, {id:id},
  function(message) {
    $j("#im_alert").html('');
  }
);
}

function im_set_message_thumbs_up (id) {
  var update_url = BASE_URL+"ajax_im/respond_thumbs_up/";
  crm.util.ajax_exec('main',  update_url, {id:id},
  function(message) {
    $j("#im_alert").html('');
  }
);
}

function im_play_alert_sound() {
  const audio = document.getElementById("alert_sound");
  audio.play().catch(error => {
        console.error("Error playing audio:", error);
      });
}

function update_fav_icon(total_unread) {
  var img = total_unread && total_unread > 0 ? 'favicon-alert.png' : 'favicon.png'
  document.getElementById('favicon').href = IMAGE_URL+img;
}


</script>
