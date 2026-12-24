<?php
/*
 * Created on January 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var postcode_rules = "<?= $this->config->item('enquiry_postcode_rules'); ?>";
	var address_rules = "<?= $this->config->item('enquiry_address_rules'); ?>";
  var agent_action_rules = "<?= $this->config->item('enquiry_agent_action_rules'); ?>";
  var customer_id_rules = "<?= $this->config->item('enquiry_customer_id_rules'); ?>";


</script>

<?php

  $has_linkedin_profile_YES = $enquiry->has_linkedin_profile == VALUE_YES;
  $has_linkedin_profile_NO = $enquiry->has_linkedin_profile == VALUE_NO;
  $has_linkedin_profile_INVITED = $enquiry->has_linkedin_profile == VALUE_MAYBE;

  $is_completed_YES = $enquiry->is_completed == VALUE_YES;
  $is_completed_NO = $enquiry->is_completed == VALUE_NO;

 ?>


<div class="modal fade modal-lg edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$enquiry? "Edit" : "Add"?> Enquiry</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="postcode" class="col-md-4 col-lg-3 col-form-label">Postcode: </label>
            <div class="col-7 col-lg-4">
              <input type="text" name="postcode" id="postcode" class="form-control"  value="<?=set_value('postcode', $enquiry ? $enquiry->postcode : '')?>"
                onblur="crm.util.validate_input(this, 'postcode')"
              />
              <?=info_box("info_postcode", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_postcode", form_error('postcode')) ?>
              <div class="clearfix"></div>
            </div>
         </div>





        <div class="row mb-3">
          <label for="address" class="col-md-4 col-lg-3 col-form-label">Address:</label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'address',
                  'id'          => 'address',
                 //22.11.2019 'value'       => set_value('title', $edit_action ? $answer->title : ''),
                'value'       =>	$edit_action ? $enquiry->address : '',
                  'rows'        => '2',
                  'cols'        => '10',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'address')"
            ));?>

            <?=info_box("info_address", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_address", form_error('address')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="customer_id" class="col-md-4 col-lg-3 col-form-label">Customer Number:</label>
         <div class="col-md-8 col-lg-9">
           <input type="text" name="customer_id" id="customer_id" class="form-control"  value="<?=set_value('customer_id', $enquiry && $enquiry->customer_id ? $enquiry->customer_id : '')?>"
             onblur="crm.util.validate_input(this, 'customer number')"
           />
           <?=info_box("info_customer_id", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_customer_id", form_error('customer_id')) ?>
           <div class="clearfix"></div>
         </div>
      </div>
      <div class="row mb-3">
        <div  class="col-md-4 col-lg-3 col-form-label">Linkedin:</div>
        <div class="col-md-8 col-lg-9">
            <a target="_blank" href="<?=get_linkedin_profile_href($enquiry->company, $enquiry->contact_name)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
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
       <label for="user_id" class="col-md-4 col-lg-3 col-form-label">CVE Agent: </label>
       <div class="col-7 col-lg-4">

         <?php $user_id = $enquiry ? $enquiry->user_id : 0 ?>

         <select name="user_id" id= "user_id"  class="form-select" aria-label="" >
           <option  value=""> </option>
           <?php foreach ($users as $user): ?>
             <option  value="<?=$user->id?>" <?=$user_id == $user->id ? "selected" : ""?>><?=ucwords_null($user->first_name. " ".$user->last_name)?></option>
           <?php endforeach; ?>


         </select>
         <?=info_box("info_user_id", '') ?>
         <div class="clearfix"></div>
         <?=error_box("check_user_id", form_error('user_id')) ?>
         <div class="clearfix"></div>
       </div>
    </div>
     <div class="row mb-3">
       <div  class="col-md-4 col-lg-3 col-form-label">Completed:</div>
       <div class="col-md-8 col-lg-9">

         <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
           <input type="radio" class="btn-check" name="is_completed" value="<?=VALUE_YES?>" id="btnradio_is_completed1" autocomplete="off" <?= $is_completed_YES?  'checked' : ''?>>
           <label class="btn btn-outline-primary" for="btnradio_is_completed1">Yes</label>


           <input type="radio" class="btn-check" name="is_completed"  value="<?=VALUE_NO?>" id="btnradio_is_completed2" autocomplete="off" <?= $is_completed_NO?  'checked' : ''?>>
           <label class="btn btn-outline-primary" for="btnradio_is_completed2">No</label>



         </div>
           <div class="crm-field-info-text mt-1" id="info_is_completed">If Yes, Please complete Agent Action as to why?</div>
         <div class="clearfix"></div>
       </div>

    </div>



     <div class="row mb-3">
       <label for="agent_action" class="col-md-4 col-lg-3 col-form-label">Agent Action:</label>
       <div class="col-md-8 col-lg-9">
         <?= form_textarea( array(
           'name' => 'agent_action',
               'id'          => 'agent_action',
              //22.11.2019 'value'       => set_value('title', $edit_action ? $answer->title : ''),
             'value'       =>	$edit_action ? $enquiry->agent_action : '',
               'rows'        => '2',
               'cols'        => '10',
               'class' => "form-control",
               'onblur'=>"crm.util.validate_input(this, 'agent_action')"
         ));?>

         <?=info_box("info_agent_action", 'Required if you selected Yes above.') ?>
         <div class="clearfix"></div>
         <?=error_box("check_agent_action", form_error('agent_action')) ?>
         <div class="clearfix"></div>
       </div>
    </div>






        <div class="modal-footer">


          <input type="button" name="update" data-id="<?=$enquiry->id?>"  value="Save" class="btn btn-primary update_enquriy_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
