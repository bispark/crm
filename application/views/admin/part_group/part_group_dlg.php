\<?php
/*
 * Created on September 02, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var name_rules = "<?= $this->config->item('part_group_name_rules'); ?>";

 </script>

 <?php
 $is_primary_group = VALUE_YES; $is_secondary_group = VALUE_NO;

 if($part_group) {
   if($part_group->type_id == Part_groups::TYPE_PRIMARY) {
     $is_primary_group = VALUE_YES;
   }
   else if($part_group->type_id == Part_groups::TYPE_SECONDARY) {
     $is_secondary_group = VALUE_YES;
   }

 }

 ?>

 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $part_group ? "Edit " : "Add " ?>Part Group</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">



          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name', $part_group ? $part_group->name : '')?>"
                onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
              />
              <?=info_box("info_name", 'Must be unique. Max. 30 characters.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_name", form_error('name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">

           <label for="type_id" class="col-md-4 col-lg-2 col-form-label">Type:</label>
           <div class="col-md-8 col-lg-10">

             <div class="btn-group ms-md-5" role="group" aria-label="Basic radio toggle button group">
               <input type="radio" class="btn-check" name="type_id" value="<?=Part_groups :: TYPE_PRIMARY?>" id="btnradio_primary" autocomplete="off" <?= $is_primary_group == VALUE_YES?  'checked' : ''?>>
               <label class="btn btn-outline-primary" for="btnradio_primary"><?=get_part_group_type_label(Part_groups::TYPE_PRIMARY)?></label>


               <input type="radio" class="btn-check" name="type_id"  value="<?=Part_groups :: TYPE_SECONDARY?>" id="btnradio_secondary" autocomplete="off" <?= $is_secondary_group == VALUE_YES?  'checked' : ''?>>
               <label class="btn btn-outline-primary" for="btnradio_secondary"><?=get_part_group_type_label(Part_groups::TYPE_SECONDARY)?></label>

             </div>
               <div class="crm-field-info-text mt-1" id="info_type_id"></div>
             <div class="clearfix"></div>
           </div>

        </div>



         <div class="modal-footer">
           <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $part_group->name : ''?>" />

           <input type="button" name="update" data-id="<?=$edit_action ? $part_group->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
