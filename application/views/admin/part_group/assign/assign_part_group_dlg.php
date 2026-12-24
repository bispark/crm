<?php
/*
 * Created on September 02, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>



 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">Assign Part Group</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">


         <div class="row mb-3">
           <label for="primary_group_id" class="col-md-4 col-lg-3 col-form-label">Primary Part Group:</label>
           <div class="col-md-8 col-lg-9">


             <select name="primary_group_id" id= "primary_group_id"  class="form-select" aria-label="" >
               <option  value="0" ></option>
               <?php foreach ($primary_part_groups as $part_group): ?>
                 <option  value="<?=$part_group->id?>" ><?=$part_group->name?></option>
               <?php endforeach; ?>


             </select>
             <?=info_box("info_primary_group_id", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_primary_group_id", form_error('primary_group_id')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div class="row mb-3">
          <label for="secondary_group_id" class="col-md-4 col-lg-3 col-form-label">Secondary Part Group:</label>
          <div class="col-md-8 col-lg-9">


            <select name="secondary_group_id" id= "secondary_group_id"  class="form-select" aria-label="" >
              <option  value="0" ></option>
              <?php foreach ($secondary_part_groups as $part_group): ?>
                <option  value="<?=$part_group->id?>" ><?=$part_group->name?></option>
              <?php endforeach; ?>


            </select>
            <?=info_box("info_secondary_group_id", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_secondary_group_id", form_error('secondary_group_id')) ?>
            <div class="clearfix"></div>
          </div>
       </div>





         <div class="modal-footer">

           <input type="button" name="update" value="Save"  class="btn btn-primary update_assign_part_group_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
