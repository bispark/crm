<?php
/*
 * Created on July 26, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
  var linked_customer_id_rules = "<?= $this->config->item('customer_info_linked_customer_id_rules'); ?>";

</script>



<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Link a Customer Account </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="linked_customer_id" class="col-md-6 col-lg-6 col-form-label">Linked Customer Id: <span class="crm-required">*</span></label>
            <div class="col-md-6 col-lg-6">
              <input type="text" name="linked_customer_id" id="linked_customer_id" class="form-control"  value="<?=set_value('linked_customer_id',  '')?>"
                    onblur="crm.util.validate_input(this, 'linked customer id', linked_customer_id_rules, {parent_customer_id:<?=$customer_id?>})"
              />
              <?=info_box("info_linked_customer_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_linked_customer_id", form_error('linked_customer_id')) ?>
              <div class="clearfix"></div>
            </div>
         </div>




        <div class="modal-footer">
          <input type="hidden"  name="parent_customer_id" id="parent_customer_id" value="<?=$customer_id?>" />

          <input type="button" name="update" data-customer_id="<?=$customer_id?>" value="Save" class="btn btn-primary update_linked_account_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
