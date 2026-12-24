<script >

 	var customer_id_rules = "<?= $this->config->item('callback_note_customer_id_rules'); ?>";
	var company_rules = "<?= $this->config->item('callback_note_company_rules'); ?>";
	var contact_name_rules = "<?= $this->config->item('callback_note_contact_name_rules'); ?>";
  var phone_rules = "<?= $this->config->item('callback_note_phone_rules'); ?>";
  var email_rules = "<?= $this->config->item('callback_note_email_rules'); ?>";
	var text_rules = "<?= $this->config->item('callback_note_text_rules'); ?>";


</script>
<?php



$is_by_customer_id_checked = true;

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
          <div class="btn-group" role="group" aria-label="callback note by customer number or by lead info">
            <input type="radio" class="btn-check" name="callback_note_option" value="<?=CALLBACK_NOTE_BY_CUSTOMER_ID?>" id="by_customer_number" autocomplete="off"
            onclick="show_customer_number_block()" <?=$is_by_customer_id_checked ? 'checked' : ''?>>
            <label class="btn btn-outline-primary" for="by_customer_number">By Customer Number</label>

            <input type="radio" class="btn-check" name="callback_note_option"  value="<?=CALLBACK_NOTE_BY_LEAD_INFO?>" id="by_lead_info" autocomplete="off"
            onclick="show_lead_info_block()" <?=!$is_by_customer_id_checked ? 'checked' : ''?>>
            <label class="btn btn-outline-primary" for="by_lead_info">By Lead Info</label>
          </div>
        </div>


        <div class="row mb-3" id="callback_note-customer-number-block" style="display:<?=$is_by_customer_id_checked ? 'block': 'none'?>">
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

        <div class="row mb-3 callback_note-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
          <label for="company" class="col-md-4 col-lg-6 col-form-label">Company: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9 " >
            <input type="text" name="company" id="company" class="form-control crm-search-input" placeholder="" value="<?=set_value('company') ?>"
            onblur="crm.util.validate_input(this, 'company')"
            >
            <?=info_box("info_company", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_company", form_error('company')) ?>
            <div class="clearfix"></div>
          </div>
        </div>
        <div class="row mb-3 callback_note-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
          <label for="contact_name" class="col-md-4 col-lg-6 col-form-label">Contact Name: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9 " >
            <input type="text" name="contact_name"  class="form-control crm-search-input " placeholder="" value="<?=set_value('contact_name') ?>"
            onblur="crm.util.validate_input(this, 'contact name')"
            >
            <?=info_box("info_contact_name", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_contact_name", form_error('contact_name')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3  callback_note-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
          <label for="phone" class="col-md-4 col-lg-6 col-form-label">Phone: <span class="crm-required">*</span></label>

          <div class="col-md-8 col-lg-9" >
            <input type="text" name="phone"  class="form-control crm-search-input " placeholder=""  value="<?=set_value('phone') ?>"
            onblur="crm.util.validate_input(this, 'phone')"
            >
            <?=info_box("info_phone", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_phone", form_error('phone')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3  callback_note-customer-details"  style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
          <label for="email" class="col-md-4 col-lg-6 col-form-label">Email: <span class="crm-required">*</span></label>


          <div class="col-md-8 col-lg-9">
            <input type="text" name="email" class="form-control crm-search-input " placeholder="" value="<?=set_value('email') ?>"
            onblur="crm.util.validate_input(this, 'email')"
            >
            <?=info_box("info_email", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_email", form_error('email')) ?>
            <div class="clearfix"></div>
          </div>

        </div>  <!--end of row -->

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
          <input type="button" name="update"  data-id=""   value="Save" class="btn btn-primary update_callback_note_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
