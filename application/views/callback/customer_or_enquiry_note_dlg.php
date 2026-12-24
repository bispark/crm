<script >

 	var customer_id_rules = "<?= $this->config->item('callback_note_customer_id_rules'); ?>";
	var enquiry_id_rules = "<?= $this->config->item('callback_note_enquiry_id_rules'); ?>";

	var text_rules = "<?= $this->config->item('callback_note_text_rules'); ?>";

</script>

<?php
$is_customer_note = $tab_type == 'CUSTOMER_NOTES';
?>

<?php show_errors($errors)?>

<div class="modal fade   edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Callback Note</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="row mb-3 ">
          <div class="btn-group" role="group" aria-label="callback note by customer number or by enquiry id">
            <input type="radio" class="btn-check" name="callback_note_option" value="<?=CALLBACK_NOTE_BY_CUSTOMER_ID?>" id="by_customer_number" autocomplete="off"
            onclick="show_customer_number_block()" <?= $is_customer_note ? 'checked' : ''?>>
            <label class="btn btn-outline-primary" for="by_customer_number">By Customer Number</label>

            <input type="radio" class="btn-check" name="callback_note_option"  value="<?=CALLBACK_NOTE_BY_ENQUIRY_ID?>" id="by_enquiry_id" autocomplete="off"
            onclick="show_enquiry_id_block()" <?=!$is_customer_note ? 'checked' : ''?>>
            <label class="btn btn-outline-primary" for="by_enquiry_id">By Enquiry Id</label>
          </div>
        </div>


        <div class="row mb-3" id="callback_note-customer-number-block" style="display:<?=$is_customer_note ? 'block': 'none'?>">
          <label for="customer_id" class="col-md-4 col-lg-6 col-form-label">Customer Number: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9 " >
            <input type="text" name="customer_id" id="customer_id" class="form-control crm-search-input"  placeholder="" value="<?=set_value('customer_id') ?>"
            onblur="crm.util.validate_input(this, 'customer number')" />
            <?=info_box("info_customer_id", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_customer_id", form_error('customer_id')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3" id="callback_note-enquiry-id-block" style="display:<?=!$is_customer_note ? 'block': 'none'?>">
          <label for="enquiry_id" class="col-md-4 col-lg-6 col-form-label">Enquiry Id: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9 " >
            <input type="text" name="enquiry_id" id="enquiry_id" class="form-control crm-search-input"  placeholder="" value="<?=set_value('customer_id') ?>"
            onblur="crm.util.validate_input(this, 'enquiry number')" />
            <?=info_box("info_enquiry_id", 'e.g., E00026') ?>
            <div class="clearfix"></div>
            <?=error_box("check_enquiry_id", form_error('enquiry_id')) ?>
            <div class="clearfix"></div>
          </div>
        </div>







        <div class="row mb-3">
            <label for="text" class="form-label">Note Text: <span class="crm-required">*</span></label>
            <div class="">
              <?= form_textarea( array(
                'name' => 'text',
                    'id'          => 'text',
                  'value'       =>	 '',
                    'rows'        => '3',
                    'cols'        => '12',
                    'class' => "form-control",
                    'onblur'=>"crm.util.validate_input(this, 'text')"
              ));?>

              <?=info_box("info_text", 'Max. 2000 characters.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_text", form_error('text')) ?>
              <div class="clearfix"></div>
            </div>

       </div>

        <div class="row mb-3">
          <div  class="mb-3 ">
            <input type="checkbox" name="callback_required"  value="1" checked /> Call back required

            <?=info_box("info_callback_required", '') ?>
            <div class="clearfix"></div>
          </div>
        </div>


        <div class="modal-footer">
          <input type="button" name="update"  data-id=""   value="Save" class="btn btn-primary update_customer_or_enquiry_callback_note_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
