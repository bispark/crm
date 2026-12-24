<?php
/*
 * Created on February 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
    var emails_rules = "<?= $this->config->item('campaign_emails_rules'); ?>";

</script>



<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"> Add Recipients Emails </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php show_errors($errors)?>

          <div class="row mb-3">
            <div class="row mb-3">
                <label for="emails" class="form-label">Recipients Emails: <span class="crm-required">*</span></label>
                <?php
                $args = array(
                  'name' => 'emails',
                      'id'          => 'emails',
                    'value'       =>	$emails,
                      'rows'        => '3',
                      'cols'        => '7',
                      'class' => "form-control",
                      'onblur'=>"crm.util.validate_input(this, 'emails')"
                );

                ?>
                <div class="">
                  <?= form_textarea( $args);?>

                  <?=info_box("info_emails", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_emails", form_error('emails')) ?>
                  <div class="clearfix"></div>
                </div>

           </div>
         </div>




        <div class="modal-footer">

          <input type="button" name="update" data-campaign_id="<?=$campaign->id?>" value="Save" class="btn btn-primary update_emails_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
