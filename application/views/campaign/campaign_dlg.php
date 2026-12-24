<?php
/*
 * Created on February 14, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var note_rules = "<?= $this->config->item('campaign_note_rules'); ?>";
  var name_rules = "<?= $this->config->item('campaign_name_rules'); ?>";
  var schedule_date_rules = "<?= $this->config->item('campaign_schedule_date_rules'); ?>";
  var emails_rules = "<?= $this->config->item('campaign_emails_rules'); ?>";



</script>

<?php
$default_schedule_hour = get_default_schedule_hour(); //hrs
?>
<div class="modal fade modal-xl  edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Campaign</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
            <div class="col-12 col-lg-6">
              <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name', $campaign ? $campaign->name : '')?>"
                onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
              />
              <?=info_box("info_name", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_name", form_error('name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>


        <div class="row mb-3">
            <label for="emails" class="form-label">Recipients Emails: <span class="crm-required">*</span></label>
            <?php
            $args = array(
              'name' => 'emails',
                  'id'          => 'emails',
                'value'       =>	$emails,
                  'rows'        => '3',
                  'cols'        => '7',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'emails')"
            );
            if($edit_action) {
            //  $args['readonly'] = true;
            //  $args['disabled'] = true;
            }
            ?>
            <div class="">
              <?= form_textarea( $args);?>

              <?=info_box("info_emails", 'Customer/Enquirer emails separated by space, comma or newline.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_emails", form_error('emails')) ?>
              <div class="clearfix"></div>
            </div>

       </div>

       <?php if (get_is_admin()): ?>

         <div class="row mb-3">
           <label for="sender_id" class="col-md-4 col-lg-3 col-form-label">Sender: <span class="crm-required"></span></label>
           <div class="col-md-8 col-lg-6">



             <select name="sender_id" id= "sender_id"  class="form-select" aria-label="" >
               <?php foreach ($users as $user): ?>
                 <option  value="<?=$user->id?>" <?=$selected_sender_id == $user->id ? "selected" : ""?>><?=ucwords_null($user->first_name. " ".$user->last_name)?></option>
               <?php endforeach; ?>
             </select>

             <?=info_box("info_sender_id", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_sender_id", form_error('sender_id')) ?>
             <div class="clearfix"></div>
           </div>
        </div>
      <?php endif; ?>



       <div class="row mb-3">
         <label for="message_template_id" class="col-md-4 col-lg-3 col-form-label">Email Template: <span class="crm-required">*</span></label>
         <div class="col-md-8 col-lg-6">

           <?php $selected_message_template_id = $campaign ? $campaign->message_template_id : ''; ?>

           <select name="message_template_id" id= "message_template_id"  class="form-select" aria-label="" >
             <?php foreach ($message_templates as $message_template): ?>
               <option  value="<?=$message_template->id?>" <?=$selected_message_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
             <?php endforeach; ?>
           </select>
           <?=info_box("info_message_template_id", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_message_template_id", form_error('message_template_id')) ?>
           <div class="clearfix"></div>
         </div>
      </div>



              <div class="row mb-3 ">
                <label for="schedule_date" class="col-md-4 col-lg-3 col-form-label">Schedule: <span class="crm-required">*</span></label>
                <div class="col-md-8 col-lg-9 col-sm-12">

                  <div class="row" >
                     <div class="col-6 col-sm-4">
                      <input type="date" name="schedule_date" id="schedule_date" class="form-control"  value="<?=set_value('schedule_date', $campaign ? get_date_formatted_ymd($campaign->schedule_date) : '')?>"
                        onblur="crm.util.validate_input(this, 'schedule date')"
                      />
                     </div>
                    <div class="col-6 col-sm-4 ">
                         <select name="schedule_hour" id="schedule_hour"  class="form-select" >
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

             <div class="row mb-3">
                 <label for="note" class="form-label">Notes: </label>
                 <div class="">
                   <?= form_textarea( array(
                     'name' => 'note',
                         'id'          => 'note',
                       'value'       => set_value('note', $edit_action ? $campaign->note : ''),

                         'rows'        => '2',
                         'cols'        => '7',
                         'class' => "form-control",
                         'onblur'=>"crm.util.validate_input(this, 'note')"
                   ));?>

                   <?=info_box("info_note", '') ?>
                   <div class="clearfix"></div>
                   <?=error_box("check_note", form_error('note')) ?>
                   <div class="clearfix"></div>
                 </div>

            </div>


        <div class="modal-footer">
          <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $campaign->name : ''?>" />


          <input type="button" name="update"    data-id="<?=!is_null($campaign) ? $campaign->id : ''?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
