<?php
/*
 * Created on May 13, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
  var uploaded_order_id_rules = "<?= $this->config->item('short_message_attachment_uploaded_order_id_rules'); ?>";

</script>



<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Upload to Fixably Order </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php show_errors($errors)?>

          <div class="row mb-3">
            <label for="uploaded_order_id" class="col-md-6 col-lg-6 col-form-label">Order Number: <span class="crm-required">*</span></label>
            <div class="col-md-6 col-lg-6">
              <input type="text" name="uploaded_order_id" id="uploaded_order_id" class="form-control"  value="<?=set_value('uploaded_order_id',  $short_message_attachment->uploaded_order_id? $short_message_attachment->uploaded_order_id: '')?>"
                    onblur="crm.util.validate_input(this, 'order number')"
              />
              <?=info_box("info_uploaded_order_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_uploaded_order_id", form_error('uploaded_order_id')) ?>
              <div class="clearfix"></div>
            </div>
         </div>




        <div class="modal-footer">


          <input type="button" name="update" data-short_message_attachment_id="<?=$short_message_attachment->id?>" value="Save" class="btn btn-primary update_uploaded_order_id_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary  cancel_uploaded_order_id_btn" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
