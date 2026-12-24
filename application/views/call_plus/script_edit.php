
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  init_call_type_buttons();
  init_call_summary_expand_collapse();

  /////////
  $j('body').on('click','#select_all_fleets', function(event) {
    var is_select_all = this.checked;
    $j('.vehicle_types').each(function (index, obj) {
      this.checked = is_select_all;
    });

  });

  $j('body').on('click','#select_all_caller_details', function(event) {
    var is_select_all = this.checked;
    $j('.caller_details').prop("checked", is_select_all);
  });
  //////////

  <?php if(isset($disabled) && $disabled == 'disabled'): ?>
    $j("#call_plus_form :input").prop("disabled", true);

  <?php endif; ?>

  <?php if(isset($action_items_disabled) && $action_items_disabled == 'disabled'): ?>
    $j("#action_item_card :input").prop("disabled", true);
    $j("#vehicle_data_card :input").prop("disabled", true);
    //$j("#btnradio_type_enquiry_24v").prop("disabled", true);
  <?php endif; ?>


  <?php
  $multiple_select_fields = array_column($fleets, 'name');
  $multiple_select_fields[] = "customer_type";
  $multiple_select_fields[] = "lead";
  $multiple_select_fields[] = "account_type";
  foreach ($multiple_select_fields as $select_attribute_name):
    //$select_attribute_name = $fleet['name'];
    ?>
    $j('#<?=$select_attribute_name?>').multiselect({
        nonSelectedText: 'Select',
        disableIfEmpty: true
      //  nSelectedText: ''
    });
  <?php endforeach; ?>



});

function show_repair_action_item_block() {
  $j(".warranty_action_item_block").hide();
  $j(".repair_action_item_block").show();
}
function show_warranty_action_item_block() {
  $j(".warranty_action_item_block").show();
  //$j(".repair_action_item_block").hide();
  $j(".repair_action_item_block").show();
}
function init_call_type_buttons () {
  if($j("#btnradio_type_collection_repair").is(":checked")) {
    show_repair_action_item_block();
  }
  if($j("#btnradio_type_collection_warranty").is(":checked")) {
    show_warranty_action_item_block();
  }
  $j('body').on('click','#btnradio_type_collection_repair', function(event) {
      clear_callback_note();
      show_repair_action_item_block();
  });

  $j('body').on('click','#btnradio_type_collection_warranty', function(event) {
    clear_callback_note();
    show_warranty_action_item_block();
  });
  <?php /*
  $j('body').on('click','#btnradio_type_customer_drop_off', function(event) {
    //  clear_callback_note();
  });
  $j('body').on('click','#btnradio_type_enquiry_12v', function(event) {
    //  clear_callback_note();
  });
  $j('body').on('click','#btnradio_type_current_job', function(event) {
    //  clear_callback_note();
  });
  $j('body').on('click','#btnradio_type_previous_job', function(event) {
    //  clear_callback_note();
  });
  $j('body').on('click','#btnradio_type_missed_opportunity', function(event) {
    //  clear_callback_note();
  });
  $j('body').on('click','#btnradio_type_chasing_credit', function(event) {
    //  clear_callback_note();
  });
  $j('body').on('click','#btnradio_type_other', function(event) {
      //clear_callback_note();
  });
  $j('body').on('click','#btnradio_type_enquiry_24v', function(event) {

    $j("#note").val("<?=$call_summary_note_text?>");
    set_field_modified('is_callback_done');
  });
  */ ?>

  $j('body').on('click','#btnradio_type_enquiry_24v', function(event) {
    set_field_modified('is_callback_done');
  });

  $j('body').on('click','.call-type_cbx', function(event) {

     $j("#call_plus_missed_opportunity_block").hide();

      if($j("#btnradio_type_missed_opportunity").is(":checked")) {
       $j("#call_plus_missed_opportunity_block").show();
     }

  });
}
function init_call_summary_expand_collapse () {
  $j('body').on('click','#call_summary_expanded', function(event) {
    $j('#call_summary_expanded').hide();
    $j('#call_summary_collapsed').show();
    $j(".call-summary-content").show();
  });
  $j('body').on('click','#call_summary_collapsed', function(event) {
    $j('#call_summary_expanded').show();
    $j('#call_summary_collapsed').hide();
    $j(".call-summary-content").hide();
  });
}

function set_field_modified (cx_id) {
  //not required
  var cbx = document.getElementById(cx_id);
  if(cbx) {
    cbx.checked = true;
  }
}


function monitor_email_field_change(email) {
  var is_empty = !email || email.trim().length === 0;

  if(!is_empty) {
    $j(".show-if-customer").show();
    $j("#action_item_email").removeClass('hide-action-item');
    $j("#action_item_repair").removeClass('hide-action-item');
    $j("#action_item_warranty").removeClass('hide-action-item');
    $j("#action_item_review_request").removeClass('hide-action-item');
  }
  else {
      $j(".show-if-customer").hide();
      $j("#action_item_email").addClass('hide-action-item');
      $j("#action_item_repair").addClass('hide-action-item');
      $j("#action_item_warranty").addClass('hide-action-item');
      $j("#action_item_review_request").addClass('hide-action-item');
  }
}
</script>
