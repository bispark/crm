
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {


  var  im_incoming_timer = setInterval(im_check_incoming_message_from_user_or_group, <?=$this->config->item('im_alert_interval_seconds')*1000?>);
  if(!im_incoming_timer) {
    console.log("Something failed, could not setup incoming message monitor from user");
  }

  $j("body").on("change", "#redirect_im_alert", function (e) {
      var update_url = BASE_URL+"ajax_im/toggle_redirect_alert/";
      crm.util.ajax_exec('main',  update_url, {},
          function(redirect_im_alert) {
            $j("input#redirect_im_alert").val(redirect_im_alert);
          });
      event.preventDefault();
    });

  $j('body').on('click', '.im-delete-btn', function(event) {

    var id = $j(this).data('id');
    if(!id) {
      crm.util.alert_error('invalid identifier');
      return;
    }
    var update_url = BASE_URL+"ajax_im/delete/";
    crm.util.ajax_exec('main',  update_url, {id:id},
        function(message) {
          $j("#im_outgoing_message_id_"+id).hide();
          //window.location.href =CURRENT_URL;

        }
    );
    event.preventDefault();
  });

  $j('body').on('click', '.im-hide-btn', function(event) {

    var id = $j(this).data('id');
    if(!id) {
      crm.util.alert_error('invalid identifier');
      return;
    }
    var update_url = BASE_URL+"ajax_im/hide/";
    crm.util.ajax_exec('main',  update_url, {id:id},
        function(message) {
          $j("#im_incoming_message_id_"+id).hide();
          //window.location.href =CURRENT_URL;

        }
    );
    event.preventDefault();
  });

  $j('body').on('click', '#send_message_btn',function(event) {
    var content = $j("input#content_fld").val();
    if(!content) {
      return;
    }
    im_send_message('', content);
    $j("input#content_fld").val('');
    event.preventDefault();
  });

  $j('body').on('click', '#thumbs_up_btn',function(event) {
    var content = "[[thumbs-up]]";
    im_send_message('', content);
    event.preventDefault();
  });
  $j('body').on('click', '.emoji-item',function(event) {
    var content = $j(this).data('emoji');
    im_send_message('', content);
    event.preventDefault();
  });

  $j('body').on('keyup', '#content_fld', function(event) {

    if (event.keyCode === 13) {
      event.preventDefault();
      $j('#send_message_btn').click();
    }
  });


  $j('body').on('click', '#file_upload_btn',function(event) {
    $j("#files_to_upload").click();
    event.preventDefault();
  });
  document.getElementById('files_to_upload').onclick = function() {
    this.value = null; // Clear the value before opening the file dialog
  };


$j('body').on('change', '#files_to_upload',function(event) {
  var selected_files = this.files;
 var file_names = [];
  if (selected_files.length > 0) {
    for (var i = 0; i < selected_files.length; i++) {
        var file = selected_files[i];
        file_names.push(file.name);
    }

    im_set_progress_bar(true, file_names);
    im_send_message(selected_files, '');
  } else {
    console.log('No file selected.');
    im_set_progress_bar(false);
  }
  event.preventDefault();
});

im_init_reply_action();
im_scroll_user_list();
im_scroll_message_list();


});

function im_check_incoming_message_from_user_or_group() {
  var selected_user_id = $j("input#selected_user_id").val();
  var selected_group_id = $j("input#selected_group_id").val();

  if(!selected_user_id && !selected_group_id) {
    console.log('No active user or group selected');
    return;
  }
  var formData = new FormData();
  formData.append('selected_user_id', selected_user_id);
  formData.append('selected_group_id', selected_group_id);

  var url = BASE_URL+"ajax_im/check_incoming_message_from_user_or_group";

  var ajax = new XMLHttpRequest();

  ajax.addEventListener("error", function (evt) {
    console.log("im_check_incoming_message_from_user_or_group: An error occurred while transferring the file.");
  });
  ajax.addEventListener("abort", function (evt) {
    console.log("im_check_incoming_message_from_user_or_group: The transfer has been canceled by the user.");
  });
  ajax.addEventListener("load", function (evt) {
    //console.log("im_check_incoming_message_from_user: The transfer is complete. " );
    im_process_incoming_message(ajax);
  });




  ajax.open('POST', url);
  ajax.send(formData);
}



function im_process_incoming_message(ajax) {
  var parser = new DOMParser();
  var xmlDoc = parser.parseFromString(ajax.responseText, 'text/xml');
  var status = crm.util.get_tag_value(xmlDoc, 'status');
  var message = crm.util.get_tag_value(xmlDoc, 'message');
  var message2 = crm.util.get_tag_value(xmlDoc, 'message2');
 //console.log("im_check_incoming_message_from_user_or_group " + message);
 //console.log(message2);

  if(status == 'ok') {
    if(message) {
      $j("#messages_block_end").before(message);
      im_scroll_message_list();
    }

    if(message2) {
    //  console.log(message2);
      var o = JSON.parse(message2);
      var read_status_blocks = o.read_status_blocks;
      for (var i in o.read_status_blocks) {
        if(!o.read_status_blocks[i].internal_message_id) {
            continue;
        }
        var im_id  = o.read_status_blocks[i].internal_message_id;
        var status_block = o.read_status_blocks[i].read_status_block;
        var elem_id = "im_outgoing_message_read_block_"+im_id;
        $j("#"+elem_id).html(status_block);
      //  console.log(status_block);

      }
      var list_updates = o.list_updates;
      for (var i in list_updates.user_list) {
        var user = list_updates.user_list[i];
        if(!user.id) {
          continue;
        }
        var elem_id ="user_unread_count_"+user.id;
        if(user.unread_count <= 0) {
          $j("#"+elem_id).hide();
        }
        else {
          $j("#"+elem_id).html(user.unread_count);
          $j("#"+elem_id).show();
        }

        elem_id ="user_latest_im_ts_formatted_"+user.id;
        $j("#"+elem_id).html(user.latest_im_ts_formatted);

        elem_id ="user_message_brief_"+user.id;
        $j("#"+elem_id).html(user.message_brief);
      }
      for (var i in list_updates.group_list) {
        var group = list_updates.group_list[i];
        if(!group.id) {
          continue;
        }
        var elem_id ="group_unread_count_"+group.id;
        if(group.unread_count <= 0) {
          $j("#"+elem_id).hide();
        }
        else {
          $j("#"+elem_id).html(group.unread_count);
          $j("#"+elem_id).show();
        }

        elem_id ="group_latest_im_ts_formatted_"+group.id;
        $j("#"+elem_id).html(group.latest_im_ts_formatted);

        elem_id ="group_message_brief_"+group.id;
        $j("#"+elem_id).html(group.message_brief);
      }
    }
  }
  else if(status == 'error' && message) {
    console.log('im_process_incoming_message: something failed: '+ message);
  }

}




