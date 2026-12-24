<?php
/*
 * Created on September 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
  var note_rules = "<?= $this->config->item('automated_lapsed_enquiry_note_rules'); ?>";

</script>



<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Enquiry Note </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php show_errors($errors)?>

          <div class="row mb-3">
              <label for="text" class="form-label">Note: <span class="crm-required"></span></label>
              <div class="">
                <?= form_textarea( array(
                  'name' => 'note',
                      'id'          => 'note',
                    'value'       =>	$edit_action ? $enquiry->note : '',
                      'rows'        => '3',
                      'cols'        => '12',
                      'class' => "form-control",
                      'onblur'=>"crm.util.validate_input(this, 'text')"
                ));?>

                <?=info_box("info_text", 'Max. 1000 characters.') ?>
                <div class="clearfix"></div>
                <?=error_box("check_text", form_error('text')) ?>
                <div class="clearfix"></div>
              </div>

         </div>



        <div class="modal-footer">



          <input type="button" name="update" data-enquiry_id="<?=$enquiry->id?>" value="Save" class="btn btn-primary update_lapsed_enquiry_note_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
