<?php
/*
* Created on April 21, 2026
*
* Bispark Software Services
* www.bispark.com
*/
?>

<script >
var internal_reference_rules = "<?= $this->config->item('collection_internal_reference_rules'); ?>";
</script>



<div class="modal fade    edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Internal Reference (#<?=$order->id?>)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="row mb-3">
          <label for="internal_reference" class="col-md-6 col-lg-6 col-form-label">Internal Reference: <span class="crm-required"></span></label>
          <div class="col-md-6 col-lg-6">
            <input type="text" name="internal_reference" id="internal_reference" class="form-control"  value="<?=set_value('internal_reference', $order->internal_reference)?>"
            onblur="crm.util.validate_input(this, 'internal reference')"
            />
            <?=info_box("info_internal_reference", 'Max 60 characters.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_internal_reference", form_error('internal_reference')) ?>
            <div class="clearfix"></div>
          </div>
        </div>


          <?php show_errors($errors)?>

        <div class="modal-footer">

          <input type="button" name="update" data-order_id="<?=$order->id?>" value="Save" class="btn btn-primary update_dlg_btn_intgernal_reference" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
