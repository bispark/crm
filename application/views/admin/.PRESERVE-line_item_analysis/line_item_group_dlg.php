\<?php
/*
 * Created on April 17, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
   var name_rules = "<?= $this->config->item('line_item_group_name_rules'); ?>";

 </script>


 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $line_item_group ? "Edit " : "Add " ?>Line Item Group</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

           <div class="row mb-3">
             <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
             <div class="col-md-8 col-lg-9">
               <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name', $line_item_group ? $line_item_group->name : '')?>"
                 onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
               />
               <?=info_box("info_name", 'Must be unique. Max. 30 characters.') ?>
               <div class="clearfix"></div>
               <?=error_box("check_name", form_error('name')) ?>
               <div class="clearfix"></div>
             </div>
          </div>

           <div class="row mb-3">
             <label for="vehicle_type" class="col-md-4 col-lg-3 col-form-label">Vehicle Makes:</label>
             <div class="col-md-8 col-lg-9">
               <?php foreach ($vehicle_types as $vehicle_type): ?>
                 <?php $checked = in_array( $vehicle_type, $line_item_group_vehicle_types) ? 'checked' : ''; ?>
                 <input class="me-2" type="checkbox" name="vehicle_type[]"   value="<?=$vehicle_type?>" <?=$checked?> /><?=$vehicle_type?><br>
               <?php endforeach; ?>



               <?=info_box("info_vehicle_type", "") ?>
               <div class="clearfix"></div>

             </div>
          </div>









         <div class="modal-footer">

           <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $line_item_group->name : ''?>" />


           <input type="button" name="update" data-id="<?=isset($line_item_group )? $line_item_group->id: ''?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
