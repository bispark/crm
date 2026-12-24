
<script>



var $j = jQuery.noConflict();
$j(document).ready(function() {


      $j('.edit_callback_note_btn').off('click');
      $j('body').on('click','.edit_callback_note_btn', function(event) {


        var edit_url = BASE_URL+"ajax_dashboard/edit_callback_note/";

        crm.util.close_all_dlgs();


        crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
        event.preventDefault();
      });




      $j('.update_callback_note_btn').off('click');
      $j('body').on('click','.update_callback_note_btn',function(event) {


        var update_url = BASE_URL+"ajax_dashboard/edit_callback_note/";
        crm.util.ajax_update('dlg', 'dlg_form', update_url,
            function() {
              window.location.href =CURRENT_URL;
            }
        );
        event.preventDefault();

      });



});


function show_customer_number_block() {
  var customer_number_block = document.getElementById('callback_note-customer-number-block');
  if(customer_number_block) {
      customer_number_block.style.display = "block";
      var collection = document.getElementsByClassName("callback_note-customer-details");

      for (var i = 0; i < collection.length; i++) {
        collection[i].style.display = "none";
      }

  }
}
function show_lead_info_block() {
  var customer_number_block = document.getElementById('callback_note-customer-number-block');
  if(customer_number_block) {
      customer_number_block.style.display = "none";
      var collection = document.getElementsByClassName("callback_note-customer-details");

      for (var i = 0; i < collection.length; i++) {
        collection[i].style.display = "block";
      }

  }
}

function display_input_capture_block (do_show, message_type) {

  var input_capture_block =  document.getElementById('reg-input-capture-block');
  if(do_show) {
    input_capture_block.style.display = "flex";


  }
  else {
    input_capture_block.style.display = "none";
  }

  var email_template_col =  document.getElementById('email-template-col');
  var mms_template_col =  document.getElementById('mms-template-col');
  var whatsapp_template_col =  document.getElementById('whatsapp-template-col');



  if(message_type && message_type == 'mms') {
    email_template_col.style.display = "none";
    mms_template_col.style.display = "block";
    whats_template_col.style.display = "none";

  }
  else if(message_type && message_type == 'whatsapp') {
    email_template_col.style.display = "none";
      mms_template_col.style.display = "none";
    whats_template_col.style.display = "block";

  }
  else {
    email_template_col.style.display = "block";
    mms_template_col.style.display = "none";
    whats_template_col.style.display = "none";

  }


}

function click_reg_followup_btn() {
  $j('.reg_followup').click();
}
</script>
