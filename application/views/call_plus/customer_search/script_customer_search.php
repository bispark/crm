<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('body').on('mouseleave','#searched_customer', function(event) {
    $j('#searched_customer').css('width', '100%');


  });
  $j('body').on('mouseenter','#searched_customer', function(event) {
    $j('#searched_customer').css('width', '200%');


  });
  $j('body').on('click','#clear_customer_search_btn', function(event) {
    //IMP - required to avoid auto submit of forms
      event.preventDefault();
      $j('#customer_list').html('');
      $j("#customer_search_text").val('');

      $j("#clear_customer_search_btn").hide();
  });

$j('body').on('click','.search_customer_btn', function(event) {
  //IMP - required to avoid auto submit of forms
  event.preventDefault();
  var term = $j("#customer_search_text").val();
  var call_uuid = $j(this).data('call_uuid');


  if(!term) {
    crm.util.alert_error('Input a search term.');
    return false;
  }



  var url = BASE_URL+"ajax_call_plus/search_customer/";
  crm.util.ajax_exec('main',  url, {term:term, call_uuid:call_uuid},
      function(message) {
        //show search clearing button
          $j("#clear_customer_search_btn").show();
          $j('#customer_list').html(message);

      }
  );

});

  $j('body').on('change','#searched_customer', function(event) {
    var customer_id = $j('#searched_customer').val();
    var call_uuid = $j(this).data('call_uuid');
    if(!customer_id) {
      crm.util.alert_error('Select customer.');
      return false;
    }
    if(confirm ('Are you sure you want to proceed with this action?')) {
      var url = BASE_URL+"ajax_call_plus/update_call_plus_form/";
      crm.util.ajax_exec('main',  url, {call_uuid:call_uuid, customer_id},
          function(message) {
            window.location.href =CURRENT_URL;

          }
      );

    }
  });






  });
  </script>
