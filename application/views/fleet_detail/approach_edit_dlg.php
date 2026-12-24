phone<?php
/*
 * Created on June 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
  var haulier_rules = "<?= $this->config->item('fleet_detail_haulier_rules'); ?>";
  var approach_rules = "<?= $this->config->item('fleet_detail_approach_rules'); ?>";
  var approach_date_rules = "<?= $this->config->item('fleet_detail_approach_date_rules'); ?>";


</script>




<div class="modal fade  modal-lg edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Approach</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">


          <div class="row mb-3">
            <label for="haulier" class="col-md-4 col-lg-3 col-form-label">Select Haulier: <span class="crm-required">*</span></label>
            <div class="col-7 col-lg-4">
              <select name="haulier" id= "haulier"  class="form-select" aria-label=""  >

                <option  value="">Select</option>

                <?php foreach ($hauliers as $haulier): ?>
                  <option  value="<?=$haulier?>" <?= set_select("haulier",$haulier, true)?>><?=$haulier?></option>
                <?php endforeach; ?>

              </select>

              <?=info_box("info_haulier", 'Select a Haulier to apply approach value.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_haulier", form_error('haulier')) ?>
              <div class="clearfix"></div>
            </div>
         </div>





     <div class="row mb-3">
       <label for="approach" class="col-md-4 col-lg-3 col-form-label">Approach:</label>
       <div class="col-7 col-lg-4">
         <select name="approach" id= "approach"  class="form-select" aria-label=""  >

           <option  value="">Select</option>

           <?php foreach ($approach_names as $approach_name): ?>
             <option  value="<?=$approach_name?>" <?= set_select("approach",$approach_name, true)?>><?=$approach_name?></option>
           <?php endforeach; ?>

         </select>

         <?=info_box("info_approach", 'Select Approach value to be applied.') ?>
         <div class="clearfix"></div>
         <?=error_box("check_approach", form_error('approach')) ?>
         <div class="clearfix"></div>
       </div>
    </div>

    <div class="row mb-3">
      <label for="approach_date" class="col-md-4 col-lg-3 col-form-label">Approach Date: <span class="crm-required"></span></label>
      <div class="col-7 col-lg-4">
        <input type="date" name="approach_date" id="approach_date" class="form-control"  value="<?=set_value('approach_date',  '')?>"
          onblur="crm.util.validate_input(this, 'approach date')"
        />
        <?=info_box("info_approach_date", '') ?>
        <div class="clearfix"></div>
        <?=error_box("check_approach_date", form_error('approach_date')) ?>
        <div class="clearfix"></div>
      </div>
   </div>



        <div class="modal-footer">


          <input type="button" name="update" data-id = ""  value="Save" class="btn btn-primary update_dlg_btn_approach" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
