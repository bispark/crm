<script>
var MODAL_REFRESH_TYPE = "close_on_update";
var UPDATE_SINGLE_CATALOG_REQUEST_CALLBACK = function () {
  var cbx = document.getElementById('is_catalog_request_done');
  if(cbx) {
    cbx.checked = true;
  }
};
</script>

<style>
.hide-action-item {
  display: none!important;
}
</style>

<?php
$show_repair_action_item_block = false;
$show_warranty_action_item_block = false;
if($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR ) {
  $show_repair_action_item_block = true;
}
else {
  $show_warranty_action_item_block = true;
  $show_repair_action_item_block = true;
}

?>
<div class="card info-card revenue-card shadow" id="action_item_card">
  <div class="card-body"  >
    <div class=" d-flex  justify-content-between align-items-center">
      <h5 class="card-title text-nowrap" >Action Items </h5>
      <h5 class="card-title text-nowrap"><span >Request Send</span></h5>
    </div>

      <div class="row">
        <p class="crm-field-info-text">Setup emails, messages and cards. Select checkbox to request send.</p>
        <div class="col-lg-12">

         <ul class="list-group">

          <li class="list-group-item d-flex justify-content-between align-items-center">

            <div class="col-md-6 col-lg-2">Card</div>


            <div class="col-md-6 col-lg-6">


              <button type="button" class="btn btn-outline-primary edit_single_catalog_request_btn" data-customer_id="<?=$customer_id?>" data-enquiry_id="<?=$enquiry_id ? get_enquiry_number_formatted($enquiry_id) : ''?>" data-id="">+ New Catalogue Request</button>
              <?php if($next_catalog_flow_template_name): ?>
                <div class="crm-field-info-text mt-2">Suggested Card: <span class="fw-bold"><?=$next_catalog_flow_template_name?> </span></div>
              <?php endif; ?>

            </div>

            <input class="ms-4" type="checkbox" name="is_catalog_request_done" id="is_catalog_request_done"   value="1" <?=set_checkbox('is_catalog_request_done',1, get_is_field_modified($call_plus_form, 'catalog_request', false))?> />
          </li>



            <li class="list-group-item d-flex justify-content-between align-items-center <?=$customer_id ? '': 'hide-action-item'?>" id="action_item_email">

              <div class="col-md-6 col-lg-2" > Email</div>


              <div class="col-md-6 col-lg-6">

                <?php $selected_template_id = $call_plus_form ? $call_plus_form->email_template_id : ''; ?>

                <select name="email_template_id" id= "email_template_id"  class="form-select" aria-label="" onchange="set_field_modified('is_email_template_selected')" >
                  <option  value="0" <?=$selected_template_id == 0 ? "selected" : ""?>>Select</option>
                  <?php foreach ($email_templates as $email_template): ?>
                    <option  value="<?=$email_template->id?>"  <?= set_select("email_template_id", $email_template->id, ($selected_template_id == $email_template->id))?>><?=ucwords_null($email_template->name)?></option>
                    <?php /*
                    <option  value="<?=$email_template->id?>" <?=$selected_template_id == $email_template->id ? "selected" : ""?>><?=ucwords_null($email_template->name)?></option>
                    */ ?>
                  <?php endforeach; ?>


                </select>
                <?=info_box("info_email_template_id", '') ?>
                <div class="clearfix"></div>
                <?=error_box("check_email_template_id", form_error('email_template_id')) ?>
                <div class="clearfix"></div>
              </div>

              <input class="ms-4" type="checkbox" name="is_email_template_selected" id="is_email_template_selected"   value="1" <?=set_checkbox('is_email_template_selected',1, get_is_field_modified($call_plus_form, 'email_template_id', false))?> />
            </li>


          <li   class="list-group-item d-flex justify-content-between align-items-center <?=$customer_id ? '': 'hide-action-item'?>"   id="action_item_repair">


            <div  class="col-md-6 col-lg-2 repair_action_item_block"> Repair</div>

            <div class="col-md-6 col-lg-6 repair_action_item_block">

              <?php $selected_template_id = $call_plus_form ? $call_plus_form->repair_email_template_id : ''; ?>

              <select name="repair_email_template_id" id= "repair_email_template_id"  class="form-select" aria-label="" onchange="set_field_modified('is_repair_template_selected')" >

                <option  value="0" <?=$selected_template_id == 0 ? "selected" : ""?>>Select</option>

                <?php foreach ($repair_email_templates as $email_template): ?>
                  <option  value="<?=$email_template->id?>" <?= set_select("repair_email_template_id", $email_template->id, ($selected_template_id == $email_template->id))?>><?=ucwords_null($email_template->name)?></option>
                <?php endforeach; ?>

              </select>
              <?=info_box("info_repair_email_template_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_repair_email_template_id", form_error('repair_email_template_id')) ?>
              <div class="clearfix"></div>
            </div>

            <input class="ms-4 repair_action_item_block" type="checkbox" name="is_repair_template_selected" id="is_repair_template_selected"   value="1" <?=set_checkbox('is_repair_template_selected',1, get_is_field_modified($call_plus_form, 'repair_email_template_id', false))?> />
          </li>

          <li  class="list-group-item d-flex justify-content-between align-items-center <?=$customer_id ? '': 'hide-action-item'?>"  id="action_item_warranty">


            <div class="col-md-6 col-lg-2 warranty_action_item_block"> Warranty</div>

            <div class="col-md-6 col-lg-6 warranty_action_item_block">

              <?php $selected_template_id = $call_plus_form ? $call_plus_form->warranty_email_template_id : ''; ?>

              <select name="warranty_email_template_id" id= "warranty_email_template_id"  class="form-select" aria-label="" onchange="set_field_modified('is_warranty_template_selected')" >

                <option  value="0" <?=$selected_template_id == 0 ? "selected" : ""?>>Select</option>

                <?php foreach ($warranty_email_templates as $email_template): ?>
                  <option  value="<?=$email_template->id?>" <?= set_select("warranty_email_template_id", $email_template->id, ($selected_template_id == $email_template->id))?>><?=ucwords_null($email_template->name)?></option>
                <?php endforeach; ?>

              </select>
              <?=info_box("info_warranty_email_template_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_warranty_email_template_id", form_error('warranty_email_template_id')) ?>
              <div class="clearfix"></div>
            </div>

            <input class="ms-4 warranty_action_item_block" type="checkbox" name="is_warranty_template_selected" id="is_warranty_template_selected"   value="1" <?=set_checkbox('is_warranty_template_selected',1, get_is_field_modified($call_plus_form, 'warranty_email_template_id', false))?> />
          </li>


          <li class="list-group-item d-flex justify-content-between align-items-center <?=$customer_id ? '': 'hide-action-item'?>" id="action_item_review_request">


            <div class="col-md-6 col-lg-2"> Review Request</div>

            <div class="col-md-6 col-lg-6">

              <?php $selected_template_id = $call_plus_form ? $call_plus_form->review_email_template_id : ''; ?>

              <select name="review_email_template_id" id= "review_email_template_id"  class="form-select" aria-label="" onchange="set_field_modified('is_review_email_template_selected')" >
                <option  value="0" <?=$selected_template_id == 0 ? "selected" : ""?>>Select</option>
                <?php foreach ($reivew_email_templates as $email_template): ?>
                  <option  value="<?=$email_template->id?>" <?= set_select("review_email_template_id", $email_template->id, ($selected_template_id == $email_template->id))?>><?=ucwords_null($email_template->name)?></option>
                  <?php /*
                  <option  value="<?=$email_template->id?>" <?=$selected_template_id == $email_template->id ? "selected" : ""?>><?=ucwords_null($email_template->name)?></option>
                  */ ?>
                <?php endforeach; ?>


              </select>
              <?=info_box("info_review_email_template_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_review_email_template_id", form_error('review_email_template_id')) ?>
              <div class="clearfix"></div>
            </div>

            <input class="ms-4" type="checkbox" name="is_review_email_template_selected" id="is_review_email_template_selected"   value="1" <?=set_checkbox('is_review_email_template_selected',1, get_is_field_modified($call_plus_form, 'review_email_template_id', false))?> />
          </li>


          <li class="list-group-item d-flex justify-content-between align-items-center">


            <div class="col-md-6 col-lg-2">SMS</div>

            <div class="col-md-6 col-lg-6">

              <?php $selected_template_id = $call_plus_form ? $call_plus_form->short_message_template_id : ''; ?>

              <select name="short_message_template_id" id= "short_message_template_id"  class="form-select" aria-label="" onchange="set_field_modified('is_short_message_template_selected')" >
                <option  value="0" <?=$selected_template_id == 0 ? "selected" : ""?>>Select</option>
                <?php foreach ($short_message_templates as $short_message_template): ?>
                  <option  value="<?=$short_message_template->id?>" <?= set_select("short_message_template_id", $short_message_template->id, ($selected_template_id == $short_message_template->id))?>><?=ucwords_null($short_message_template->name)?></option>
                  <?php /*
                  <option  value="<?=$short_message_template->id?>" <?=$selected_template_id == $short_message_template->id ? "selected" : ""?>><?=ucwords_null($short_message_template->name)?></option>
                  */ ?>

                <?php endforeach; ?>


              </select>
              <?=info_box("info_short_message_template_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_short_message_template_id", form_error('short_message_template_id')) ?>
              <div class="clearfix"></div>
            </div>

            <input class="ms-4" type="checkbox" name="is_short_message_template_selected" id="is_short_message_template_selected"   value="1" <?=set_checkbox('is_short_message_template_selected',1, get_is_field_modified($call_plus_form, 'short_message_template_id', false))?> />
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center">


            <div class="col-md-6 col-lg-2">Call Back</div>

            <div class="col-md-6 col-lg-6">



              <label class="form-label" for="notes"></label>

              <?php /*
                <textarea onchange="set_field_modified('is_callback_done')"
                  class="form-control" name= "note" id="note" style="height: 50px" placeholder="Leave a comment here"><?=$call_plus_form ? $call_plus_form->note : '' ?></textarea>
                  */ ?>

                  <?= form_textarea( array(
                    'name' => 'note',
                        'id'          => 'note',
                      'value'       =>	 set_value('note', $call_plus_form ? $call_plus_form->note: ''),
                        'rows'        => '3',
                        'cols'        => '10',
                        'class' => "form-control",
                        'style'=>"height: 50px",
                        'placeholder' => 'Leave a comment here',
                        'onblur'=>"crm.util.validate_input(this, 'comments')",
                        'onchange'=>"set_field_modified('is_callback_done')"
                  ));?>
              <?=info_box("info_note", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_note", form_error('note')) ?>
              <div class="clearfix"></div>
              <?php /*
              <input class="mt-3" type="checkbox" name="is_24v_callback_required" id="is_24v_callback_required"   value="1" <?=set_checkbox('is_24v_callback_required',1, true)?> />
              Call Back Required
              */ ?>

            </div>

            <input class="ms-4" type="checkbox" name="is_callback_done" id="is_callback_done"   value="1" <?=set_checkbox('is_callback_done',1, get_is_field_modified($call_plus_form, 'note', false))?> />
            </li>





        </ul><!-- End Default List group -->
      </div>
    </div>
  </div> <!-- end of card body -->
</div>
