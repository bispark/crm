
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  init_individual_entity_selection();
  init_select_all();

/*
  /////////////////
  $j('body').on('click','#select_all', function(event) {
    var is_select_all = this.checked;
    if(is_select_all) {
      $j('.leadinfo-id-cbx').each(function (index, obj) {
        var trigger_click =  (is_select_all && this.checked === false) || (!is_select_all && this.checked === true)
        if (trigger_click) {
            $j(this).trigger('click');
        }
      });

    }
    else {
      var update_url = BASE_URL+"ajax_automated/unselect_all_entities/";
      crm.util.ajax_exec('main',  update_url, {key:CBX_VALUE_KEY},
          function(message) {
              //window.location.href =CURRENT_URL;
                $j('.leadinfo-id-cbx').each(function (index, obj) {
                  if(this.checked === true) {
                    this.checked = false;
                  }
                });
                $j("#selected_leadinfo_ids_label").html("");
                $j("#delete_selected_leadinfo_ids_btn").hide();

          }
      );
    }
 });
 */


/*
  $j('body').on('click','.leadinfo-id-cbx',function(event) {
    var leadinfo_id = $j(this).attr('value');

    if(!leadinfo_id ) {
      crm.util.alert_error('Something failed, no lead selected.');
    }



    var update_url = BASE_URL+"ajax_automated/toggle_entity_selection/";
    crm.util.ajax_exec('main',  update_url, {entity_id:leadinfo_id, key:CBX_VALUE_KEY},
        function(message) {

          var n_selected_leadinfo_ids = 0;
          if(message) {
            var selected_leadinfo_ids = message.split("|");
            n_selected_leadinfo_ids = selected_leadinfo_ids.length;
          }

        //  $j("#selected_leadinfo_ids_label").html(n_selected_leadinfo_ids > 0 ? n_selected_leadinfo_ids+" selected": "");
          if(n_selected_leadinfo_ids > 0) {
            $j("#delete_selected_leadinfo_ids_btn").show();
            $j("#selected_leadinfo_ids_label").html(n_selected_leadinfo_ids+" selected");
          }
          else {
              $j("#delete_selected_leadinfo_ids_btn").hide();
              $j("#selected_leadinfo_ids_label").html("");
          }
        }
    );


  });
  */


  $j('body').on('click','#delete_selected_leadinfo_ids_btn', function(event) {

    var update_url = BASE_URL+"ajax_leadinfo/delete_selected/";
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
    var leadinfo_id = $j(this).attr('value');



    var update_url = BASE_URL+"ajax_leadinfo/toggle_potential/";
    crm.util.ajax_exec('main',  update_url, {leadinfo_id:leadinfo_id},
        function(message) {
          //$j('#is_potential_label_'+leadinfo_id).html(message);
          window.location.href =CURRENT_URL;
        }
    );


  });




    $j('.edit_leadinfo_customer_id_btn').off('click');
    $j('body').on('click','.edit_leadinfo_customer_id_btn', function(event) {
      var leadinfo_id = $j(this).attr("data-leadinfo_id");



      var edit_url = BASE_URL+"ajax_leadinfo/edit_customer/"+leadinfo_id;

      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });

    $j('.update_leadinfo_customer_id_btn').off('click');
    $j('body').on('click','.update_leadinfo_customer_id_btn',function(event) {
      var leadinfo_id = $j(this).attr("data-leadinfo_id");


      var update_url = BASE_URL+"ajax_leadinfo/edit_customer/"+leadinfo_id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });


    $j('.delete_leadinfo_btn').off('click'); //not required as this one comes with page refresh
      $j('body').on('click','.delete_leadinfo_btn', function(event) {
        var leadinfo_id = $j(this).attr("data-leadinfo_id");

        if(!leadinfo_id) {
          crm.util.alert_error('invalid identifier');
          return;
        }
        var update_url = BASE_URL+"ajax_leadinfo/delete/";
        if(confirm ('Are you sure you want to proceed with this action?')) {
        crm.util.ajax_exec('main',  update_url, {id:leadinfo_id},
            function(message) {

              window.location.href =CURRENT_URL;

            }
        );

      }

      event.preventDefault();
      });




      ///////////////
      $j('.edit_leadinfo_catalog_note_btn').off('click');
      $j('body').on('click','.edit_leadinfo_catalog_note_btn', function(event) {
        var leadinfo_id = $j(this).attr("data-leadinfo_id");



        var edit_url = BASE_URL+"ajax_leadinfo/edit_catalog_note/"+leadinfo_id;

        crm.util.close_all_dlgs();

        crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
        event.preventDefault();
      });

      $j('.update_leadinfo_catalog_note_btn').off('click');
      $j('body').on('click','.update_leadinfo_catalog_note_btn',function(event) {
        var leadinfo_id = $j(this).attr("data-leadinfo_id");


        var update_url = BASE_URL+"ajax_leadinfo/edit_catalog_note/"+leadinfo_id;
        crm.util.ajax_update('dlg', 'dlg_form', update_url,
            function() {
              window.location.href =CURRENT_URL;
            }
        );
        event.preventDefault();
      });



      $j('body').on('change', '#template_name', function (e) {
          //alert( this.value)
          set_catalog_note();
      });
      $j('body').on('change', '#sent_date', function (e) {
          //var ymd = this.value;
          set_catalog_note();
      });

});

function set_catalog_note () {
  var template_name = $j("#template_name").val();


  var ymd = $j("#sent_date").val();
  var parts = ymd.split('-');
  var dmy =  `${parts[2]}/${parts[1]}/${parts[0]}`;

  var catalog_note = '';
  if(template_name) {
    catalog_note += `${template_name} <br>`;
  }
  if(dmy) {
    catalog_note += `${dmy}`;
  }
  console.log(catalog_note);
  $j('#catalog_note').val(catalog_note);
}




function init_select_all() {
  $j('body').on('click','#select_all', function(event) {

    var is_select_all = this.checked;
    var n_items = $j('.leadinfo-id-cbx').length;
    if(is_select_all) {
      var total_items = 0;
      var entity_ids = [];

      $j('.leadinfo-id-cbx').each(function (index, obj) {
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
                $j('.leadinfo-id-cbx').each(function (index, obj) {
                  if(this.checked === true) {
                    this.checked = false;
                  }
                });
                $j("#selected_leadinfo_ids_label").html("");
                $j("#delete_selected_leadinfo_ids_btn").hide();

          }
      );
    }
 });

}

function init_individual_entity_selection () {
  $j('body').on('click','.leadinfo-id-cbx', function(event) {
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
  var n_selected_leadinfo_ids = 0;
  if(message) {
    var selected_leadinfo_ids = message.split("|");
    n_selected_leadinfo_ids = selected_leadinfo_ids.length;
  }

//  $j("#selected_leadinfo_ids_label").html(n_selected_leadinfo_ids > 0 ? n_selected_leadinfo_ids+" selected": "");
  if(n_selected_leadinfo_ids > 0) {
    $j("#delete_selected_leadinfo_ids_btn").show();
    $j("#selected_leadinfo_ids_label").html(n_selected_leadinfo_ids+" selected");
  }
  else {
      $j("#delete_selected_leadinfo_ids_btn").hide();
      $j("#selected_leadinfo_ids_label").html("");
  }
}

</script>
