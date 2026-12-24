phone<?php
/*
 * Created on May 09, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
  var customer_id_rules = "<?= $this->config->item('fleet_detail_customer_id_rules'); ?>";
  var approach_rules = "<?= $this->config->item('fleet_detail_approach_rules'); ?>";
  var approach_date_rules = "<?= $this->config->item('fleet_detail_approach_date_rules'); ?>";


</script>

<?php

  $has_linkedin_profile_YES = $fleet_detail && $fleet_detail->has_linkedin_profile == VALUE_YES;
  $has_linkedin_profile_NO = !$has_linkedin_profile_YES;

  $selected_approach_name = "";
  if($fleet_detail) {
    $selected_approach_name = $fleet_detail->approach;
  }


 ?>


<div class="modal fade  modal-lg edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Fleet Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">





       <div class="row mb-3">
         <label for="customer_id" class="col-md-4 col-lg-3 col-form-label">Customer Number:</label>
         <div class="col-7 col-lg-4">
           <input type="text" name="customer_id" id="customer_id" class="form-control"  value="<?=set_value('customer_id', $fleet_detail && $fleet_detail->customer_id ? $fleet_detail->customer_id : '')?>"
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

          <div class="btn-group ms-4" role="group" aria-label="Basic radio toggle button group">
            <input type="radio" class="btn-check" name="has_linkedin_profile" value="<?=VALUE_YES?>" id="btnradio1" autocomplete="off" <?= $has_linkedin_profile_YES?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio1">Yes</label>


            <input type="radio" class="btn-check" name="has_linkedin_profile"  value="<?=VALUE_NO?>" id="btnradio3" autocomplete="off" <?= $has_linkedin_profile_NO?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio3">No</label>



          </div>

          <div class="clearfix"></div>
        </div>

     </div>

     <div class="row mb-3">
       <label for="approach" class="col-md-4 col-lg-3 col-form-label">Approach:</label>
       <div class="col-7 col-lg-4">
         <select name="approach" id= "approach"  class="form-select" aria-label=""  >

           <option  value="" <?=!$selected_approach_name ? "selected" : ""?>>Select</option>

           <?php foreach ($approach_names as $approach_name): ?>
             <option  value="<?=$approach_name?>" <?= set_select("approach",$approach_name, ($selected_approach_name == $approach_name))?>><?=$approach_name?></option>
           <?php endforeach; ?>

         </select>

         <?=info_box("info_approach", '') ?>
         <div class="clearfix"></div>
         <?=error_box("check_approach", form_error('approach')) ?>
         <div class="clearfix"></div>
       </div>
    </div>

    <div class="row mb-3">
      <label for="approach_date" class="col-md-4 col-lg-3 col-form-label">Approach Date: <span class="crm-required"></span></label>
      <div class="col-7 col-lg-4">
        <input type="date" name="approach_date" id="approach_date" class="form-control"  value="<?=set_value('approach_date', $fleet_detail ? get_date_formatted_ymd($fleet_detail->approach_date) : '')?>"
          onblur="crm.util.validate_input(this, 'approach date')"
        />
        <?=info_box("info_approach_date", '') ?>
        <div class="clearfix"></div>
        <?=error_box("check_approach_date", form_error('approach_date')) ?>
        <div class="clearfix"></div>
      </div>
   </div>



        <div class="modal-footer">


          <input type="button" name="update" data-id = "<?=$fleet_detail->id?>"  value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
