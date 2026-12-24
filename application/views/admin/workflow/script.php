<script>


var $j = jQuery.noConflict();
$j(document).ready(function() {
  init_summary_expand_collpase();
  init_engineers_list_expand_collpase();

  $j('.refresh-order').off('click');
  $j('body').on('click','.refresh-all-open-jobs',function(event) {

    var update_url = BASE_URL+"admin/ajax_workflow/refresh_all_open_orders/";
    crm.util.ajax_exec('main',  update_url, {},
        function(message) {
          alert (message);
          //  window.location.href =CURRENT_URL;
        }
      );
  });

  $j('.pause_resume_btn').off('click');
  $j('body').on('click','.pause_resume_btn',function(event) {
    var action_name = $j(this).data('action_name');
    var order_id = $j(this).data('order_id');

    var update_url = BASE_URL+"admin/ajax_workflow/pause_resume_job/";
    crm.util.ajax_exec('main',  update_url, {'action_name': action_name, 'order_id': order_id},
        function(message) {
          if(message) {
            alert (message);
            return;
          }

            window.location.href =CURRENT_URL;
        }
      );
  });



});

function assign_job_location(order_id, job_location) {
    var update_url = BASE_URL+"admin/ajax_workflow/set_job_location/";
    crm.util.ajax_exec('main',  update_url, {order_id:order_id, job_location:job_location},
        function(message) {



        }
    );

}

function expand_note_text(note_id) {
  var brief_text_elem = document.getElementById(note_id+"_brief_text");
  brief_text_elem.style.display = 'none';

  var full_text_elem = document.getElementById(note_id+"_full_text");
  full_text_elem.style.display = 'block';
  toggle_expanded_note_id(note_id);
}
function collapse_note_text(note_id) {
  var brief_text_elem = document.getElementById(note_id+"_brief_text");
  brief_text_elem.style.display = 'block';

  var full_text_elem = document.getElementById(note_id+"_full_text");
  full_text_elem.style.display = 'none';
  toggle_expanded_note_id(note_id);
}

function toggle_expanded_note_id(note_id) {
  var update_url = BASE_URL+"admin/ajax_setting/toggle_expanded_note_id/";
  crm.util.ajax_exec('main',  update_url, {note_id: note_id},
      function(message) {
        //console.log("+++++ "+ message);
      }
    );
}

function init_summary_expand_collpase() {

  $j('body').on('click','#collapse_summary_button', function(event) {
    $j("#right_summary_block").hide();
    $j("#left_jobs_block").removeClass('col-lg-9');
    $j("#left_jobs_block").addClass('col-lg-12');
    $j("#collapse_summary_button").hide();
    $j("#expand_summary_button").show();
    set_is_summary_block_collapsed(<?=VALUE_YES?>);
  });

  $j('body').on('click','#expand_summary_button', function(event) {
    $j("#right_summary_block").show();
    $j("#left_jobs_block").removeClass('col-lg-12');
    $j("#left_jobs_block").addClass('col-lg-9');

    $j("#collapse_summary_button").show();
    $j("#expand_summary_button").hide();
    set_is_summary_block_collapsed(<?=VALUE_NO?>);
  });

}

function set_is_summary_block_collapsed(yn) {
  var update_url = BASE_URL+"admin/ajax_workflow/set_is_summary_block_collapsed/";
    crm.util.ajax_exec('main',  update_url, {is_summary_block_collapsed:yn},
        function(message) {
          //alert(message)
        }
    );
}

function init_engineers_list_expand_collpase() {

  $j('body').on('click','#collapse_engineers_list_button', function(event) {
    $j("#engineers_list_block").hide();

    $j("#collapse_engineers_list_button").hide();
    $j("#expand_engineers_list_button").show();
    set_is_engineers_list_block_collapsed(<?=VALUE_YES?>);
  });

  $j('body').on('click','#expand_engineers_list_button', function(event) {
    $j("#engineers_list_block").show();


    $j("#collapse_engineers_list_button").show();
    $j("#expand_engineers_list_button").hide();
    set_is_engineers_list_block_collapsed(<?=VALUE_NO?>);
  });


  function set_is_engineers_list_block_collapsed(yn) {
    var update_url = BASE_URL+"admin/ajax_workflow/set_is_engineers_list_block_collapsed/";
      crm.util.ajax_exec('main',  update_url, {is_engineers_list_block_collapsed:yn},
          function(message) {
            //alert(message)
          }
      );
  }

}


</script>
