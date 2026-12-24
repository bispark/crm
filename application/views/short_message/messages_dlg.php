<?php
/*
 * Created on October 25, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
  var to_phone_rules = "<?=$this->config->item('short_message_to_phone_rules'); ?>";
  var from_name_rules = "<?= $this->config->item('short_message_from_name_rules'); ?>";
  var content_rules = "<?= $this->config->item('short_message_content_rules'); ?>";
  var schedule_date_rules = "<?= $this->config->item('short_message_schedule_date_rules'); ?>";
$j("#to_phone").trigger('blur');
</script>
<?php

$content = "";
$is_scheduled = false;
$default_schedule_hour = get_default_schedule_hour(); //hrs
if($edit_action) {

  $content = $short_message->content;
  $is_scheduled = $short_campaign->schedule_date? true: false;
 }
 else  if(isset($message_template) && $message_template) {
   $content = $message_template->content;
 }

//readonly if compose_to_phone has valid number.
$is_blank_compose_to_phone = !$compose_to_phone || $compose_to_phone == 'NONE';
 $allow_to_phone_edit = $is_blank_compose_to_phone;
 $default_to_phone = $is_blank_compose_to_phone ? '' : $compose_to_phone;

 if(!$default_to_phone) {
   if(isset($customer) && $customer) {
     $default_to_phone = $customer->phone;
   }
   else if(isset($enquiry) && $enquiry) {
     $default_to_phone = $enquiry->phone;
   }

   else if(isset($contact) && $contact) {
     $default_to_phone = $contact->phone;
   }
 }


 $img_width = $this->config->item("short_message_image_width");
 $img_height = $this->config->item("short_message_image_height");

 ?>



<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Compose"?> Message</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <?php if (!empty($errors)): ?>
          <div class="row mb-3">
              <div  class="col-md-4 col-lg-3 col-form-label"></div>
              <div class="col-md-8 col-lg-9">
                <?php show_errors($errors)?>
              </div>
          </div>
        <?php endif; ?>
          <div class="row mb-3">
            <label for="to_phone" class="col-md-4 col-lg-3 col-form-label">To: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="to_phone" id="to_phone" class="form-control"  value="<?=set_value('to_phone', $short_message ? $short_message->to_phone : $default_to_phone)?>"
              <?php /* if($allow_to_phone_edit): ?>
                onblur="crm.util.validate_input(this, 'phone')"
              <?php endif; */ ?>
                onblur="crm.util.validate_input(this, 'phone')"
                <?= $edit_action || !$allow_to_phone_edit ? 'readonly' : '' ?>
              />
              <?=info_box("info_to_phone", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_to_phone", form_error('to_phone')) ?>
              <div class="clearfix"></div>
            </div>
         </div>


        <div class="row mb-3">
          <label for="from_name" class="col-md-4 col-lg-3 col-form-label">Sender Name: </label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="from_name" id="from_name" class="form-control"  value="<?=set_value('from_name', $short_campaign ? $short_campaign->from_name : ucwords_null(get_first_name(). " ".get_last_name()))?>"
              onblur="crm.util.validate_input(this, 'sender name')"
            />
            <?=info_box("info_from_name", 'Leave it blank to use '.$this->config->item('application_name'). ' as sender name.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_from_name", form_error('from_name')) ?>
            <div class="clearfix"></div>
          </div>
       </div>



         <?php $html_escape = false; ?>
        <div class="row mb-3">
          <label for="content" class="col-md-4 col-lg-3 col-form-label">Content: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'content',
                  'id'          => 'content',
                'value'       =>	 set_value('content', $content , $html_escape),
                  'rows'        => '6',
                  'cols'        => '10',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'content')"
            ));?>
            <?=error_box("check_content", form_error('content')) ?>
            <div class="clearfix"></div>

            <?=info_box("info_cont", 'Use [[first_name]] for customer/enquiry/contact first name,<br/>
            [[last_name]] for customer/enquiry/contact last name,<br/>
            [[company]] for company name,<br/>
            [[sender_first_name]] for sender first name,<br/>
            [[sender_full_name]] for sender full name.<br/><br/>
            Following variables only for customers <br/>
            [[product_term]] for product terms,<br/>
            [[vehicle_make]] for vehicle make ,<br/>
            [[vehicle_type]] for vehicle type.<br/>

            ') ?>
            <div class="clearfix"></div>


          </div>
       </div>

         <div class="row mb-3" >
           <label for="is_scheduled" class="col-md-4 col-lg-3 col-form-label"></label>
           <div class="col-md-8 col-lg-9">
             <input type="checkbox" name="is_scheduled" id="is_scheduled" value="1" <?= $is_scheduled?  'checked' : ''?>  <?=!$show_scheduler? 'disabled': ''?>/> Select to schedule the message.
             <?=info_box("is_scheduled", '') ?>
             <div class="clearfix"></div>
           </div>
        </div>




         <div class="row mb-3 ">
           <label for="schedule_date" class="col-md-4 col-lg-3 col-form-label">Schedule: </label>
           <div class="col-md-8 col-lg-9">

             <div class="row" >
                <div class="col-3">
                 <input type="date" name="schedule_date" id="schedule_date" class="form-control"  value="<?=set_value('schedule_date', $short_campaign ? get_date_formatted_ymd($short_campaign->schedule_date) : '')?>"
                   onblur="crm.util.validate_input(this, 'schedule date')"
                   <?=!$is_scheduled || !$show_scheduler? 'disabled': ''?>
                 />
                </div>
               <div class="col-3">
                    <select name="schedule_hour" id="schedule_hour"  class="form-select" <?=!$is_scheduled || !$show_scheduler? 'disabled': ''?>>
                      <?php for ($i=1; $i <= 24; $i++): ?>
                        <?php $selected_hour = $edit_action ? $short_campaign->schedule_hour: $default_schedule_hour ?>
                        <?php $label = ($i > 12) ?  str_pad(($i - 12),2,"0",STR_PAD_LEFT). " PM" : str_pad($i,2,"0",STR_PAD_LEFT). " AM"; ?>
                        <option <?=$i == $selected_hour ? 'selected': ''?> value="<?=$i?>"><?=$label?></option>
                      <?php endfor; ?>

                     </select>
               </div>
             </div>
             <?=info_box("info_schedule_date", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_schedule_date", form_error('schedule_date')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div id="upload_block">

          <?=$upload_block ?>

        </div>





        <div class="modal-footer">

          <input type="button" name="update" data-message-type-id="<?=$edit_action ? $short_message->message_type_id : $message_type_id ?>"   data-status-id="<?=MESSAGE_STATUS_DRAFT?>"  data-message-id ="<?=$edit_action ? $short_message->id : '' ?>"  value="Save As Draft" class="btn btn-primary update_short_message_dlg_btn" /> &nbsp;
          <input type="button" name="update" data-message-type-id="<?=$edit_action ? $short_message->message_type_id : $message_type_id ?>" data-status-id="<?=MESSAGE_STATUS_PENDING?>"  data-message-id ="<?=$edit_action ? $short_message->id : '' ?>"  value="Send" class="btn btn-primary update_short_message_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script >
var $j = jQuery.noConflict();
$j(document).ready(function() {
  $j( "input#is_scheduled" ).change(function() {
    var st = $j(this).prop('checked');
    $j('#schedule_date').prop('disabled', !st);
    $j('#schedule_hour').prop('disabled', !st);
    if(!st) {
      $j('#schedule_date').val('')
    }
  });

});

</script>
