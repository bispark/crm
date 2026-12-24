
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('body').on('mouseleave','#searched_enquiry', function(event) {
    $j('#searched_enquiry').css('width', '100%');
    //  $j("#searched_enquiry").hide();

  });
  $j('body').on('mouseenter','#searched_enquiry', function(event) {
    $j('#searched_enquiry').css('width', '50rem');
    //$j("#searched_enquiry").show();

  });



$j('body').on('click','.clear_search_btn', function(event) {
  $j('#address_list').html('');
  $j("#search_text").val('');
  $j(".search_enquiry_btn").show();
  $j(".clear_search_btn").hide();
});

$j('body').on('click','.search_enquiry_btn', function(event) {

  var term = $j("#search_text").val();
  if(!term) {
    //crm.util.alert_error('Input a search term.');
    return false;
  }

  var url = BASE_URL+"ajax_enquiry/search_enquiry/";
  crm.util.ajax_exec('main',  url, {term:term},
      function(message) {

          $j('#address_list').html(message);
          $j(".search_enquiry_btn").hide();
          $j(".clear_search_btn").show();

      }
  );

});

  $j('body').on('change','#searched_enquiry', function(event) {
    var enquiry_json = $j('#searched_enquiry').val();
    if(!enquiry_json) {
      crm.util.alert_error('Select enquiry.');
      return false;
    }
    //console.log(enquiry_json);
    var o = JSON.parse(enquiry_json);
    if(o.company) {
      $j("#enquiry_company").val(o.company ? o.company : '');
    }
    if(o.phone) {
      $j("#enquiry_phone").val(o.phone ? o.phone : '');
    }
    if(o.contact_name) {
      $j("#enquiry_contact_name").val(o.contact_name ? o.contact_name : '');
    }
    if(o.email) {
      $j("#enquiry_email").val(o.email ? o.email : '');
    }


  });


  });
  </script>
