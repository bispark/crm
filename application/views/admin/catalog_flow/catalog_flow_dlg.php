\<?php
/*
 * Created on March 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var name_rules = "<?= $this->config->item('catalog_flow_name_rules'); ?>";

 	var description_rules = "<?= $this->config->item('catalog_flow_description_rules'); ?>";

 </script>

 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $catalog_flow ? "Edit " : "Add " ?>Catalogue Flow</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">



          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name', $catalog_flow ? $catalog_flow->name : '')?>"
                onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
              />
              <?=info_box("info_name", 'Must be unique.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_name", form_error('name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

       <div class="row mb-3">
         <label for="description" class="col-md-4 col-lg-3 col-form-label">Description:</label>
         <div class="col-md-8 col-lg-9">
           <?= form_textarea( array(
             'name' => 'description',
                 'id'          => 'description',

               'value'       =>	$edit_action ? $catalog_flow->description : '',
                 'rows'        => '3',
                 'cols'        => '10',
                 'class' => "form-control",
                 'onblur'=>"crm.util.validate_input(this, 'description')"
           ));?>

           <?=info_box("info_description", 'Maximum 120 characters.') ?>
           <div class="clearfix"></div>
           <?=error_box("check_description", form_error('description')) ?>
           <div class="clearfix"></div>
         </div>
      </div>

      <div class="row mb-3">
        <label for="is_default" class="col-md-4 col-lg-3 col-form-label">Default:</label>
        <div class="col-md-8 col-lg-9">

          <input type="checkbox" name="is_default"  value="1" <?= $catalog_flow && $catalog_flow->is_default == VALUE_YES ?  'checked' : ''?>  /> Default

          <?=info_box("info_is_default", 'Select to make this a default catalogue flow.') ?>
          <div class="clearfix"></div>

        </div>
     </div>




         <div class="modal-footer">
           <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $catalog_flow->name : ''?>" />

           <input type="button" name="update" data-id="<?=$edit_action ? $catalog_flow->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
