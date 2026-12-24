
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  init_individual_entity_selection();
  init_select_all();

$j('.crm_cbx').off('click');

$j('body').on('click','.crm_cbx',function(event) {
  var fleet_addition_id = $j(this).attr('value');



  var update_url = BASE_URL+"ajax_fleet_addition/toggle_actioned/";
  crm.util.ajax_exec('main',  update_url, {fleet_addition_id:fleet_addition_id},
      function(message) {

        window.location.href =CURRENT_URL;
      }
  );

  });



});


function init_select_all() {
  $j('body').on('click','#select_all', function(event) {

    var is_select_all = this.checked;
    var n_items = $j('.fleet-addition-id-cbx').length;
    if(is_select_all) {
      var total_items = 0;
      var entity_ids = [];

      $j('.fleet-addition-id-cbx').each(function (index, obj) {
        var str = $j(this).attr('value');
        var arr = str.split("|");
        var key = "";
        var entity_id = "";

        total_items++;


        if(arr) {
          if(arr.length >=1) {
            key = arr[0];
          }
          if(arr.length >=2) {
            entity_id = arr[1];
          }

          if(entity_id && key) {
            if(this.checked === false) {
              entity_ids.push(entity_id);
              $j(this).prop('checked', true);
            }

          }
        }

        if(total_items >= n_items) {

          select_all_entities_cb(entity_ids, CBX_VALUE_KEY);
        }
      });

    }


    else {
      var update_url = BASE_URL+"ajax_automated/unselect_all_entities/";
      crm.util.ajax_exec('main',  update_url, {key:CBX_VALUE_KEY},
          function(message) {
              //window.location.href =CURRENT_URL;
                $j('.fleet-addition-id-cbx').each(function (index, obj) {
                  if(this.checked === true) {
                    this.checked = false;
                  }
                });
                $j("#selected_fleet_addition_ids_label").html("");
                $j("input[name='selected_fleet_addition_ids']").val("");
                $j("#delete_fleet_additions_top").hide();
          }
      );
    }
 });

}

function init_individual_entity_selection () {
  $j('body').on('click','.fleet-addition-id-cbx', function(event) {
    var str = $j(this).attr('value');
    var arr = str.split("|");
    var key = "";
    var entity_id = "";

    if(arr) {
      if(arr.length >=1) {
        key = arr[0];
      }
      if(arr.length >=2) {
        entity_id = arr[1];
      }
    }

   if(!entity_id || !key) {
     crm.util.alert_error('Something failed, no entity selected.');
   }



    var update_url = BASE_URL+"ajax_automated/toggle_entity_selection/";
    //alert("key cust " + key + " = " + customer_id);
    crm.util.ajax_exec('main',  update_url, {entity_id:entity_id, key:key},
        function(message) {
            post_select_cb(message);
        }
    );
  });
}

function select_all_entities_cb(entity_ids, key) {
  var update_url = BASE_URL+"ajax_automated/select_all_entities/";

  crm.util.ajax_exec('main',  update_url, {entity_ids:entity_ids, key:key},
      function(message) {
        post_select_cb(message);
      }
  );
}

function post_select_cb(message) {
  var n_selected_fleet_addition_ids = 0;
  if(message) {
    var selected_fleet_addition_ids = message.split("|");
    n_selected_fleet_addition_ids = selected_fleet_addition_ids.length;
  }

  $j("#selected_fleet_addition_ids_label").html(n_selected_fleet_addition_ids > 0 ? n_selected_fleet_addition_ids+" selected": "");
  $j("input[name='selected_fleet_addition_ids']").val(message);
  if(n_selected_fleet_addition_ids > 0) {
    $j("#delete_fleet_additions_top").show();
  }
  else {
    $j("#delete_fleet_additions_top").hide();
  }
}


function confirm_bulk_delete_action () {

  var selected_fleet_addition_ids = $j("input[name='selected_fleet_addition_ids']").val();
  if(!selected_fleet_addition_ids) {
    crm.util.alert_error('Select fleet additions to be deleted.');
    return false;
  }

  return confirm('Are you sure you want to proceed with this action?');
}
</script>
