<?php
/*
 * Created on January 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var priority_rules = "<?= $this->config->item('email_flow_template_priority_rules'); ?>";

  var message_template_id_rules = "<?= $this->config->item('email_flow_template_message_template_id_rules'); ?>";


</script>



<div class="modal fade  edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Email Flow Template </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="priority" class="col-md-4 col-lg-3 col-form-label">Priority: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="priority" id="priority" class="form-control"  value="<?=set_value('priority', $email_flow_template ? $email_flow_template->priority : '')?>"

                  onblur="crm.util.validate_input(this, 'priority', null,{current_priority: $j('input#current_priority').val(), email_flow_id: $j('input#email_flow_id').val()})"

              />
              <?=info_box("info_priority", 'Must be unique.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_priority", form_error('priority')) ?>
              <div class="clearfix"></div>
            </div>
          </div>

          <div class="row mb-3">
            <label for="message_template_id" class="col-md-4 col-lg-3 col-form-label">Message Template: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <select  name="message_template_id" id= "message_template_id"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

                 <?php if(!$selected_message_template_id): ?>
                   <option selected disabled value=""  >Message Template</option>
                 <?php endif; ?>
                  <?php foreach (array_keys($context_template_assoc) as $context_id): ?>
                     <optgroup  label="<?=get_message_template_context_label($context_id)?>">
                       <?php foreach ($context_template_assoc[$context_id] as $message_template): ?>
                            <option  value="<?=$message_template->id?>" <?=$selected_message_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?> (Vehicle:<?=get_vehicle_make_label($message_template->vehicle_make_id)?>)</option>
                      <?php endforeach; ?>

                     </optgroup>
                  <?php endforeach; ?>



              </select>
              <?=info_box("info_message_template_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_message_template_id", form_error('message_template_id')) ?>
              <div class="clearfix"></div>
            </div>
          </div>




        </div>


        <div class="modal-footer">
          <input type="hidden"  name="current_priority" id="current_priority" value="<?=$email_flow_template ? $email_flow_template->priority : ''?>" />
          <input type="hidden"  name="email_flow_id" id="email_flow_id" value="<?=$email_flow_id?>" />


          <input type="button" name="update"  data-email_flow_id="<?=$email_flow_id?>"  data-email_flow_template_id="<?=!is_null($email_flow_template) ? $email_flow_template->id : ''?>" value="Save" class="btn btn-primary update_email_flow_template_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
