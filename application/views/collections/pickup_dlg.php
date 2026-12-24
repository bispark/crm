<?php
/*
* Created on February 07, 2026
*
* Bispark Software Services
* www.bispark.com
*/
?>

<script >

var order_id_rules = "<?= $this->config->item('pickup_order_id_rules'); ?>";
var contact_name_rules = "<?= $this->config->item('pickup_contact_name_rules'); ?>";
var company_rules = "<?= $this->config->item('pickup_company_rules'); ?>";
var phone_rules = "<?= $this->config->item('pickup_phone_rules'); ?>";

var address1_rules = "<?= $this->config->item('pickup_address1_rules'); ?>";
var address2_rules = "<?= $this->config->item('pickup_address2_rules'); ?>";

var city_rules = "<?= $this->config->item('pickup_city_rules'); ?>";
var state_rules = "<?= $this->config->item('pickup_state_rules'); ?>";
var postcode_rules = "<?= $this->config->item('pickup_postcode_rules'); ?>";
var country_rules = "<?= $this->config->item('pickup_country_rules'); ?>";
var n_packages_rules = "<?= $this->config->item('pickup_n_packages_rules'); ?>";
var weight_kg_rules = "<?= $this->config->item('pickup_weight_kg_rules'); ?>";
var pickup_date_rules = "<?= $this->config->item('pickup_pickup_date_rules'); ?>";
var collection_reference_rules = "<?= $this->config->item('pickup_collection_reference_rules'); ?>";
var special_instruction_rules = "<?= $this->config->item('pickup_special_instruction_rules'); ?>";

</script>


<?php
  $is_standard_service_type = VALUE_NO;
  $is_express_saver_service_type = VALUE_YES;
  $is_express_service_type = VALUE_NO;

  if($edit_action) {
    if($pickup->service_type_id == Pickups::STANDARD_SERVICE) {
      $is_standard_service_type = VALUE_YES;
      $is_express_saver_service_type = VALUE_NO;
      $is_express_service_type = VALUE_NO;

    }
    else if($pickup->service_type_id == Pickups::EXPRESS_SERVICE) {
      $is_standard_service_type = VALUE_NO;
      $is_express_saver_service_type = VALUE_NO;
      $is_express_service_type = VALUE_YES;
    }

  }

 ?>

