\<?php
/*
 * Created on April 22, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>




 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">Edit Part Group Vehicle Makes ~ <?=$part_group->name?></h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">



           <div class="row mb-3">
             <label for="vehicle_type" class="col-md-4 col-lg-3 col-form-label">Vehicle Makes:</label>
             <div class="col-md-8 col-lg-9">
               <?php foreach ($vehicle_types as $vehicle_type): ?>
                 <?php $checked = in_array( $vehicle_type, $part_group_vehicle_types) ? 'checked' : ''; ?>
                 <input class="me-2" type="checkbox" name="vehicle_type[]"   value="<?=$vehicle_type?>" <?=$checked?> /><?=$vehicle_type?><br>
               <?php endforeach; ?>



               <?=info_box("info_vehicle_type", "") ?>
               <div class="clearfix"></div>

             </div>
          </div>


         <div class="modal-footer">



           <input type="button" name="update" data-id="<?=isset($part_group )? $part_group->id: ''?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
