<?php
/*
 * Created on November 30, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var url_rules = "<?= $this->config->item('subcategory_url_rules'); ?>";


 </script>

 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">Edit Subcategory (<?=$subcategory_url->subcategory_name?>) URL</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">


         <div class="row mb-3">
           <label for="url" class="col-md-4 col-lg-3 col-form-label">URL:</label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="url" id="url" class="form-control"  value="<?=set_value('url', $subcategory_url ? $subcategory_url->url : '')?>"
               onblur="crm.util.validate_input(this, 'url')"
             />
             <?=info_box("info_url", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_url", form_error('url')) ?>
             <div class="clearfix"></div>
           </div>
        </div>



         <div class="modal-footer">

           <input type="button" name="update" value="Save" data-id = "<?=$subcategory_url->id?>" class="btn btn-primary update_subcategory_url_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
