
<script >

var $j = jQuery.noConflict();
$j(document).ready(function() {

    $j('.callback_required').off('click');
    $j('body').on('click','.callback_required',function(event) {

      var id = $j(this).data('id');
      var note_type = $j(this).data('note_type');

      var update_url = BASE_URL+"ajax_dashboard/toggle_callback_required/";

      crm.util.ajax_exec('notes_list_block',  update_url, {id:id, note_type:note_type},
          function(message) {
            $j("#notes_list_block").html(message);
          }
      );

      event.preventDefault();
    });

});
</script>
