<?php
/*
 * Created on February 12, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var warranty_time_rules = "<?= $this->config->item('parts_summary_warranty_time_rules'); ?>";
  var repair_time_rules = "<?= $this->config->item('parts_summary_repair_time_rules'); ?>";

 </script>

 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">Edit Productive Times</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">


         <div class="row mb-3">
           <label for="repair_time" class="col-md-4 col-lg-3 col-form-label">Repair Time (Hours):</label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="repair_time" id="repair_time" class="form-control"  value="<?=set_value('repair_time', $parts_summary ? $parts_summary->repair_time : '')?>"
               onblur="crm.util.validate_input(this, 'repair time')"
             />
             <?=info_box("info_repair_time", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_repair_time", form_error('repair_time')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div class="row mb-3">
          <label for="warranty_time" class="col-md-4 col-lg-3 col-form-label">Warranty Time (Hours):</label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="warranty_time" id="warranty_time" class="form-control"  value="<?=set_value('warranty_time', $parts_summary ? $parts_summary->warranty_time : '')?>"
              onblur="crm.util.validate_input(this, 'warranty time')"
            />
            <?=info_box("info_warranty_time", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_warranty_time", form_error('warranty_time')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div  class="mb-3" >
         <input type="checkbox" name="never_use_default_time" id="never_use_default_time"    value="1" <?= $parts_summary->never_use_default_time == VALUE_YES?  'checked' : ''?>  /> Never use default time

         <?=info_box("info_never_use_default_time", 'When checked  default repair time (2 hours) and warranty times (1 hour) are never applied for this part.') ?>
         <div class="clearfix"></div>
       </div>

         <div class="modal-footer">

           <input type="button" name="update" value="Save" data-id = "<?=$parts_summary->id?>" class="btn btn-primary update_parts_summary_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
