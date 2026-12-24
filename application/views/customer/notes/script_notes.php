
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



  $j('.delete_note_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click', '.delete_note_btn', function(event) {
      var id = $j(this).attr("data-note_id");
      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"ajax_note/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });



    $j('.edit_note_btn').off('click');
    $j('body').on('click','.edit_note_btn', function(event) {
      var customer_id = $j(this).attr("data-customer_id");
      var id = $j(this).attr("data-note_id");

      var edit_url = BASE_URL+"ajax_note/edit/"+customer_id+"/"+id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });




    $j('.update_note_dlg_btn').off('click');
    $j('body').on('click','.update_note_dlg_btn',function(event) {
      var customer_id = $j(this).attr("data-customer_id");
      var id = $j(this).attr("data-note_id");

/*

      if(id) {
        var callback_completed_checked = $j("#callback_completed").is(':checked');

        var callback_result_text = $j("#callback_result_text").val().trim();
        var callback_result_checked =  $j("#callback_result").is(':checked');

        var welcome_call_result_text =  $j("#welcome_call_result_text").val().trim();
        var welcome_call_result_checked =  $j("#welcome_call_result").is(':checked');


        var lapsed_call_result_text =  $j("#lapsed_call_result_text").val().trim();
        var lapsed_call_result_checked =  $j("#lapsed_call_result").is(':checked');

        var marketing_call_result_text =  $j("#marketing_call_result_text").val().trim();
        var marketing_call_result_checked =  $j("#marketing_call_result").is(':checked');

        var cloudtalk_call_result_text =  $j("#cloudtalk_call_result_text").val().trim();
        var cloudtalk_call_result_checked =  $j("#cloudtalk_call_result").is(':checked');

        var result_text_checked = callback_result_checked || welcome_call_result_checked || lapsed_call_result_checked || marketing_call_result_checked || cloudtalk_call_result_checked;
        var result_text_inputted = callback_result_text || welcome_call_result_text || lapsed_call_result_text || marketing_call_result_text || cloudtalk_call_result_text;


        if(callback_completed_checked && !result_text_checked && !result_text_inputted) {


            if(confirm ('Call back result is required when a call back is complete. Would you like to provide call back result text?')) {
              $j('#callback_result').prop('checked', true);
               $j(".callback_result_text_row").show();
              return;
            }
        }

      }
*/

      var update_url = BASE_URL+"ajax_note/edit/"+customer_id+"/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

});

/*
function init_confirm_update(f_submit) {


  const modal = new bootstrap.Modal(document.getElementById('confirm_update_modal'));
  if (typeof modal === "undefined" || modal === null) {
    return;
  }


  modal.show();
  document.getElementById('confirm_button').addEventListener('click', () => {
      f_submit();
      modal.hide();
  });
  document.getElementById('cancel_button').addEventListener('click', () => {
      modal.hide();
  });

}
*/

</script>
