<div class="row mb-3">
  <label for="contact_name" class="col-md-4 col-lg-3 col-form-label">Contact Name: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="contact_name" id="contact_name" class="form-control"  value="<?=set_value('contact_name', $repair_request ? $repair_request->contact_name : '')?>"
    onblur="crm.util.validate_input(this, 'contact name')"
    />
    <?=info_box("info_contact_name", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_contact_name", form_error('contact_name')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="company" class="col-md-4 col-lg-3 col-form-label">Company: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="company" id="company" class="form-control"  value="<?=set_value('company', $repair_request ? $repair_request->company : '')?>"
    onblur="crm.util.validate_input(this, 'company')"
    />
    <?=info_box("info_company", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_company", form_error('company')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="address1" class="col-md-4 col-lg-3 col-form-label">Address (Line 1): <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="address1" id="address1" class="form-control"  value="<?=set_value('address1', $repair_request ? $repair_request->address1 : '')?>"
    onblur="crm.util.validate_input(this, 'address')"
    />
    <?=info_box("info_address1", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_address1", form_error('address1')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="address2" class="col-md-4 col-lg-3 col-form-label">Address (Line 2): <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="address2" id="address2" class="form-control"  value="<?=set_value('address2', $repair_request ? $repair_request->address2 : '')?>"
    onblur="crm.util.validate_input(this, 'address')"
    />
    <?=info_box("info_address2", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_address2", form_error('address2')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="postcode" class="col-md-4 col-lg-3 col-form-label">Postcode / Zip: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="postcode" id="postcode" class="form-control"  value="<?=set_value('postcode', $repair_request ? $repair_request->postcode : '')?>"
    onblur="crm.util.validate_input(this, 'postcode')"
    />
    <?=info_box("info_postcode", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_postcode", form_error('postcode')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="state" class="col-md-4 col-lg-3 col-form-label">County / State: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="state" id="state" class="form-control"  value="<?=set_value('state', $repair_request ? $repair_request->state : '')?>"
    onblur="crm.util.validate_input(this, 'state')"
    />
    <?=info_box("info_state", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_state", form_error('state')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="country" class="col-md-4 col-lg-3 col-form-label">Country: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="country" id="country" class="form-control"  value="<?=set_value('country', $repair_request ? $repair_request->country : '')?>"
    onblur="crm.util.validate_input(this, 'country')"
    />
    <?=info_box("info_country", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_country", form_error('country')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="phone" class="col-md-4 col-lg-3 col-form-label">Contact Phone: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="phone" id="phone" class="form-control"  value="<?=set_value('phone', $repair_request ? $repair_request->phone : '')?>"
    onblur="crm.util.validate_input(this, 'phone')"
    />
    <?=info_box("info_phone", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_phone", form_error('phone')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->

<div class="row mb-3">
  <label for="email" class="col-md-4 col-lg-3 col-form-label">Email: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="email" id="email" class="form-control"  value="<?=set_value('email', $repair_request ? $repair_request->email : '')?>"
    onblur="crm.util.validate_input(this, 'email')"
    />
    <?=info_box("info_email", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_email", form_error('email')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->
