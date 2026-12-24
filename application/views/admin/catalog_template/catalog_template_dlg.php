<?php
/*
 * Created on March 21, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Catalogue Template ~ <?=$catalog_template->name?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

         <div class="row mb-3">
             <label for="vehicle_make_id" class="col-md-4 col-lg-3 col-form-label">Vehicle Make: </label>

             <?php
             $vehicle_make_label_assoc = get_vehicle_make_label_assoc();
             $selected_vehicle_make_id = $catalog_template ? $catalog_template->vehicle_make_id : VEHICLE_MAKE_ANY; ?>
             <div class="col-md-8 col-lg-9">
               <select name="vehicle_make_id" id= "vehicle_make_id"  class="form-select" aria-label="" >
                 <?php foreach ($vehicle_make_label_assoc as $vehicle_make_id =>$label): ?>
                   <option  value="<?=$vehicle_make_id?>" <?=$selected_vehicle_make_id == $vehicle_make_id ? "selected" : ""?>><?=$label?></option>
                 <?php endforeach; ?>
               </select>
               <?=info_box("info_vehicle_make_id", '<br>') ?>
               <div class="clearfix"></div>
               <?=error_box("check_vehicle_make_id", form_error('vehicle_make_id')) ?>
               <div class="clearfix"></div>
             </div>

         </div>

        <div class="modal-footer">
          <input type="button" name="update" data-id="<?=$catalog_template->id?>"  value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