<div class="modal fade modal-lg  edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><?= $edit_action ? "Edit " : "Add " ?>Pickup</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="row mb-3">
          <label for="order_id" class="col-md-4 col-lg-3 col-form-label">Job #: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-4">
            <input type="text" name="order_id" id="order_id" class="form-control"  value="<?=set_value('order_id', $edit_action ? $pickup->order_id : $default_order_id)?>"
            onblur="crm.util.validate_input(this, 'job number'); get_address_details_for_order_id(this.value)"
            />
            <?=info_box("info_order_id", 'Input a order number.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_order_id", form_error('order_id')) ?>
            <div class="clearfix"></div>
          </div>
        </div>
        <div class="row mb-3">
          <label for="company" class="col-md-4 col-lg-3 col-form-label">Company: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-6">
            <input type="text" name="company" id="company" class="form-control"  value="<?=set_value('company', $edit_action ? $pickup->company : $default_company)?>"
            onblur="crm.util.validate_input(this, 'company')"
            />
            <?=info_box("info_company", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_company", form_error('company')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3">
          <label for="contact_name" class="col-md-4 col-lg-3 col-form-label">Contact Name: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-6">
            <input type="text" name="contact_name" id="contact_name" class="form-control"  value="<?=set_value('contact_name', $edit_action ? $pickup->contact_name : $default_contact_name)?>"
            onblur="crm.util.validate_input(this, 'contact name')"
            />
            <?=info_box("info_contact_name", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_contact_name", form_error('contact_name')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3">
          <label for="address1" class="col-md-4 col-lg-3 col-form-label">Address (1): <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-7">
            <input type="text" name="address1" id="address1" class="form-control"  value="<?=set_value('address1', $edit_action ? $pickup->address1 : $default_address1)?>"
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
          <div class="col-md-8 col-lg-7">
            <input type="text" name="address2" id="address2" class="form-control"  value="<?=set_value('address2', $edit_action ? $pickup->address2 : $default_address2)?>"
            onblur="crm.util.validate_input(this, 'address (2)')"
            />
            <?=info_box("info_address2", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_address2", form_error('address2')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3">
          <label for="city" class="col-md-4 col-lg-3 col-form-label">City: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-4">
            <input type="text" name="city" id="city" class="form-control"  value="<?=set_value('city', $edit_action ? $pickup->city : $default_city)?>"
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
            <input type="text" name="state" id="state" class="form-control"  value="<?=set_value('state', $edit_action ? $pickup->state : $default_state)?>"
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
            <input type="text" name="postcode" id="postcode" class="form-control"  value="<?=set_value('postcode', $edit_action ? $pickup->postcode : $default_postcode)?>"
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
            <input type="text" name="country" id="country" class="form-control"  value="<?=set_value('country', $edit_action ? $pickup->country : $default_country)?>"
            onblur="crm.util.validate_input(this, 'country')"
            />
            <?=info_box("info_country", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_country", form_error('country')) ?>
            <div class="clearfix"></div>
          </div>
        </div>


        <div class="row mb-3">
          <label for="phone" class="col-md-4 col-lg-3 col-form-label">Phone: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-4">
            <input type="phone" name="phone" id="phone" class="form-control"  value="<?=set_value('phone', $edit_action ? $pickup->phone : $default_phone)?>"
            onblur="crm.util.validate_input(this, 'phone')"
            />
            <?=info_box("info_phone", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_phone", form_error('phone')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3">
          <label for="n_packages" class="col-md-4 col-lg-3 col-form-label">Packages in Collection: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-2">
            <input type="text" name="n_packages" id="n_packages" class="form-control"  value="<?=set_value('n_packages', $edit_action ? $pickup->n_packages : 1)?>"
            onblur="crm.util.validate_input(this, 'number of packages')"
            />
            <?=info_box("info_n_packages", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_n_packages", form_error('n_packages')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3">
          <label for="weight_kg" class="col-md-4 col-lg-3 col-form-label">Total Weight (Kg): <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-2">
            <input type="text" name="weight_kg" id="weight_kg" class="form-control"  value="<?=set_value('weight_kg', $edit_action ? $pickup->weight_kg : 5)?>"
            onblur="crm.util.validate_input(this, 'total weight')"
            />
            <?=info_box("info_weight_kg", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_weight_kg", form_error('weight_kg')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3">
          <label for="service_type_id" class="col-md-4 col-lg-3 col-form-label">UPS Domestic Services:</label>
          <div class="col-md-8 col-lg-9">

            <div class="btn-group ms-4" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="service_type_id" value="<?=Pickups::EXPRESS_SERVICE?>" id="express_service" autocomplete="off"  <?=set_checkbox('service_type_id',Pickups::EXPRESS_SERVICE, $is_express_service_type == VALUE_YES)?> >
              <label class="btn btn-outline-primary" for="express_service">Express</label>

              <input type="radio" class="btn-check" name="service_type_id"  value="<?=Pickups::EXPRESS_SAVER_SERVICE?>" id="express_saver_service" autocomplete="off" <?=set_checkbox('service_type_id',Pickups::EXPRESS_SAVER_SERVICE, $is_express_saver_service_type == VALUE_YES)?> >
              <label class="btn btn-outline-primary" for="express_saver_service">Express Saver</label>

              <input type="radio" class="btn-check" name="service_type_id"  value="<?=Pickups::STANDARD_SERVICE?>" id="standard_service" autocomplete="off" <?=set_checkbox('service_type_id',Pickups::STANDARD_SERVICE, $is_standard_service_type == VALUE_YES)?> >
              <label class="btn btn-outline-primary" for="standard_service">Standard</label>

            </div>

            <div class="clearfix"></div>
          </div>

       </div>

        <div class="row mb-3">
          <label for="pickup_date" class="col-md-4 col-lg-3 col-form-label">Pickup Date: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-4">

              <input type="date" name="pickup_date" id="pickup_date" class="form-control"  value="<?=set_value('pickup_date', $edit_action ? get_date_formatted_ymd($pickup->pickup_date) : date('Y-m-d'))?>"
              onblur="crm.util.validate_input(this, 'pickup date')"
              />

            <?=info_box("info_pickup_date", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_pickup_date", form_error('pickup_date')) ?>
            <div class="clearfix"></div>
          </div>
        </div>


        <div class="row mb-3">
          <label for="hr_earliest" class="col-md-4 col-lg-3 col-form-label">Pickup Time: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-6">
            <div class="d-flex justify-content-between align-items-center">

              <label for="hr_earliest" class="col-md-4 col-lg-2 col-form-label">Earliest:</label>
              <select name="hr_earliest" id="hr_earliest"  class="form-select" >
                <?php /* for ($i=1; $i <= 24; $i++): ?>
                  <?php $selected_hour = $edit_action && $pickup->hr_earliest ? $pickup->hr_earliest: $default_hr_earliest_utc ?>
                  <?php $label = ($i > 12) ?  get_2_digit_format($i - 12). " PM" : str_pad($i,2,"0",STR_PAD_LEFT). " AM"; ?>
                  <option  <?=set_select("hr_earliest",$i, $i == $selected_hour)?> value="<?=$i?>"><?=$label?></option>
                <?php endfor; */?>
                <?php foreach (get_utc_hour_uk_label_assoc() as $utc_hr => $uk_hr_label): ?>
                  <?php $selected_hour = $edit_action && $pickup->hr_earliest ? $pickup->hr_earliest: $default_hr_earliest_utc ?>
                  <option  <?=set_select("hr_earliest",$utc_hr, $utc_hr == $selected_hour)?> value="<?=$utc_hr?>"><?=$uk_hr_label?></option>
                <?php endforeach;?>

               </select>

               <select name="min_earliest" id="min_earliest"  class="form-select ms-5" >
                 <?php for ($i=0; $i < 60; $i = $i+5): ?>
                   <?php $selected_min = $edit_action && $pickup->min_earliest ? $pickup->min_earliest: $default_min_earliest ?>
                   <?php $label =  get_2_digit_format($i); ?>
                   <option  <?= set_select("min_earliest",$i, $i == $selected_min)?> value="<?=$i?>"><?=$label?></option>
                 <?php endfor; ?>

                </select>

           </div>

           <div class="d-flex justify-content-between align-items-center mt-3">

             <label for="hr_latest" class="col-md-4 col-lg-2 col-form-label">Latest: </label>
             <select name="hr_latest" id="hr_latest"  class="form-select" >
               <?php /*for ($i=1; $i <= 24; $i++): ?>
                 <?php $selected_hour = $edit_action && $pickup->hr_latest ? $pickup->hr_latest: $default_hr_latest_utc ?>
                 <?php $label = ($i > 12) ?  get_2_digit_format($i - 12). " PM" : str_pad($i,2,"0",STR_PAD_LEFT). " AM"; ?>
                 <option  <?= set_select("hr_latest",$i, $i == $selected_hour)?> value="<?=$i?>"><?=$label?></option>
               <?php endfor; */ ?>

               <?php foreach (get_utc_hour_uk_label_assoc() as $utc_hr => $uk_hr_label): ?>
                 <?php $selected_hour = $edit_action && $pickup->hr_latest ? $pickup->hr_latest: $default_hr_latest_utc ?>
                 <option  <?= set_select("hr_latest",$utc_hr, $utc_hr == $selected_hour)?> value="<?=$utc_hr?>"><?=$uk_hr_label?></option>
               <?php endforeach ?>

              </select>

              <select name="min_latest" id="min_latest"  class="form-select ms-5" >
                <?php for ($i=0; $i < 60; $i = $i+5): ?>
                  <?php $selected_min = $edit_action && $pickup->min_latest ? $pickup->min_latest: $default_min_latest ?>
                  <?php $label =  get_2_digit_format($i); ?>
                  <option <?= set_select("min_latest",$i, $i == $selected_min)?> value="<?=$i?>"><?=$label?></option>
                <?php endfor; ?>

               </select>


          </div>


            <div class="clearfix"></div>
          </div>
        </div>


        <div class="row mb-3">
          <label for="state" class="col-md-4 col-lg-3 col-form-label">Collection Reference: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-4">
            <input type="text" name="collection_reference" id="collection_reference" class="form-control"  value="<?=set_value('collection_reference', $edit_action ? $pickup->collection_reference : $default_collection_reference)?>"
            onblur="crm.util.validate_input(this, 'collection reference')"
            />
            <?=info_box("info_collection_reference", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_collection_reference", form_error('collection_reference')) ?>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="row mb-3">
            <label for="special_instruction" class="col-md-4 col-lg-3 col-form-label">Instructions for the Driver: </label>
            <div class="">
              <?= form_textarea( array(
                'name' => 'special_instruction',
                    'id'          => 'special_instruction',
                  'value'       =>	$edit_action ? $pickup->special_instruction : '',
                    'rows'        => '3',
                    'cols'        => '7',
                    'class' => "form-control",
                    'onblur'=>"crm.util.validate_input(this, 'special instruction')"
              ));?>

              <?=info_box("info_special_instruction", 'Max 500 characters.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_special_instruction", form_error('special_instruction')) ?>
              <div class="clearfix"></div>
            </div>

       </div>

          <?php show_errors($errors)?>

        <div class="modal-footer">

          <input type="button" name="update" data-id="<?=$edit_action ? $pickup->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn_pickup" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
