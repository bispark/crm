<?php
/*
 * Created on February 01, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var customer_id_rules = "<?= $this->config->item('missed_opportunity_customer_id_rules'); ?>";
	var part_description_rules = "<?= $this->config->item('missed_opportunity_part_description_rules'); ?>";
  var phone_rules = "<?= $this->config->item('missed_opportunity_phone_rules'); ?>";
  var contact_name_rules = "<?= $this->config->item('missed_opportunity_contact_name_rules'); ?>";
  var fault_rules = "<?= $this->config->item('missed_opportunity_fault_rules'); ?>";
  var company_rules = "<?= $this->config->item('missed_opportunity_company_rules'); ?>";
  var vehicle_rules = "<?= $this->config->item('missed_opportunity_vehicle_rules'); ?>";

</script>



<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$missed_opportunity? "Edit" : "Add"?> Opportunity</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="part_description" class="col-md-4 col-lg-3 col-form-label">Part Description: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <?= form_textarea( array(
                'name' => 'part_description',
                    'id'          => 'part_description',
                   //22.11.2019 'value'       => set_value('title', $edit_action ? $answer->title : ''),
                  'value'       =>	$edit_action ? $missed_opportunity->part_description : '',
                    'rows'        => '3',
                    'cols'        => '10',
                    'class' => "form-control",
                    'onblur'=>"crm.util.validate_input(this, 'part description')"
              ));?>

              <?=info_box("info_part_description", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_part_description", form_error('part_description')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="fault" class="col-md-4 col-lg-3 col-form-label">Fault: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">
             <?= form_textarea( array(
               'name' => 'fault',
                   'id'          => 'fault',
                  //22.11.2019 'value'       => set_value('title', $edit_action ? $answer->title : ''),
                 'value'       =>	$edit_action ? $missed_opportunity->fault : '',
                   'rows'        => '2',
                   'cols'        => '10',
                   'class' => "form-control",
                   'onblur'=>"crm.util.validate_input(this, 'fault')"
             ));?>

             <?=info_box("info_fault", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_fault", form_error('fault')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

          <div class="row mb-3">
            <label for="vehicle" class="col-md-4 col-lg-3 col-form-label">Vehicle: </label>
            <div class="col-7 col-lg-4">
              <input type="text" name="vehicle" id="vehicle" class="form-control"  value="<?=set_value('vehicle', $missed_opportunity ? $missed_opportunity->vehicle : '')?>"
                onblur="crm.util.validate_input(this, 'vehicle')"
              />
              <?=info_box("info_vehicle", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_vehicle", form_error('vehicle')) ?>
              <div class="clearfix"></div>
            </div>
         </div>
         <div class="row mb-3">
           <label for="customer_id" class="col-md-4 col-lg-3 col-form-label">Customer Number: </label>
           <div class="col-7 col-lg-4">
             <input type="text" name="customer_id" id="customer_id" class="form-control"  value="<?=set_value('customer_id', $missed_opportunity  &&  $missed_opportunity->customer_id ?  $missed_opportunity->customer_id  : '')?>"
               onblur="crm.util.validate_input(this, 'customer number')"
             />
             <?=info_box("info_customer_id", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_customer_id", form_error('customer_id')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

         <div class="row mb-3">
           <label for="company" class="col-md-4 col-lg-3 col-form-label">Company: </label>
           <div class="col-7 col-lg-4">
             <input type="text" name="company" id="company" class="form-control"  value="<?=set_value('company', $missed_opportunity ? $missed_opportunity->company : '')?>"
               onblur="crm.util.validate_input(this, 'company')"
             />
             <?=info_box("info_company", 'Leave this blank to use from existing customer record.') ?>
             <div class="clearfix"></div>
             <?=error_box("check_company", form_error('company')) ?>
             <div class="clearfix"></div>
           </div>
        </div>
        <div class="row mb-3">
          <label for="contact_name" class="col-md-4 col-lg-3 col-form-label">Customer Name: </label>
          <div class="col-7 col-lg-4">
            <input type="text" name="contact_name" id="contact_name" class="form-control"  value="<?=set_value('contact_name', $missed_opportunity ? $missed_opportunity->contact_name : '')?>"
              onblur="crm.util.validate_input(this, 'customer name')"
            />
            <?=info_box("info_contact_name", 'Leave this blank to use from existing customer record') ?>
            <div class="clearfix"></div>
            <?=error_box("check_contact_name", form_error('contact_name')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="phone" class="col-md-4 col-lg-3 col-form-label">Customer Tel#: </label>
         <div class="col-7 col-lg-4">
           <input type="text" name="phone" id="phone" class="form-control"  value="<?=set_value('phone', $missed_opportunity ? $missed_opportunity->phone : '')?>"
             onblur="crm.util.validate_input(this, 'customer tel#')"
           />
           <?=info_box("info_phone", 'Leave this blank to use from existing customer record') ?>
           <div class="clearfix"></div>
           <?=error_box("check_phone", form_error('phone')) ?>
           <div class="clearfix"></div>
         </div>
      </div>






        <div class="modal-footer">

          <input type="button" name="update" data-id = "<?=$edit_action ? $missed_opportunity->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