function im_send_message( selected_files, content) {
  var selected_user_id = $j("input#selected_user_id").val();
  var selected_group_id = $j("input#selected_group_id").val();
  if(!selected_user_id && !selected_group_id) {
    crm.util.alert_error('No active user or group selected');
    return;
  }
  var reply_to_message_id = $j("input#reply_to_message_id").val();
  im_hide_reply_message_block();



  var formData = new FormData();
  if(selected_files) {
    for (var i in selected_files) {
      formData.append('files[]', selected_files[i]);
    }

  }
  if(content) {
    formData.append('content', content);
  }


  formData.append('selected_user_id', selected_user_id);
  formData.append('selected_group_id', selected_group_id);
  formData.append('reply_to_message_id', reply_to_message_id);



  var url = BASE_URL+"ajax_im/add/";

  var ajax = new XMLHttpRequest();

  ajax.upload.addEventListener('progress', function (evt) {
    const percent = (evt.loaded / evt.total) * 100;
    document.getElementById('progress_bar').value = Math.round(percent);
  }, false);

  ajax.addEventListener("error", function (evt) {
    console.log("im_send_message: An error occurred while transferring the file.");
  });
  ajax.addEventListener("abort", function (evt) {
    console.log("im_send_message: The transfer has been canceled by the user.");
  });
  ajax.addEventListener("load", function (evt) {
    //console.log("im_send_message: The transfer is complete. " );
    process_message_out_response(ajax);
  });


  ajax.open('POST', url);
  ajax.send(formData);
}



function process_message_out_response(ajax) {
  setTimeout (function () {
    im_set_progress_bar(false);
  }, 2000);

  var parser = new DOMParser();
  var xmlDoc = parser.parseFromString(ajax.responseText, 'text/xml');

  var status = crm.util.get_tag_value(xmlDoc, 'status');
  var message = crm.util.get_tag_value(xmlDoc, 'message');
  if(status == 'ok') {
    $j("#messages_block_end").before(message);
  }
  else if(status == 'error' && message) {
    $j("#messages_block_end").before(message);
  }

  im_scroll_message_list();

}

function im_set_progress_bar(show, file_names) {

  if(show) {
    if(file_names) {
      $j("#file_name").html(file_names.join(', '));
    }
    $j("#progress_bar").show();
    $j("#upload_status_block").show();
  }
  else {
    $j("#progress_bar").hide();
    $j("#upload_status_block").hide();
    $j("#file_name").html('');
  }

}


function im_scroll_user_list () {
  const parentDiv = document.getElementById('im_users');
  const elems = document.getElementsByClassName('im-active-chat');
  const targetElem = (elems.length > 0) ? elems[0]: null;

  // Calculate the target scroll position
  const targetScrollPosition = targetElem.offsetTop-50;

  // Set the scrollTop of the parent div
  parentDiv.scrollTop = targetScrollPosition;
}

function im_scroll_message_list () {
   const window_width = window.innerWidth;
   if(window_width >= 576) {
     const parentDiv = document.getElementById('im_messages');
     const targetElem = document.getElementById('messages_block_end');


     // Calculate the target scroll position
     const targetScrollPosition = targetElem.offsetTop-50;

     // Set the scrollTop of the parent div
     parentDiv.scrollTop = targetScrollPosition;



   } else {
     const targetElement = document.getElementById('messages_block_end');
     if (targetElement) {
       targetElement.scrollIntoView({
         behavior: 'smooth', // for a smooth animated scroll
         block: 'end' // or 'center', 'end', 'nearest' for vertical alignment
       });
     }

   }

}





function im_init_reply_action() {
  $j('body').on('click', '#reply_to_message_block_close_btn', function(event) {
    im_hide_reply_message_block();
  });


  $j('body').on('click', '.im-reply-btn', function(event) {
    var id = $j(this).data('id');
    if(!id) {
      crm.util.alert_error('invalid identifier');
      return;
    }
    var update_url = BASE_URL+"ajax_im/get_reply_to_message_block/";
    crm.util.ajax_exec('main',  update_url, {id:id},
        function(cont) {
          cont = cont.trim();
          $j("#reply_to_message_block").html(cont);
          $j("input#reply_to_message_id").val(cont ? id : '');
          im_scroll_message_list();
        });




    event.preventDefault();
  });
}
function im_hide_reply_message_block() {
  //clear reply_to_message_id
  $j("input#reply_to_message_id").val('');
  $j("#reply_to_message_block").html('');
}



</script>
