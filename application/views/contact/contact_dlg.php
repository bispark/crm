<?php
/*
 * Created on May 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var email_rules = "<?= $this->config->item('contact_email_rules'); ?>";

 	var first_name_rules = "<?= $this->config->item('contact_first_name_rules'); ?>";
 	var last_name_rules = "<?= $this->config->item('contact_last_name_rules'); ?>";
  var company_rules = "<?= $this->config->item('contact_company_rules'); ?>";
  var phone_rules = "<?= $this->config->item('contact_phone_rules'); ?>";

  var address1_rules = "<?= $this->config->item('contact_address1_rules'); ?>";
  var address2_rules = "<?= $this->config->item('contact_address2_rules'); ?>";

  var city_rules = "<?= $this->config->item('contact_city_rules'); ?>";
  var state_rules = "<?= $this->config->item('contact_state_rules'); ?>";
  var postcode_rules = "<?= $this->config->item('contact_postcode_rules'); ?>";
  var country_rules = "<?= $this->config->item('contact_country_rules'); ?>";


 </script>

 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $contact ? "Edit " : "Add " ?>Contact</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

           <div class="row mb-3">
             <label for="phone" class="col-md-4 col-lg-3 col-form-label">Phone: <span class="crm-required">*</span></label>
             <div class="col-md-8 col-lg-9">
               <input type="phone" name="phone" id="phone" class="form-control"  value="<?=set_value('phone', $contact ? $contact->phone : $default_phone)?>"
                 onblur="crm.util.validate_input(this, 'phone', null,{current_phone: $j('input#current_phone').val()})"
               />
               <?=info_box("info_phone", '') ?>
               <div class="clearfix"></div>
               <?=error_box("check_phone", form_error('phone')) ?>
               <div class="clearfix"></div>
             </div>
          </div>

           <div class="row mb-3">
             <label for="email" class="col-md-4 col-lg-3 col-form-label">Email: <span class="crm-required"></span></label>
             <div class="col-md-8 col-lg-9">
               <input <?= $contact && $contact->can_delete == VALUE_NO ? 'readonly' : ''?> type="email" name="email" id="email" class="form-control"  value="<?=set_value('email', $contact ? $contact->email : '')?>"
                 onblur="crm.util.validate_input(this, 'email', null,{current_email: $j('input#current_email').val()})"
               />
               <?=info_box("info_email", '')?>

               <div class="clearfix"></div>
               <?=error_box("check_email", form_error('email')) ?>
               <div class="clearfix"></div>
             </div>
          </div>

          <div class="row mb-3">
            <label for="first_name" class="col-md-4 col-lg-3 col-form-label">First Name: <span class="crm-required"></span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="first_name" id="first_name" class="form-control"  value="<?=set_value('first_name', $contact ? $contact->first_name : '')?>"
                onblur="crm.util.validate_input(this, 'first name')"
              />
              <?=info_box("info_first_name", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_first_name", form_error('first_name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>
         <div class="row mb-3">
           <label for="last_name" class="col-md-4 col-lg-3 col-form-label">Last Name:</label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="last_name" id="last_name" class="form-control"  value="<?=set_value('last_name', $contact ? $contact->last_name : '')?>"
               onblur="crm.util.validate_input(this, 'last name')"
             />
             <?=info_box("info_last_name", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_last_name", form_error('last_name')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

         <?=$search_block?>
    

        <div class="row mb-3">
          <label for="company" class="col-md-4 col-lg-3 col-form-label">Company:</label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="company" id="company" class="form-control"  value="<?=set_value('company', $contact ? $contact->company : '')?>"
              onblur="crm.util.validate_input(this, 'company')"
            />
            <?=info_box("info_company", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_company", form_error('company')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="address1" class="col-md-4 col-lg-3 col-form-label">Address (1): <span class="crm-required"></span></label>
         <div class="col-md-8 col-lg-9">
           <input type="text" name="address1" id="address1" class="form-control"  value="<?=set_value('address1', $contact ? $contact->address1 : '')?>"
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
        <div class="col-md-8 col-lg-9">
          <input type="text" name="address2" id="address2" class="form-control"  value="<?=set_value('address2', $contact ? $contact->address2 : '')?>"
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
         <input type="text" name="city" id="city" class="form-control"  value="<?=set_value('city', $contact ? $contact->city : '')?>"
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
        <input type="text" name="state" id="state" class="form-control"  value="<?=set_value('state', $contact ? $contact->state : '')?>"
          onblur="crm.util.validate_input(this, 'state')"
        />
        <?=info_box("info_state", '') ?>
        <div class="clearfix"></div>
        <?=error_box("check_state", form_error('state')) ?>
        <div class="clearfix"></div>
      </div>
   </div>
   <div class="row mb-3">
     <label for="postcode" class="col-md-4 col-lg-3 col-form-label">Postcode: <span class="crm-required"></span></label>
     <div class="col-md-4 col-lg-4">
       <input type="text" name="postcode" id="postcode" class="form-control"  value="<?=set_value('postcode', $contact ? $contact->postcode : '')?>"
         onblur="crm.util.validate_input(this, 'postcode')"
       />
       <?=info_box("info_postcode", '') ?>
       <div class="clearfix"></div>
       <?=error_box("check_postcode", form_error('postcode')) ?>
       <div class="clearfix"></div>

     </div>
  </div>
  <div class="row mb-3">
    <label for="country" class="col-md-4 col-lg-3 col-form-label">Country: <span class="crm-required"></span></label>
    <div class="col-md-8 col-lg-4">
      <input type="text" name="country" id="country" class="form-control"  value="<?=set_value('country', $contact ? $contact->country : '')?>"
        onblur="crm.util.validate_input(this, 'country')"
      />
      <?=info_box("info_country", '') ?>
      <div class="clearfix"></div>
      <?=error_box("check_country", form_error('country')) ?>
      <div class="clearfix"></div>
    </div>
 </div>







         <div class="modal-footer">
           <input type="hidden"  name="current_email" id="current_email" value="<?=$edit_action ? $contact->email : ''?>" />
           <input type="hidden"  name="current_phone" id="current_phone" value="<?=$edit_action ? $contact->phone : ''?>" />

           <input type="button" name="update" data-id="<?=$edit_action ? $contact->id : '' ?>" value="Save" class="btn btn-primary update_contact_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
