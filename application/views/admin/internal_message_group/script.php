
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {



    $j('body').on('click', '.internal_message_group_delete_btn', function(event) {
      var id = $j(this).data('id');


      if(!id) {
        crm.util.alert_error('invalid identifier');
        return;
      }
      var update_url = BASE_URL+"admin/ajax_internal_message_group/delete/";
    if(confirm ('Are you sure you want to proceed with this action?')) {
      crm.util.ajax_exec('main',  update_url, {id:id},
          function(message) {
            window.location.href =CURRENT_URL;
          }
      );

    }

    event.preventDefault();
    });



    $j('body').on('click','.edit_internal_message_group_btn', function(event) {
      var id = $j(this).data('id');



      var edit_url = BASE_URL+"admin/ajax_internal_message_group/edit/"+id;


      crm.util.close_all_dlgs();

      crm.util.ajax_update('dlg', 'dlg_form', edit_url, null, true);
      event.preventDefault();
    });







    $j('body').on('click','.update_internal_message_group_dlg_btn',function(event) {
      var id = $j(this).data('id');


      var update_url = BASE_URL+"admin/ajax_internal_message_group/edit/"+id;
      crm.util.ajax_update('dlg', 'dlg_form', update_url,
          function() {
            window.location.href =CURRENT_URL;
          }
      );
      event.preventDefault();
    });

    ///////////

    $j('body').on('click','.user-id-cbx', function(event) {
      var user_id = $j(this).attr('value');



      var update_url = BASE_URL+"admin/ajax_internal_message_group/toggle_user_selection/";
      crm.util.ajax_exec('main',  update_url, {user_id:user_id},
          function(message) {
            $j("input[name='selected_user_ids']").val(message);
          }
      );


    //  event.preventDefault();
    });

    //////////




    $j('body').on('click','.next-page-link', function(event) {

      var page = $j(this).data('page');
      var next_page = page*1 + 1;

      var url = BASE_URL+"admin/ajax_internal_message_group/get_users_table/"+next_page;


      crm.util.ajax_exec('users_table_block',  url, {},
          function(message) {
            $j("#users_table_block").html(message);
          }
      );

      event.preventDefault();
    });
    $j('body').on('click','.prev-page-link', function(event) {

      var page = $j(this).data('page');
      var prev_page = page*1 - 1;

      var url = BASE_URL+"admin/ajax_internal_message_group/get_users_table/"+prev_page;

      crm.util.ajax_exec('user_table_block',  url, {},
          function(message) {
            $j("#users_table_block").html(message);
          }
      );

      event.preventDefault();
    });


});

function internal_message_group_cancel() {
  var update_url = BASE_URL+"admin/ajax_internal_message_group/cancel_edit";
  crm.util.ajax_exec('main',  update_url, {},
  function(message) {
  }
);
}
</script>
