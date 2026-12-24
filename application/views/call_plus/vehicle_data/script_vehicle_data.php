<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
  $j('.copy_vin_btn').off('click'); //not required as this one comes with page refresh
  $j('body').on('click','.copy_vin_btn', function(event) {
    var vin = $j("#full_vin").find('span.text-muted').html();
    navigator.clipboard.writeText(vin);
    event.preventDefault();
  });
  init_reg_data_search();
  init_reg_data_clear();
});


function _handle_reg_search_response (message) {
  var o = JSON.parse(message);
  if(o) {

    if(o.make_model_year_filter_block) {
      $j("#make_model_year_filter_block").html(o.make_model_year_filter_block);
    }
    if(o.reg_data_block) {
      $j("#reg_data_block").html(o.reg_data_block);
    }
    if(o.action_capture_block) {
      $j("#action_capture_block").html(o.action_capture_block);
    }

  }
}
function init_reg_data_search() {
  $j('body').on('click','.reg_search_btn', function(event) {
    //IMP - required to avoid auto submit of forms
    event.preventDefault();
    var search_text = $j("#reg_followup_search_text").val();
    var make = $j("#reg_followup_filter_make").val();
    var model = $j("#reg_followup_filter_model").val();
    var year = $j("#reg_followup_filter_year").val();

    if(!search_text && !make && !model && !year) {
      crm.util.alert_error('Input a search term - registration number or chassis number.');
      return false;
    }
    var url = BASE_URL+"ajax_call_plus/search_reg_data/";
    crm.util.ajax_exec('main',  url, {search_text:search_text, make:make ? make : '', model:model? model : '', year: year? year : ''},
        function(message) {
          _handle_reg_search_response (message);
        }
    );

  });
}


function init_reg_data_clear() {
  $j('body').on('click','#reg_clear', function(event) {
    //IMP - required to avoid auto submit of forms
    event.preventDefault();

    $j("#reg_followup_search_text").val('');
    var url = BASE_URL+"ajax_call_plus/clear_reg_data/";
    crm.util.ajax_exec('main',  url, {},
        function(message) {
            _handle_reg_search_response (message);
        }
    );

  });
}



function display_input_capture_block (do_show, message_type) {

  var input_capture_block =  document.getElementById('reg-input-capture-block');

 if(input_capture_block) {
   if(do_show) {
     input_capture_block.style.display = "flex";


   }
   else {
     input_capture_block.style.display = "none";
   }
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

function toggle_product_select_options() {
  var cbx = document.getElementById("reg_followup_all_products");
  if (cbx.checked) {
    $j(".popular-product-option").hide();
    $j(".extended-product-option").show();
  } else {
    $j(".popular-product-option").show();
    $j(".extended-product-option").hide();
  }

}
</script>
