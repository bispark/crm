<?php
/*
 * Created on July 20, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script>
  var name_rules =  "<?= $edit_action ? $this->config->item('message_template_edit_name_rules') : $this->config->item('message_template_name_rules'); ?>";
	var subject_rules = "<?= $this->config->item('message_template_subject_rules'); ?>";
  var content_rules = "<?= $this->config->item('message_template_content_rules'); ?>";
  var category_rules = "<?= $this->config->item('message_template_category_rules'); ?>";
  var reference_rules = "<?= $this->config->item('message_template_reference_rules'); ?>";

</script>

<?php
  $is_email_type = VALUE_YES;
  $is_mms_type = VALUE_NO;
  $is_whatsapp_type = VALUE_NO;
  if($message_template && $message_template->type_id == MESSAGE_TYPE_MMS) {
    $is_email_type = VALUE_NO;
    $is_mms_type = VALUE_YES;
  }
  else if($message_template && $message_template->type_id == MESSAGE_TYPE_WHATSAPP) {
    $is_email_type = VALUE_NO;
    $is_whatsapp_type = VALUE_YES;
  }

  $is_call_plus_type_none = VALUE_YES;
  $is_call_plus_type_email = VALUE_NO;
  $is_call_plus_type_review = VALUE_NO;
  $is_call_plus_type_repair = VALUE_NO;
  $is_call_plus_type_warranty = VALUE_NO;




  if($message_template && $message_template->call_plus_type_id == Message_templates::CALL_PLUS_TYPE_EMAIL) {
    $is_call_plus_type_email = VALUE_YES;
  }
  else if($message_template && $message_template->call_plus_type_id == Message_templates::CALL_PLUS_TYPE_REVIEW) {
    $is_call_plus_type_review = VALUE_YES;
  }
  else if($message_template && $message_template->call_plus_type_id == Message_templates::CALL_PLUS_TYPE_REPAIR) {
    $is_call_plus_type_repair = VALUE_YES;
  }
  else if($message_template && $message_template->call_plus_type_id == Message_templates::CALL_PLUS_TYPE_WARRANTY) {
    $is_call_plus_type_warranty = VALUE_YES;
  }


 ?>



<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Message Template</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name' , $message_template ? $message_template->name : '')?>"
                onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
              />
              <?=info_box("info_name", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_name", form_error('name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>


          <div class="row mb-3">
            <label for="subject" class="col-md-4 col-lg-3 col-form-label">Subject: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="subject" id="subject" class="form-control"  value="<?=set_value('subject', $message_template ? $message_template->subject : '')?>"
                onblur="crm.util.validate_input(this, 'subject')"
              />
              <?=info_box("info_subject", 'Not applicable for short messages.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_subject", form_error('subject')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">

           <label for="is_completed" class="col-md-4 col-lg-3 col-form-label">Type:</label>
           <div class="col-md-8 col-lg-9">

             <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
               <input type="radio" class="btn-check" name="type_id" value="<?=MESSAGE_TYPE_EMAIL?>" id="btnradio_email" autocomplete="off" <?= $is_email_type == VALUE_YES?  'checked' : ''?>>
               <label class="btn btn-outline-primary" for="btnradio_email">Email</label>


               <input type="radio" class="btn-check" name="type_id"  value="<?=MESSAGE_TYPE_MMS?>" id="btnradio_mms" autocomplete="off" <?= $is_mms_type == VALUE_YES?  'checked' : ''?>>
               <label class="btn btn-outline-primary" for="btnradio_mms">MMS</label>

               <input type="radio" class="btn-check" name="type_id"  value="<?=MESSAGE_TYPE_WHATSAPP?>" id="btnradio_whatsapp" autocomplete="off" <?= $is_whatsapp_type == VALUE_YES?  'checked' : ''?>>
               <label class="btn btn-outline-primary" for="btnradio_whatsapp">WhatsApp</label>

             </div>

               <div class="crm-field-info-text mt-1" id="info_is_completed"><?php /* Select "Yes" to start tracking. */ ?> </div>
             <div class="clearfix"></div>
           </div>

        </div>

         <div class="row mb-3">
           <label for="category" class="col-md-4 col-lg-3 col-form-label">Category: </label>
           <div class="col-md-4 col-lg-3">
             <input type="text" name="category" id="category" class="form-control"  value="<?=set_value('category', $message_template ? $message_template->category : '')?>"
               onblur="crm.util.validate_input(this, 'category')"
             />
             <?=info_box("info_category", $category_info ? $category_info : 'Maximum 32 characters.') ?>
             <div class="clearfix"></div>
             <?=error_box("check_category", form_error('category')) ?>
             <div class="clearfix"></div>
           </div>
        </div>


        <div class="row mb-3">

          <label for="call_plus_type_id" class="col-md-4 col-lg-3 col-form-label">Call Plus Type:</label>
          <div class="col-md-8 col-lg-9">

            <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="call_plus_type_id" value="<?=Message_templates::CALL_PLUS_TYPE_NONE?>" id="btnradio_call_plus_none" autocomplete="off" <?= $is_call_plus_type_none == VALUE_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_call_plus_none"><?=get_call_plus_template_type_label(Message_templates::CALL_PLUS_TYPE_NONE)?></label>


              <input type="radio" class="btn-check" name="call_plus_type_id"  value="<?=Message_templates::CALL_PLUS_TYPE_EMAIL?>" id="btnradio_call_plus_email" autocomplete="off" <?= $is_call_plus_type_email == VALUE_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_call_plus_email"><?=get_call_plus_template_type_label(Message_templates::CALL_PLUS_TYPE_EMAIL)?></label>

              <input type="radio" class="btn-check" name="call_plus_type_id"  value="<?=Message_templates::CALL_PLUS_TYPE_REVIEW?>" id="btnradio_call_plus_review" autocomplete="off" <?= $is_call_plus_type_review == VALUE_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_call_plus_review"><?=get_call_plus_template_type_label(Message_templates::CALL_PLUS_TYPE_REVIEW)?></label>

              <input type="radio" class="btn-check" name="call_plus_type_id"  value="<?=Message_templates::CALL_PLUS_TYPE_REPAIR?>" id="btnradio_call_plus_repair" autocomplete="off" <?= $is_call_plus_type_repair == VALUE_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_call_plus_repair"><?=get_call_plus_template_type_label(Message_templates::CALL_PLUS_TYPE_REPAIR)?></label>

              <input type="radio" class="btn-check" name="call_plus_type_id"  value="<?=Message_templates::CALL_PLUS_TYPE_WARRANTY?>" id="btnradio_call_plus_warranty" autocomplete="off" <?= $is_call_plus_type_warranty == VALUE_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_call_plus_warranty"><?=get_call_plus_template_type_label(Message_templates::CALL_PLUS_TYPE_WARRANTY)?></label>


            </div>
              <div class="crm-field-info-text mt-1" id="info_is_completed"><?php /* Select "Yes" to start tracking. */ ?> </div>
            <div class="clearfix"></div>
          </div>

        </div>


        <div class="row mb-3">
          <label for="reference" class="col-md-4 col-lg-3 col-form-label">Reference: </label>
          <div class="col-md-4 col-lg-3">
            <input type="text" name="reference" id="reference" class="form-control"  value="<?=set_value('reference', $message_template ? $message_template->reference : '')?>"
              onblur="crm.util.validate_input(this, 'reference')"
            />
            <?=info_box("info_reference", 'Maximum 32 characters.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_reference", form_error('reference')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
           <label for="context_id" class="col-md-4 col-lg-3 col-form-label">Context: </label>

           <?php
           $context_label_assoc = get_message_template_context_label_assoc();
           $selected_context_id = $message_template ? $message_template->context_id :   Message_templates::CONTEXT_TYPE_ANY; ?>
           <div class="col-md-4 col-lg-3">
             <select name="context_id" id= "context_id"  class="form-select" aria-label="" >
               <?php foreach ($context_label_assoc as $context_id =>$label): ?>
                 <option  value="<?=$context_id?>" <?=$selected_context_id == $context_id ? "selected" : ""?>><?=$label?></option>
               <?php endforeach; ?>
             </select>
             <?=info_box("info_context_id", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_context_id", form_error('context_id')) ?>
             <div class="clearfix"></div>
           </div>

       </div>

       <div class="row mb-3">
           <label for="vehicle_make_id" class="col-md-4 col-lg-3 col-form-label">Vehicle Make: </label>

           <?php
           $vehicle_make_label_assoc = get_vehicle_make_label_assoc();
           $selected_vehicle_make_id = $message_template ? $message_template->vehicle_make_id : VEHICLE_MAKE_ANY; ?>
           <div class="col-md-4 col-lg-3">
             <select name="vehicle_make_id" id= "vehicle_make_id"  class="form-select" aria-label="" >
               <?php foreach ($vehicle_make_label_assoc as $vehicle_make_id =>$label): ?>
                 <option  value="<?=$vehicle_make_id?>" <?=$selected_vehicle_make_id == $vehicle_make_id ? "selected" : ""?>><?=$label?></option>
               <?php endforeach; ?>
             </select>
             <?=info_box("info_vehicle_make_id", '<br>') ?>
             <div class="clearfix"></div>
             <?=error_box("check_vehicle_make_id", form_error('vehicle_make_id')) ?>
             <div class="clearfix"></div>
           </div>

       </div>



        <div class="row mb-3">
          <label for="content" class="col-md-4 col-lg-3 col-form-label">Body (or Content SID for linking Twilio templates): <span class="crm-required">*</span>

            <br>
            With content SID (e.g., HX*****), following variables can be used in Twilio template -  <br> first_name, last_name, company, sender_first_name, sender_full_name, product_term, vehicle_type, vehicle_make_and_product_term, vehicle_model_year.
          </label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'content',
                  'id'          => 'content',
                'value'       =>	$edit_action ? $message_template->content : '',
                  'rows'        => '12',
                  'cols'        => '50',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'content')"
            ));?>

            <?=info_box("info_content", 'Use [[first_name]] for customer first name,
            [[last_name]] for customer last name,
            [[company]] for company name,
            [[sender_first_name]] for sender first name,<br/>
            [[sender_full_name]] for sender full name,<br/>
            [[sender_avatar]] for sender avatar,<br/>
            [[review_bar]] for Facebook/Google/Trustpilot review links<br/>
            product & email block tags,<br/>
            [[unsubscribe_link]] for unsubscription link,<br/>
            [[product_term]] for product terms from line items,<br/>
            [[vehicle_make]] for vehicle types from line items, <br>
            [[vehicle_make_and_product_term]] for both.<br/>
            reg followup tags,<br/>
            [[reg_product_block]] CVE parts from reg followup,<br/>
            [[reg_enquiry]] enquiry from reg followup,<br/>
            [[repair_request_form_link]] only in repair request form sender template,<br/>
            [[internal_reference]] only in repair request UPS label sender template.<br/>
            [[tracking_number]]  in repair request form (and UPS label) sender templates.<br/>
            [[order_number]]  in repair request form (and UPS label) sender templates.<br/>
            [[delivery_date]] in delivery confirmation template.<br>
            [[delivery_time]]  in delivery confirmation template. <br>
            [[delivery_address]]  in delivery confirmation template. <br>
            [[signed_by]]  in delivery confirmation template. <br>
            [[receiver_name]]  in delivery confirmation template. <br>
            [[courier]]  in delivery confirmation template.  <br>
            [[tracking_number]]  in delivery confirmation template.<br>
            [[tracking_number_hyperlinked]]  in delivery confirmation template.<br>
            [[order_number]] in delivery confirmation template.<br>


            ') ?>
            <div class="clearfix"></div>
            <?=error_box("check_content", form_error('content')) ?>
            <div class="clearfix"></div>
          </div>
       </div>



        <div class="modal-footer">
            <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $message_template->name : ''?>" />
          <input type="button" name="update" id="update_dlg_btn_<?=$edit_action ? $message_template->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
