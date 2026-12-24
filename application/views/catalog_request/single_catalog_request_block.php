
<?=$search_block?>


<div class="row mb-3">
  <label for="cemc_id" class="col-md-4 col-lg-3 col-form-label">Customer (or Enquiry / Marketing Lead / Contact) Id: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="cemc_id" name="cemc_id" id="cemc_id" class="form-control"  value="<?=set_value('cemc_id', $cemc_id && $cemc_id !='0' ? $cemc_id : '')?>"
    onblur="crm.util.validate_input(this, 'customer /enquiry /marketing lead / contact Id')"
    />
    <?=info_box("info_cemc_id", 'e.g. 1039, E00029, M00004, CN00018') ?>
    <div class="clearfix"></div>
    <?=error_box("check_cemc_id", form_error('cemc_id')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="name_prefix" class="col-md-4 col-lg-3 col-form-label">Title: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-2">
    <input type="text" name="name_prefix" id="name_prefix" class="form-control"  value="<?=set_value('name_prefix', $catalog_request ? $catalog_request->name_prefix : '')?>"
    onblur="crm.util.validate_input(this, 'title')"
    />

    <?=info_box("info_name_prefix", 'Mr., Mrs...') ?>
    <div class="clearfix"></div>
    <?=error_box("check_name_prefix", form_error('name_prefix')) ?>
    <div class="clearfix"></div>
  </div>
</div>



<div class="row mb-3">
  <label for="first_name" class="col-md-4 col-lg-3 col-form-label">First Name: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="first_name" id="first_name" class="form-control"  value="<?=set_value('first_name', $catalog_request ? $catalog_request->first_name : '')?>"
    onblur="crm.util.validate_input(this, 'first name')"
    />

    <?=info_box("info_first_name", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_first_name", form_error('first_name')) ?>
    <div class="clearfix"></div>
  </div>
</div>
<div class="row mb-3">
  <label for="last_name" class="col-md-4 col-lg-3 col-form-label">Last Name: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="last_name" id="last_name" class="form-control"  value="<?=set_value('last_name', $catalog_request ? $catalog_request->last_name : '')?>"
    onblur="crm.util.validate_input(this, 'last name')"
    />
    <?=info_box("info_last_name", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_last_name", form_error('last_name')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="company" class="col-md-4 col-lg-3 col-form-label">Company: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-6">
    <input type="text" name="company" id="company" class="form-control"  value="<?=set_value('company', $catalog_request ? $catalog_request->company : '')?>"
    onblur="crm.util.validate_input(this, 'company')"
    />
    <?=info_box("info_company", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_company", form_error('company')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="address1" class="col-md-4 col-lg-3 col-form-label">Address (1): <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-6">
    <input type="text" name="address1" id="address1" class="form-control"  value="<?=set_value('address1', $catalog_request ? $catalog_request->address1 : '')?>"
    onblur="crm.util.validate_input(this, 'address (1)')"
    />
    <?=info_box("info_address1", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_address1", form_error('address1')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="address2" class="col-md-4 col-lg-3 col-form-label">Address (2):</label>
  <div class="col-md-8 col-lg-6">
    <input type="text" name="address2" id="address2" class="form-control"  value="<?=set_value('address2', $catalog_request ? $catalog_request->address2 : '')?>"
    onblur="crm.util.validate_input(this, 'address (2)')"
    />
    <?=info_box("info_address2", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_address2", form_error('address2')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="city" class="col-md-4 col-lg-3 col-form-label">City: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="city" id="city" class="form-control"  value="<?=set_value('city', $catalog_request ? $catalog_request->city : '')?>"
    onblur="crm.util.validate_input(this, 'city')"
    />
    <?=info_box("info_city", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_city", form_error('city')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="state" class="col-md-4 col-lg-3 col-form-label">State:</label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="state" id="state" class="form-control"  value="<?=set_value('state', $catalog_request ? $catalog_request->state : '')?>"
    onblur="crm.util.validate_input(this, 'state')"
    />
    <?=info_box("info_state", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_state", form_error('state')) ?>
    <div class="clearfix"></div>
  </div>
</div>
<div class="row mb-3">
  <label for="postcode" class="col-md-4 col-lg-3 col-form-label">Postcode: <span class="crm-required">*</span></label>
  <div class="col-md-4 col-lg-4">
    <input type="text" name="postcode" id="postcode" class="form-control"  value="<?=set_value('postcode', $catalog_request ? $catalog_request->postcode : '')?>"
    onblur="crm.util.validate_input(this, 'postcode')"
    />
    <?=info_box("info_postcode", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_postcode", form_error('postcode')) ?>
    <div class="clearfix"></div>

  </div>
</div>
<div class="row mb-3">
  <label for="country" class="col-md-4 col-lg-3 col-form-label">Country: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="country" id="country" class="form-control"  value="<?=set_value('country', $catalog_request ? $catalog_request->country : '')?>"
    onblur="crm.util.validate_input(this, 'country')"
    />
    <?=info_box("info_country", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_country", form_error('country')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="template_id" class="col-md-4 col-lg-3 col-form-label">Template: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <?php $selected_template_id = $catalog_request ? $catalog_request->template_id : ''; ?>

    <select name="template_id[]" id= "template_id" size="5" class="form-select" aria-label="" <?=$edit_action ? "": "multiple" ?> >
      <?php foreach ($templates as $template): ?>

        <option  value="<?=$template->id?>|<?=$template->name?>" <?= set_select("template_id[]", $template->id."|".$template->name, $catalog_request ? $catalog_request->template_id : '')?>><?=$template->name?></option>
    <?php /*
        <option  value="<?=$template->id?>|<?=$template->name?>" <?=$selected_template_id == $template->id ? "selected" : ""?>><?=$template->name?></option>
*/ ?>
      <?php endforeach; ?>


    </select>
    <?=info_box("info_template_id", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_template_id", form_error('template_id[]')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="internal_reference" class="col-md-4 col-lg-3 col-form-label">Internal Reference:</label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="internal_reference" id="internal_reference" class="form-control"  value="<?=set_value('internal_reference', $catalog_request ? $catalog_request->internal_reference : '')?>"
    onblur="crm.util.validate_input(this, 'internal reference')"
    />
    <?=info_box("info_internal_reference", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_internal_reference", form_error('internal_reference')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="reason" class="col-md-4 col-lg-3 col-form-label">Reason: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <?php $selected_reason = $catalog_request ? $catalog_request->reason : ''; ?>

    <select name="reason" id= "reason"  class="form-select" aria-label="" >
      <?php foreach ($reasons as $reason): ?>
        <option  value="<?=$reason?>" <?=$selected_reason == $reason? "selected" : ""?>><?=$reason?></option>
      <?php endforeach; ?>


    </select>
    <?=info_box("info_reason", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_reason", form_error('reason')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="is_first_class" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
  <div class="col-md-8 col-lg-4">
    <input  type="checkbox" name="is_first_class" id="is_first_class"   value="1"   <?=$catalog_request && $catalog_request->is_first_class == VALUE_YES  ? 'checked': '' ?>  /> First class
    <?=info_box("info_is_first_class", 'Select to request first class mail.') ?>
    <div class="clearfix"></div>
    <?=error_box("check_is_first_class", form_error('is_first_class')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="phone" class="col-md-4 col-lg-3 col-form-label">Caller ID:</label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="phone" id="phone" class="form-control"  value="<?=set_value('phone', $catalog_request ? $catalog_request->phone : '')?>"
      onblur="crm.util.validate_input(this, 'caller id')"
    />
    <?=info_box("info_phone", 'Caller phone number.') ?>
    <div class="clearfix"></div>
    <?=error_box("check_phone", form_error('phone')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="modal-footer">

  <input type="button" name="update" data-id="<?=$edit_action ? $catalog_request->id : '' ?>" value="Save" class="btn btn-primary update_single_catalog_request_dlg_btn" /> &nbsp;
  <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
</div>
