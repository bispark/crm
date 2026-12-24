<?php
/*
 * Created on March 18, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
  var leadinfo_customer_id_rules = "<?= $this->config->item('leadinfo_details_customer_id_rules'); ?>";

</script>



<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$leadinfo->customer_id? 'Edit' : 'Assign'?> Customer Number </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php show_errors($errors)?>

          <div class="row mb-3">
            <label for="leadinfo_customer_id" class="col-md-6 col-lg-6 col-form-label">Customer Number: <span class="crm-required"></span></label>
            <div class="col-md-6 col-lg-6">
              <input type="text" name="leadinfo_customer_id" id="leadinfo_customer_id" class="form-control"  value="<?=set_value('leadinfo_customer_id',  $leadinfo->customer_id? $leadinfo->customer_id: '')?>"
                    onblur="crm.util.validate_input(this, 'customer number', leadinfo_customer_id_rules, {leadinfo_id:<?=$leadinfo->id?>})"
              />
              <?=info_box("info_leadinfo_customer_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_leadinfo_customer_id", form_error('leadinfo_customer_id')) ?>
              <div class="clearfix"></div>
            </div>
         </div>




        <div class="modal-footer">
          <input type="hidden"  name="leadinfo_id" id="leadinfo_id" value="<?=$leadinfo->id?>" />


          <input type="button" name="update" data-leadinfo_id="<?=$leadinfo->id?>" value="Save" class="btn btn-primary update_leadinfo_customer_id_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
