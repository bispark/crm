<?php
/*
 * Created on July 11, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
  var to_email_rules = "<?= $this->config->item('message_email_rules'); ?>";
  var from_email_rules = "<?= $this->config->item('message_from_email_rules'); ?>";
  var from_name_rules = "<?= $this->config->item('message_from_name_rules'); ?>";
	var subject_rules = "<?= $this->config->item('message_subject_rules'); ?>";
  var content_rules = "<?= $this->config->item('message_content_rules'); ?>";
  var schedule_date_rules = "<?= $this->config->item('message_schedule_date_rules'); ?>";

</script>
<?php
$subject = "";
$content = "";
$is_scheduled = false;
$default_schedule_hour = get_default_schedule_hour(); //hrs
if($edit_action) {
  $subject = $campaign_message->subject;
  $content = $campaign_message->content;
  $is_scheduled = $campaign->schedule_date? true: false;
 }
 else  if(isset($message_template) && $message_template) {
   $subject =  $message_template->subject;
   $content = $message_template->content;
 }
 $default_to_email = "";
 if($customer) {
   $default_to_email = $customer->email;
 }
 else if($enquiry) {
   $default_to_email = $enquiry->email;
 }

 ?>



<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Compose"?> Message</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <label for="to_email" class="col-md-4 col-lg-3 col-form-label">To: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="to_email" id="to_email" class="form-control"  value="<?=set_value('to_email', $campaign_message ? $campaign_message->to_email : $default_to_email)?>"
                onblur="crm.util.validate_input(this, 'email')"
                <?= $edit_action ? 'readonly' : '' ?>
              />
              <?=info_box("info_to_email", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_to_email", form_error('to_email')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="from_email" class="col-md-4 col-lg-3 col-form-label">Sender Email: </label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="from_email" id="from_email" class="form-control"  value="<?=set_value('from_email', $campaign ? $campaign->from_email : get_email())?>"
               onblur="crm.util.validate_input(this, 'email')"
             />
             <?=info_box("info_from_email", 'Leave it blank to use '.$this->config->item('webmaster_email'). ' as sender email.') ?>
             <div class="clearfix"></div>
             <?=error_box("check_from_email", form_error('from_email')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div class="row mb-3">
          <label for="from_name" class="col-md-4 col-lg-3 col-form-label">Sender Name: </label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="from_name" id="from_name" class="form-control"  value="<?=set_value('from_name', $campaign ? $campaign->from_name : ucwords_null(get_first_name(). " ".get_last_name()))?>"
              onblur="crm.util.validate_input(this, 'email')"
            />
            <?=info_box("info_from_name", 'Leave it blank to use '.$this->config->item('application_name'). ' as sender name.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_from_name", form_error('from_name')) ?>
            <div class="clearfix"></div>
          </div>
       </div>


          <div class="row mb-3">
            <label for="subject" class="col-md-4 col-lg-3 col-form-label">Subject: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">

              <input type="text" name="subject" id="subject" class="form-control"  value="<?=set_value('subject', $subject)?>"
                onblur="crm.util.validate_input(this, 'subject')"
              />
              <?=info_box("info_subject", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_subject", form_error('subject')) ?>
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


            <?=info_box("info_text", 'Use [[first_name]] for customer first name,
            [[last_name]] for customer last name,
            [[company]] for company name,
            [[sender_first_name]] for sender first name,<br/>
            [[sender_full_name]] for sender full name,<br/>
            [[sender_avatar]] for sender avatar,<br/>
            [[review_bar]] for Facebook/Google/Trustpilot review links,<br/>
            product & email block tags, <br/>
            [[unsubscribe_link]] for unsubscription link,<br/>
            [[product_term]] for product terms from line items,<br/>
            [[vehicle_make]] for vehicle types from line items, <br/>
            [[vehicle_make_and_product_term]] for both.

            ') ?>
            <div class="clearfix"></div>

            <?=error_box("check_content", form_error('content')) ?>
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
                 <input type="date" name="schedule_date" id="schedule_date" class="form-control"  value="<?=set_value('schedule_date', $campaign ? get_date_formatted_ymd($campaign->schedule_date) : '')?>"
                   onblur="crm.util.validate_input(this, 'schedule date')"
                   <?=!$is_scheduled || !$show_scheduler? 'disabled': ''?>
                 />
                </div>
               <div class="col-3">
                    <select name="schedule_hour" id="schedule_hour"  class="form-select" <?=!$is_scheduled || !$show_scheduler? 'disabled': ''?>>
                      <?php for ($i=1; $i <= 24; $i++): ?>
                        <?php $selected_hour = $edit_action ? $campaign->schedule_hour: $default_schedule_hour ?>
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







        <div class="modal-footer">
          <input type="button" name="update" data-status-id="<?=MESSAGE_STATUS_DRAFT?>" data-customer-id = "<?=$customer ? $customer->id : ''?>"  data-enquiry-id = "<?=$enquiry ? $enquiry->id: ''?>" data-message-id ="<?=$edit_action ? $campaign_message->id : '' ?>"  value="Save As Draft" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <input type="button" name="update" data-status-id="<?=MESSAGE_STATUS_PENDING?>" data-customer-id = "<?=$customer ? $customer->id : ''?>" data-enquiry-id = "<?=$enquiry ? $enquiry->id: ''?>" data-message-id ="<?=$edit_action ? $campaign_message->id : '' ?>"  value="Send" class="btn btn-primary update_dlg_btn" /> &nbsp;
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
