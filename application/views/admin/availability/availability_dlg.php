<?php
/*
 * Created on February 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var date_rules = "<?= $this->config->item('availability_date_rules'); ?>";
 	var hours_rules = "<?= $this->config->item('availability_hours_rules'); ?>";
  var reason_rules = "<?= $this->config->item('availability_reason_rules'); ?>";

  var AVAILABILITIS_OTHER = "<?=Availabilities::OTHER?>";
 </script>

<?php
$status_id_checked = Availabilities::HOLIDAY;
if($availability) {
  $status_id_checked = $availability->status_id;
}

function get_checked_attribute($status_id, $status_id_checked) {
  if($status_id == $status_id_checked) {
    return "checked";
  }
  return "";
}
?>

 <div class="modal fade edit_dlg " id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $availability ? "Edit " : "Add " ?>Availability</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

           <div class="row mb-3">
             <label for="date" class="col-md-4 col-lg-3 col-form-label">Date: <span class="crm-required"> <?$edit_action ? '' : "*"?></span></label>
             <div class="col-md-8 col-lg-9">
               <input <?= $edit_action ? 'readonly disabled' : '' ?> type="date" name="date" id="date" class="form-control"  value="<?=set_value('date', $availability ? get_date_formatted_ymd($availability->date) : ($default_date_ts > 0 ? date('Y-m-d', $default_date_ts) : ''))?>"
                 onblur="crm.util.validate_input(this, 'date')"
               />
               <?=info_box("info_date", '') ?>
               <div class="clearfix"></div>
               <?=error_box("check_date", form_error('date')) ?>
               <div class="clearfix"></div>
             </div>
          </div>

          <div class="row mb-3">
            <label for="hours" class="col-md-4 col-lg-3 col-form-label">Hours: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="hours" id="hours" class="form-control"  value="<?=set_value('hours', $availability ? $availability->hours : '')?>"
                onblur="crm.util.validate_input(this, 'hours')"
              />
              <?=info_box("info_hours", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_hours", form_error('hours')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="status_id" class="col-md-4 col-lg-3 col-form-label">Status: </label>
           <div class="col-md-8 col-lg-9">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_id" id="status_id_1" value="<?=Availabilities::HOLIDAY?>" <?=get_checked_attribute(Availabilities::HOLIDAY, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_1">
                        <?=get_availability_status_label(Availabilities::HOLIDAY);?>
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_id" id="status_id_2" value="<?=Availabilities::HOLIDAY_AM?>" <?=get_checked_attribute(Availabilities::HOLIDAY_AM, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_2">
                        <?=get_availability_status_label(Availabilities::HOLIDAY_AM);?>
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_id" id="status_id_3" value="<?=Availabilities::HOLIDAY_PM?>" <?=get_checked_attribute(Availabilities::HOLIDAY_PM, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_3">
                        <?=get_availability_status_label(Availabilities::HOLIDAY_PM);?>
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_id" id="status_id_4" value="<?=Availabilities::PROJECT_WORK?>" <?=get_checked_attribute(Availabilities::PROJECT_WORK, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_4">
                        <?=get_availability_status_label(Availabilities::PROJECT_WORK);?>
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_id" id="status_id_5" value="<?=Availabilities::CWP_WORK?>" <?=get_checked_attribute(Availabilities::CWP_WORK, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_5">
                        <?=get_availability_status_label(Availabilities::CWP_WORK);?>
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_id" id="status_id_6" value="<?=Availabilities::TRAINING?>" <?=get_checked_attribute(Availabilities::TRAINING, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_6">
                        <?=get_availability_status_label(Availabilities::TRAINING);?>
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_id" id="status_id_7" value="<?=Availabilities::R_AND_D?>" <?=get_checked_attribute(Availabilities::R_AND_D, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_7">
                        <?=get_availability_status_label(Availabilities::R_AND_D);?>
                      </label>
                    </div>
                    <div class="form-check">
                      <input  class="form-check-input" type="radio" name="status_id" id="status_id_8" value="<?=Availabilities::SICK?>" <?=get_checked_attribute(Availabilities::SICK, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_8">
                        <?=get_availability_status_label(Availabilities::SICK);?>
                      </label>
                    </div>

                    <div class="form-check">
                      <input  class="form-check-input" type="radio" name="status_id" id="status_id_9" value="<?=Availabilities::OTHER?>" <?=get_checked_attribute(Availabilities::OTHER, $status_id_checked)?>>
                      <label class="form-check-label" for="status_id_9">
                        <?=get_availability_status_label(Availabilities::OTHER);?>
                      </label>
                    </div>


           </div>
        </div>

        <div class="row mb-3" id="reason_txt_block" style="display:<?= $status_id_checked ==  Availabilities::OTHER ? 'flex': 'none'?>">
          <label for="reason" class="col-md-4 col-lg-3  col-form-label">Reason: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'reason',
                  'id'          => 'reason',
                'value'       =>	$availability  ? $availability ->reason : '',
                  'rows'        => '3',
                  'cols'        => '7',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'reason')"
            ));?>
            <?=info_box("info_reason", 'Max 200 characters.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_reason", form_error('reason')) ?>
            <div class="clearfix"></div>
          </div>
       </div>





         <div class="modal-footer">

           <input type="button" name="update" data-default_date_ts = "<?=$default_date_ts?>" data-user_id = "<?=$user->id?>" data-id="<?=$edit_action ? $availability->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
