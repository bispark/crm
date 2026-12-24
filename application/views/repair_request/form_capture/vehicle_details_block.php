<div class="row mb-3">
  <label for="make" class="col-md-4 col-lg-3 col-form-label">Vehicle Make: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="make" id="make" class="form-control"  value="<?=set_value('make', $repair_request && isset($repair_request->make) ? $repair_request->make  : '')?>"
    onblur="crm.util.validate_input(this, 'make')"
    />
    <?=info_box("info_make", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_make", form_error('make')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->



<div class="row mb-3">
  <label for="model" class="col-md-4 col-lg-3 col-form-label">Vehicle Model: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="model" id="model" class="form-control"  value="<?=set_value('model',  $repair_request && isset($repair_request->model) ? $repair_request->model  : '')?>"
    onblur="crm.util.validate_input(this, 'model')"
    />
    <?=info_box("info_model", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_model", form_error('model')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->


<div class="row mb-3">
  <label for="reg_number" class="col-md-4 col-lg-3 col-form-label">Vehicle Reg Number: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="reg_number" id="reg_number" class="form-control"  value="<?=set_value('reg_number',  $repair_request && isset($repair_request->reg_number) ? $repair_request->reg_number  : '')?>"
    onblur="crm.util.validate_input(this, 'reg_number')"
    />
    <?=info_box("info_reg_number", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_reg_number", form_error('reg_number')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->



<div class="row mb-3">
  <label for="chassis_number" class="col-md-4 col-lg-3 col-form-label">Vehicle Chassis Number: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <input type="text" name="chassis_number" id="chassis_number" class="form-control"  value="<?=set_value('chassis_number',  $repair_request && isset($repair_request->chassis_number) ? $repair_request->chassis_number  : '')?>"
    onblur="crm.util.validate_input(this, 'chassis_number')"
    />
    <?=info_box("info_chassis_number", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_chassis_number", form_error('chassis_number')) ?>
    <div class="clearfix"></div>
  </div>
</div> <!--end of row -->
