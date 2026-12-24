
<script>
function get_selected_text () {
  var range = document.createRange();
  range.selectNode(document.getElementById('vehicle_data'));
  window.getSelection().removeAllRanges();
  window.getSelection().addRange(range);

  const selectedO = window.getSelection();
  const selectedText = selectedO.toString();

  window.getSelection().removeAllRanges();
  return selectedText;
}


var $j = jQuery.noConflict();
$j(document).ready(function() {


    $j('.copy_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click','.copy_btn', function(event) {
      navigator.clipboard.writeText(get_selected_text());
      event.preventDefault();
    });

    $j('.copy_vin_btn').off('click'); //not required as this one comes with page refresh
    $j('body').on('click','.copy_vin_btn', function(event) {
      var vin = $j("#full_vin").find('span.text-muted').html();
      navigator.clipboard.writeText(vin);
      event.preventDefault();
    });




      $j('body').on('click','.send_btn', function(event) {
        var content = get_selected_text();
        var update_url = BASE_URL+"ajax_vehicle_data/send_data/";

        crm.util.ajax_exec('main',  update_url, {content:content},
            function(message) {
              if(message) {
                alert(message);
              }
            }
        );


        event.preventDefault();
      });

      ////

      $j('.reg_followup').off('click');
      $j('body').on('click','.reg_followup',function(event) {
      //var followup_option = $j("input[name=followup_option]:checked").val();
        var update_url = BASE_URL+"ajax_vehicle_data/reg_followup/";

        crm.util.block_div('dlg');
        crm.util.ajax_update('dlg', 'dlg_form', update_url,
            function() {
              crm.util.unblock_div('dlg');

              //clear
              $j('.form-control').val('');
              var unique_email = '<?=get_user_id()?>-'+Math.floor(Date.now() / 1000)+'@cvelectronics.local';
              $j("#enquiry_email").val(unique_email);
              $j("#reg_followup_info").show();
            }
        );
        event.preventDefault();
      });



});


function show_customer_number_block() {
  var customer_number_block = document.getElementById('reg-followup-customer-number-block');
  if(customer_number_block) {
      customer_number_block.style.display = "block";
      var collection = document.getElementsByClassName("reg-followup-customer-details");

      for (var i = 0; i < collection.length; i++) {
        collection[i].style.display = "none";
      }

  }
}
function show_lead_info_block() {
  var customer_number_block = document.getElementById('reg-followup-customer-number-block');
  if(customer_number_block) {
      customer_number_block.style.display = "none";
      var collection = document.getElementsByClassName("reg-followup-customer-details");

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
    whatsapp_template_col.style.display = "none";

  }
  else if(message_type && message_type == 'whatsapp') {
    email_template_col.style.display = "none";
      mms_template_col.style.display = "none";
    whatsapp_template_col.style.display = "block";

  }
  else if(message_type && message_type == 'email') {
    email_template_col.style.display = "block";
    mms_template_col.style.display = "none";
    whatsapp_template_col.style.display = "none";

  }


}

function click_reg_followup_btn() {
  $j('.reg_followup').click();
}
</script>
