<?php
/*
 * Created on April 07, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var email_rules = "<?= $this->config->item('send_repair_request_email_rules'); ?>";
</script>


<div class="modal fade modal edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Send UPS Label</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="email" class="col-md-4 col-lg-3 col-form-label">Email: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="email" id="email" class="form-control"  value="<?=set_value('email', $default_customer_email ? $default_customer_email : '')?>"
                onblur="crm.util.validate_input(this, 'email')"
              />
              <?=info_box("info_email", 'Email address for sending UPS Label.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_email", form_error('email')) ?>
              <div class="clearfix"></div>
            </div>
         </div>







        <div class="modal-footer">


          <input type="button" name="update" data-order_id="<?=$repair_request->order_id?>"  value="Send" class="btn btn-primary update_send_repair_request_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
