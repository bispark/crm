
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  init_individual_entity_selection();
  init_select_all();


  $j('body').on('click','#delete_selected_vq_ids_btn', function(event) {

    var update_url = BASE_URL+"ajax_vq_lead/delete_selected/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
    crm.util.ajax_exec('main',  update_url, {key:CBX_VALUE_KEY},
        function(message) {

          window.location.href =CURRENT_URL;

        }
    );

  }

  event.preventDefault();
  });




  $j('.crm_cbx').off('click');
  $j('body').on('click','.crm_cbx',function(event) {
    var vq_lead_id = $j(this).attr('value');



    var update_url = BASE_URL+"ajax_vq_lead/toggle_potential/";
    crm.util.ajax_exec('main',  update_url, {vq_lead_id:vq_lead_id},
        function(message) {
          //$j('#is_potential_label_'+vq_lead_id).html(message);
          window.location.href =CURRENT_URL;
        }
    );


  });




    $j('.edit_vq_lead_customer_id_btn').off('click');
    $j('body').on('click','.edit_vq_lead_customer_id_btn', function(event) {
      var vq_lead_id = $j(this).attr("data-vq_lead_id");



      var edit_url = BASE_URL+"ajax_vq_lead/edit_customer/"+vq_lead_id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });

    $j('.update_vq_lead_customer_id_btn').off('click');
    $j('body').on('click','.update_vq_lead_customer_id_btn',function(event) {
      var vq_lead_id = $j(this).attr("data-vq_lead_id");


      var update_url = BASE_URL+"ajax_vq_lead/edit_customer/"+vq_lead_id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });


    $j('.delete_vq_lead_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_vq_lead_btn', function(event) {
        var vq_lead_id = $j(this).attr("data-vq_lead_id");

        if(!vq_lead_id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_vq_lead/delete/";
        if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id:vq_lead_id},
            function(message) {

              window.location.href =CURRENT_URL;

            }
        );

      }

      event.preventDefault();
      });

});


function init_select_all() {
  $j('body').on('click','#select_all', function(event) {

    var is_select_all = this.checked;
    var n_items = $j('.vq-id-cbx').length;
    if(is_select_all) {
      var total_items = 0;
      var entity_ids = [];

      $j('.vq-id-cbx').each(function (index, obj) {
        var entity_id = $j(this).attr('value');
        var key = CBX_VALUE_KEY;


        total_items++;
        if(entity_id && key) {
          if(this.checked === false) {
            entity_ids.push(entity_id);
            $j(this).prop('checked', true);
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
                $j('.vq-id-cbx').each(function (index, obj) {
                  if(this.checked === true) {
                    this.checked = false;
                  }
                });
                $j("#selected_vq_ids_label").html("");
                $j("#delete_selected_vq_ids_btn").hide();

          }
      );
    }
 });

}

function init_individual_entity_selection () {
  $j('body').on('click','.vq-id-cbx', function(event) {
    var entity_id = $j(this).attr('value');
    var key = CBX_VALUE_KEY;



   if(!entity_id || !key) {
     crm.util.alert_error('Something failed, no entity selected.');
   }



    var update_url = BASE_URL+"ajax_automated/toggle_entity_selection/";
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
  var n_selected_vq_ids = 0;
  if(message) {
    var selected_vq_ids = message.split("|");
    n_selected_vq_ids = selected_vq_ids.length;
  }

  //  $j("#selected_vq_ids_label").html(n_selected_vq_ids > 0 ? n_selected_vq_ids+" selected": "");
  if(n_selected_vq_ids > 0) {
    $j("#delete_selected_vq_ids_btn").show();
    $j("#selected_vq_ids_label").html(n_selected_vq_ids+" selected");
  }
  else {
      $j("#delete_selected_vq_ids_btn").hide();
      $j("#selected_vq_ids_label").html("");
  }
}

</script>
