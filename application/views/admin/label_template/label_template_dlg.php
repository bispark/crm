<?php
/*
 * Created on December 19, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script>
  var name_rules =  "<?= $edit_action ? $this->config->item('label_template_edit_name_rules') : $this->config->item('label_template_name_rules'); ?>";
	var product_name_rules = "<?= $this->config->item('label_template_product_name_rules'); ?>";
  var part_number_rules = "<?= $edit_action ? $this->config->item('label_template_edit_part_number_rules') : $this->config->item('label_template_part_number_rules'); ?>";
  var qrcode_path_rules = "<?= $this->config->item('label_template_qrcode_path_rules'); ?>";

</script>




<div class="modal fade modal-lg edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Label Template</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name' , $label_template ? $label_template->name : '')?>"
                onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
              />
              <?=info_box("info_name", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_name", form_error('name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="part_number" class="col-md-4 col-lg-3 col-form-label">Part Number: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="part_number" id="part_number" class="form-control"  value="<?=set_value('part_number', $label_template ? $label_template->part_number : '')?>"
               onblur="crm.util.validate_input(this, 'part number',  null,{current_part_number: $j('input#current_part_number').val()}); update_product_name(this.value)"
             />
             <?=info_box("info_part_number",  'Max 30 characters.') ?>
             <div class="clearfix"></div>
             <?=error_box("check_part_number", form_error('part_number')) ?>
             <div class="clearfix"></div>
           </div>
        </div>




         <div class="row mb-3">
           <label for="product_name"  class="col-md-4 col-lg-3 col-form-label">Product Name: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="product_name" id="product_name" class="form-control"  value="<?=set_value('product_name', $label_template ? $label_template->product_name : '')?>"
               onblur="crm.util.validate_input(this, 'product name')"
             />
             <?=info_box("info_product_name", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_product_name", form_error('product_name')) ?>
             <div class="clearfix"></div>
           </div>
        </div>



         <div class="row mb-3">
           <label for="qrcode_path" class="col-md-4 col-lg-3 col-form-label">QR Code Path: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="qrcode_path" id="qrcode_path" class="form-control"  value="<?=set_value('qrcode_path', $label_template ? $label_template->qrcode_path : '')?>"
               onblur="crm.util.validate_input(this, 'QR code path')"
             />
             <?=info_box("info_qrcode_path", 'Max 500 characters.') ?>
             <div class="clearfix"></div>
             <?=error_box("check_qrcode_path", form_error('qrcode_path')) ?>
             <div class="clearfix"></div>
           </div>
        </div>


        <div class="modal-footer">
          <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $label_template->name : ''?>" />
          <input type="hidden"  name="current_part_number" id="current_part_number" value="<?=$edit_action ? $label_template->part_number : ''?>" />
          <input type="button" name="update" data-id="<?=$edit_action ? $label_template->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
