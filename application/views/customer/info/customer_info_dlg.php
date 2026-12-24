<?php
/*
 * Created on June 01, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
//	var job_title_rules = "<?= $this->config->item('customer_info_job_title_rules'); ?>";
  var account_manager_rules = "<?= $this->config->item('customer_info_account_manager_rules'); ?>";
  var phone2_rules = "<?= $this->config->item('customer_info_phone2_rules'); ?>";
  var platform_rules = "<?= $this->config->item('customer_info_platform_rules'); ?>";
  var feedback_obtainer_rules = "<?= $this->config->item('customer_info_feedback_obtainer_rules'); ?>";
  var product_review_rules = "<?= $this->config->item('customer_info_product_review_rules'); ?>";
  var feedback_date_rules = "<?= $this->config->item('customer_info_feedback_date_rules'); ?>";
  var review_received_date_rules = "<?= $this->config->item('customer_info_review_received_date_rules'); ?>";

  var next_contact_date_rules = "<?= $this->config->item('customer_info_next_contact_date_rules'); ?>";

  var last_performance_review_date_rules = "<?= $this->config->item('customer_info_last_performance_review_date_rules'); ?>";
  var next_performance_review_date_rules = "<?= $this->config->item('customer_info_next_performance_review_date_rules'); ?>";

</script>


<?php
 	$account_review_completed = $customer->account_review_completed == VALUE_YES ? true: false;
 	$welcome_call_completed = $customer->welcome_call_completed == VALUE_YES ? true: false;

  $has_linkedin_profile_YES = $customer->has_linkedin_profile == VALUE_YES;
  $has_linkedin_profile_NO = $customer->has_linkedin_profile == VALUE_NO;
  $has_linkedin_profile_INVITED = $customer->has_linkedin_profile == VALUE_MAYBE;

 ?>


<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Customer Deails</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">


         <div class="row mb-3">
           <label for="account_manager" class="col-md-4 col-lg-3 col-form-label">Account Manager: <span class="crm-required"></span></label>
           <div class="col-md-8 col-lg-9">

             <?php $selected_user = $customer ? $customer->account_manager : ''; ?>

             <select name="account_manager" id= "account_manager"  class="form-select" aria-label="" >
               <?php foreach ($users as $name): ?>
                 <option  value="<?=$name?>" <?=$selected_user == $name ? "selected" : ""?>><?=ucwords_null($name)?></option>
               <?php endforeach; ?>


             </select>
             <?=info_box("info_account_manager", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_account_manager", form_error('account_manager')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div class="row mb-3">
          <label for="phone2" class="col-md-4 col-lg-3 col-form-label">Alternative Contact Number: <span class="crm-required"></span></label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="phone2" id="phone2" class="form-control"  value="<?=set_value('phone2', $customer ? $customer->phone2 : '')?>"

                onblur="crm.util.validate_input(this, 'alterntaive contact number', null,{current_phone2: $j('input#current_phone2').val()})"
            />
            <?=info_box("info_phone2", ($customer && $customer->phone ? 'Primary contact: '.$customer->phone : ''). ' <br>Phone numbers must be in E.164 format (e.g., +442012345678).') ?>
            <div class="clearfix"></div>
            <?=error_box("check_phone2", form_error('phone2')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

        <div class="row mb-3">
          <label for="has_linkedin_profile" class="col-md-4 col-lg-3 col-form-label">Linkedin:</label>
          <div class="col-md-8 col-lg-9">
              <a target="_blank" href="<?=get_customer_linkedin_profile_href($customer)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
            <div class="btn-group ms-4" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="has_linkedin_profile" value="<?=VALUE_YES?>" id="btnradio1" autocomplete="off" <?= $has_linkedin_profile_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio1">Yes</label>

              <input type="radio" class="btn-check" name="has_linkedin_profile"  value="<?=VALUE_MAYBE?>" id="btnradio2" autocomplete="off" <?= $has_linkedin_profile_INVITED?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio2">Invited</label>

              <input type="radio" class="btn-check" name="has_linkedin_profile"  value="<?=VALUE_NO?>" id="btnradio3" autocomplete="off" <?= $has_linkedin_profile_NO?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio3">No</label>



            </div>

            <div class="clearfix"></div>
          </div>

       </div>

        <div class="row mb-3">
          <label for="feedback_obtainer" class="col-md-4 col-lg-3 col-form-label">Feedback Obtained By: <span class="crm-required"></span></label>
          <div class="col-md-8 col-lg-9">

            <?php $selected_user = $customer ? $customer->feedback_obtainer : ''; ?>

            <select name="feedback_obtainer" id= "feedback_obtainer"  class="form-select" aria-label="" >
              <?php foreach ($users as $name): ?>
                <option  value="<?=$name?>" <?=$selected_user == $name ? "selected" : ""?>><?=ucwords_null($name)?></option>
              <?php endforeach; ?>


            </select>
            <?=info_box("info_feedback_obtainer", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_feedback_obtainer", form_error('feedback_obtainer')) ?>
            <div class="clearfix"></div>
          </div>
       </div>
       <div class="row mb-3">
         <label for="feedback_date" class="col-md-4 col-lg-3 col-form-label">Feedback Date: <span class="crm-required"></span></label>
         <div class="col-md-8 col-lg-9">
           <input type="date" name="feedback_date" id="feedback_date" class="form-control"  value="<?=set_value('feedback_date', $customer ? get_date_formatted_ymd($customer->feedback_date) : '')?>"
             onblur="crm.util.validate_input(this, 'feedback date')"
           />
           <?=info_box("info_feedback_date", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_feedback_date", form_error('feedback_date')) ?>
           <div class="clearfix"></div>
         </div>
      </div>



       <div class="row mb-3">
         <label for="product_review" class="col-md-4 col-lg-3 col-form-label">Product Review: <span class="crm-required"></span></label>
         <div class="col-md-8 col-lg-9">

           <input type="text" name="product_review" id="product_review" class="form-control"  value="<?=set_value('product_review', $customer ? $customer->product_review : '')?>"

               onblur="crm.util.validate_input(this, 'product review')"
            />
           <?=info_box("info_product_review", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_product_review", form_error('product_review')) ?>
           <div class="clearfix"></div>
         </div>
      </div>

      <div class="row mb-3">
        <label for="platform" class="col-md-4 col-lg-3 col-form-label">Review Platform: <span class="crm-required"></span></label>
        <div class="col-md-8 col-lg-9">

          <?php $selected_platform = $customer ? $customer->platform : ''; ?>

          <select name="platform" id= "platform"  class="form-select" aria-label="" >
            <?php foreach ($platforms as $name): ?>
              <option  value="<?=$name?>" <?=$selected_platform == $name ? "selected" : ""?>><?=$name?></option>
            <?php endforeach; ?>


          </select>
          <?=info_box("info_platform", '') ?>
          <div class="clearfix"></div>
          <?=error_box("check_platform", form_error('platform')) ?>
          <div class="clearfix"></div>
        </div>
     </div>

      <div class="row mb-3">
        <label for="review_received_date" class="col-md-4 col-lg-3 col-form-label">Review Received Date: <span class="crm-required"></span></label>
        <div class="col-md-8 col-lg-9">
          <input type="date" name="review_received_date" id="review_received_date" class="form-control"  value="<?=set_value('review_received_date', $customer ? get_date_formatted_ymd($customer->review_received_date) : '')?>"
            onblur="crm.util.validate_input(this, 'review received date')"
          />
          <?=info_box("info_review_received_date", '') ?>
          <div class="clearfix"></div>
          <?=error_box("check_review_received_date", form_error('review_received_date')) ?>
          <div class="clearfix"></div>
        </div>
     </div>






      <div class="row mb-3">
        <label for="account_review_completed" class="col-md-4 col-lg-3 col-form-label">Account Review:</label>
        <div class="col-md-8 col-lg-9">
          <input type="checkbox" name="account_review_completed"  value="1" <?= $account_review_completed?  'checked' : ''?>  /> Select if completed.
          <?=info_box("info_account_review_completed", '') ?>
          <div class="clearfix"></div>
        </div>
     </div>
     <div class="row mb-3">
       <label for="welcome_call_completed" class="col-md-4 col-lg-3 col-form-label">Welcome Call:</label>
       <div class="col-md-8 col-lg-9">
         <input type="checkbox" name="welcome_call_completed"  value="1" <?= $welcome_call_completed?  'checked' : ''?>  /> Select if completed.
         <?=info_box("info_welcome_call_completed", '') ?>
         <div class="clearfix"></div>
       </div>
    </div>

      <?php if ($show_review_section): ?>

          <div class="row mb-3">
            <label for="last_performance_review_date" class="col-md-4 col-lg-3 col-form-label">Last Performance Review Date: <span class="crm-required"></span></label>
            <div class="col-md-8 col-lg-9">
              <input type="date" name="last_performance_review_date" id="last_performance_review_date" class="form-control"  value="<?=set_value('last_performance_review_date', $customer ? get_date_formatted_ymd($customer->last_performance_review_date) : '')?>"
                onblur="crm.util.validate_input(this, 'last performance review date')"
              />
              <?=info_box("info_last_performance_review_date", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_last_performance_review_date", form_error('last_performance_review_date')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="next_performance_review_date" class="col-md-4 col-lg-3 col-form-label">Next Performance Review Date: <span class="crm-required"></span></label>
           <div class="col-md-8 col-lg-9">
             <input type="date" name="next_performance_review_date" id="next_performance_review_date" class="form-control"  value="<?=set_value('next_performance_review_date', $customer ? get_date_formatted_ymd($customer->next_performance_review_date) : '')?>"
               onblur="crm.util.validate_input(this, 'next performance review date')"
             />
             <?=info_box("info_next_performance_review_date", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_next_performance_review_date", form_error('next_performance_review_date')) ?>
             <div class="clearfix"></div>
           </div>
        </div>
    <?php endif;?>


        <div class="modal-footer">
          <input type="hidden"  name="current_phone2" id="current_phone2" value="<?=$customer ? $customer->phone2 : ''?>" />

          <input type="button" name="update" data-customer_id="<?=$customer_id?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>


<script >
var $j = jQuery.noConflict();
$j(document).ready(function() {

  var datePicker = document.getElementById('next_contact_date');
  if(datePicker) {
    datePicker.addEventListener('input', function (e) {
      var day = new Date(this.value).getUTCDay();
      if([6,0].includes(day)) {
        e.preventDefault();
        this.value="";
        alert("Weekends not allowed.");
      }
    });

  }



});


</script>
