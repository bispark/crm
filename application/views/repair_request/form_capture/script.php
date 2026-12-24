
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {
  //init_next_button ();

  $j('body').on('click', '#accept_t_and_c', function(event) {
  //  init_next_button();

   set_accept_t_and_c_acceptance();
  });

  $j('body').on('click', 'button#submit_online', function(event) {
    event.preventDefault();
    validate_reg_data_capture();
  });



  $j('body').on('click', '.verify_t_c_acceptance', function(event) {
    if(!$j('#accept_t_and_c').is(':checked')) {
      crm.util.alert_error("Please accept T&Cs and Privacy Policy to continue.");
      event.preventDefault();
    }

  });



});


function set_accept_t_and_c_acceptance() {
  var is_t_and_c_accepted = $j('#accept_t_and_c').is(':checked');
  var uid =  $j('#accept_t_and_c').data('repair_request_uid');


  if(!uid) {
    crm.util.alert_error('Sorry, something failed, invalid form identifier.');
    return;
  }

  var update_url = BASE_URL+"ajax_repair_request/set_t_and_c_acceptance/";
  crm.util.ajax_exec('main',  update_url, {uid:uid, is_t_and_c_accepted: is_t_and_c_accepted},
      function(message) {
      }
  );
}


/*
function init_next_button() {
  var should_enable = $j('#accept_t_and_c').is(':checked');
  $j('.submit_btn').prop('disabled', !should_enable);
}
*/
function validate_file_upload () {
  if($j('#repair_form_in_parcel').is(':checked')) {
    return true;
  }
  if ($j('#completed_offline_form').get(0).files.length === 0) {
    crm.util.alert_error('Please upload the form PDF. Alternatively, if you have already included the repair form in the parcel, please select the option - Repair Form in the parcel. ');
    return false;
  }


  return true;
}

/*
function validate_reg_data_capture() {
  var reg_number = $j('#reg_number').val();
  var chassis_number = $j('#chassis_number').val();

  if(!reg_number && !chassis_number) {
    return confirm('A Reg or Chassis number helps us to diagnose your unit. Please ensure you provide one of them, if possible. Are you sure you want to submit?');
  }
  return  true;
} */


function validate_reg_data_capture() {
  var f_submit = function () {
  //  $j("#repair_request_form_online").trigger('submit');
    $j('#repair_request_form_online')[0].submit();
  }
  var reg_number = $j('#reg_number').val();
  var chassis_number = $j('#chassis_number').val();
  if(reg_number || chassis_number) {
    f_submit();
    return;
  }

  const modal = new bootstrap.Modal(document.getElementById('confirm_modal'));
  modal.show();
  document.getElementById('confirm_button').addEventListener('click', () => {
      f_submit();
      modal.hide();
  });
  document.getElementById('cancel_button').addEventListener('click', () => {
      modal.hide();
  });
}


</script>
