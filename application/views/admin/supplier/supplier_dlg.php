<?php
/*
 * Created on January 08, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var email_rules = "<?= $this->config->item('supplier_email_rules'); ?>";

 	var first_name_rules = "<?= $this->config->item('supplier_first_name_rules'); ?>";
 	var last_name_rules = "<?= $this->config->item('supplier_last_name_rules'); ?>";
  var company_rules = "<?= $this->config->item('supplier_company_rules'); ?>";
  var note_rules = "<?= $this->config->item('supplier_note_rules'); ?>";
 </script>

 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $supplier ? "Edit " : "Add " ?>Supplier</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

           <div class="row mb-3">
             <label for="email" class="col-md-4 col-lg-3 col-form-label">Email: <span class="crm-required">*</span></label>
             <div class="col-md-8 col-lg-9">
               <input type="email" name="email" id="email" class="form-control"  value="<?=set_value('email', $supplier ? $supplier->email : '')?>"
                 onblur="crm.util.validate_input(this, 'email', null,{current_email: $j('input#current_email').val()})"
               />
               <?=info_box("info_email", '') ?>
               <div class="clearfix"></div>
               <?=error_box("check_email", form_error('email')) ?>
               <div class="clearfix"></div>
             </div>
          </div>

          <div class="row mb-3">
            <label for="first_name" class="col-md-4 col-lg-3 col-form-label">First Name: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="first_name" id="first_name" class="form-control"  value="<?=set_value('first_name', $supplier ? $supplier->first_name : '')?>"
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
             <input type="text" name="last_name" id="last_name" class="form-control"  value="<?=set_value('last_name', $supplier ? $supplier->last_name : '')?>"
               onblur="crm.util.validate_input(this, 'last name')"
             />
             <?=info_box("info_last_name", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_last_name", form_error('last_name')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div class="row mb-3">
          <label for="company" class="col-md-4 col-lg-3 col-form-label">Company:</label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="company" id="company" class="form-control"  value="<?=set_value('company', $supplier ? $supplier->company : '')?>"
              onblur="crm.util.validate_input(this, 'company')"
            />
            <?=info_box("info_company", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_company", form_error('company')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="note" class="col-md-4 col-lg-3 col-form-label">Note:</label>
         <div class="col-md-8 col-lg-9">
           <?= form_textarea( array(
             'name' => 'note',
                 'id'          => 'note',

               'value'       =>	$edit_action ? $supplier->note : '',
                 'rows'        => '3',
                 'cols'        => '10',
                 'class' => "form-control",
                 'onblur'=>"crm.util.validate_input(this, 'note')"
           ));?>

           <?=info_box("info_note", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_note", form_error('note')) ?>
           <div class="clearfix"></div>
         </div>
      </div>




         <div class="modal-footer">
           <input type="hidden"  name="current_email" id="current_email" value="<?=$edit_action ? $supplier->email : ''?>" />

           <input type="button" name="update" id="update_dlg_btn_<?=$edit_action ? $supplier->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
