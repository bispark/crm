
<?php $prefix = isset($id_prefix) ? $id_prefix."_" : ""; ?>
<?php $input_prefix = isset($input_prefix) ? $input_prefix."_" : ""; ?>
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('body').on('mouseleave','#<?=$prefix?>searched_address', function(event) {
    $j('#<?=$prefix?>searched_address').css('width', '100%');
    //  $j("#searched_address").hide();

  });
  $j('body').on('mouseenter','#<?=$prefix?>searched_address', function(event) {
    $j('#<?=$prefix?>searched_address').css('width', '50rem');
    //$j("#searched_address").show();

  });

  $j('body').on('click','#<?=$prefix?>clear_address_search_btn', function(event) {
    //IMP - required to avoid auto submit of forms
      event.preventDefault();
      $j('#<?=$prefix?>address_list').html('');
      $j("#<?=$prefix?>search_text").val('');

      $j("#<?=$prefix?>clear_address_search_btn").hide();
  });

$j('body').on('click','.<?=$prefix?>search_address_btn', function(event) {
  //IMP - required to avoid auto submit of forms
  event.preventDefault();
  var term = $j("#<?=$prefix?>search_text").val();

  if(!term) {
    crm.util.alert_error('Input a search term.');
    return false;
  }

  var url = BASE_URL+"ajax_address_search/search_address/";
  crm.util.ajax_exec('main',  url, {term:term, id_prefix:'<?=isset($id_prefix) ? $id_prefix : ""?>'},
      function(message) {
          $j("#<?=$prefix?>clear_address_search_btn").show();
          $j('#<?=$prefix?>address_list').html(message);

      }
  );

});

  $j('body').on('change','#<?=$prefix?>searched_address', function(event) {
    var address_id = $j('#<?=$prefix?>searched_address').val();
    if(!address_id) {
      crm.util.alert_error('Select address.');
      return false;
    }



    var url = BASE_URL+"ajax_address_search/get_address_details/";

    crm.util.ajax_exec('main',  url, {address_id:address_id},
        function(message) {
            //console.log(message);
            var o = JSON.parse(message);

            var address_lines = [];
            if(o.SubBuilding) {
              address_lines.push(o.SubBuilding);
            }
            if(o.BuildingNumber) {
              address_lines.push(o.BuildingNumber);
            }
            if(o.BuildingName) {
              address_lines.push(o.BuildingName);
            }
            if(o.SecondaryStreet) {
              address_lines.push(o.SecondaryStreet);
            }
            if(o.Street) {
              address_lines.push(o.Street);
            }



            $j("#<?=$input_prefix?>company").val(o.Company ? o.Company : '').change();
            $j("#<?=$input_prefix?>address1").val(address_lines.join(", ")).change();
            $j("#<?=$input_prefix?>city").val(o.City ? o.City : '').change();
            $j("#<?=$input_prefix?>postcode").val(o.PostalCode ? o.PostalCode : '').change();
            $j("#<?=$input_prefix?>state").val(o.ProvinceName ? o.ProvinceName : '').change();
            $j("#<?=$input_prefix?>country").val(o.CountryIso2 ? o.CountryIso2 : '').change();




        }
    );
  });






  });
  </script>
