<?php
/*
 * Created on August 03, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
  var vq_lead_customer_id_rules = "<?= $this->config->item('vq_lead_customer_id_rules'); ?>";

</script>



<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$vq_lead->customer_id? 'Edit' : 'Assign'?> Customer Number </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php show_errors($errors)?>

          <div class="row mb-3">
            <label for="vq_lead_customer_id" class="col-md-6 col-lg-6 col-form-label">Customer Number: <span class="crm-required"></span></label>
            <div class="col-md-6 col-lg-6">
              <input type="text" name="vq_lead_customer_id" id="vq_lead_customer_id" class="form-control"  value="<?=set_value('vq_lead_customer_id',  $vq_lead->customer_id? $vq_lead->customer_id: '')?>"
                    onblur="crm.util.validate_input(this, 'customer number', vq_lead_customer_id_rules, {vq_lead_id:<?=$vq_lead->id?>})"
              />
              <?=info_box("info_vq_lead_customer_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_vq_lead_customer_id", form_error('vq_lead_customer_id')) ?>
              <div class="clearfix"></div>
            </div>
         </div>




        <div class="modal-footer">
          <input type="hidden"  name="vq_lead_id" id="vq_lead_id" value="<?=$vq_lead->id?>" />


          <input type="button" name="update" data-vq_lead_id="<?=$vq_lead->id?>" value="Save" class="btn btn-primary update_vq_lead_customer_id_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
