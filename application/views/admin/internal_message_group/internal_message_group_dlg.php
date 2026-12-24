<?php
/*
 * Created on July 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>
 <script >
  var name_rules = "<?= $this->config->item('internal_message_group_name_rules'); ?>";


 </script>


<div class="modal fade  edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Internal Message Group</h5>
          <button type="button" class="btn-close" onclick="internal_message_group_cancel()"  data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php  if(isset($errors) && !empty($errors)): ?>
            <?=show_errors($errors)?>
          <?php endif; ?>

          <div class="row" >

                 <div class="row mb-3">
                   <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
                   <div class="col-7 col-lg-4">
                     <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name', $internal_message_group ? $internal_message_group->name : '')?>"
                      onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
                     />
                     <?=info_box("info_name", '') ?>
                     <div class="clearfix"></div>
                     <?=error_box("check_name", form_error('name')) ?>
                     <div class="clearfix"></div>
                   </div>
                </div>

                <div class="row mb-3">
                  <label class="col-form-label">Users: </label>
                  <div class="col-12 col-lg-12">
                    <div class="" id="users_table_block">
                      <?=$users_table?>
                    </div>
                    <?=info_box("info_selected_user_ids", '') ?>
                    <div class="clearfix"></div>
                    <?=error_box("check_info_selected_user_ids", form_error('info_selected_user_ids')) ?>
                    <div class="clearfix"></div>
                    <input type="hidden" name="selected_user_ids" value="<?=$selected_user_ids_str?>" />
                  </div>
               </div>





         </div> <!-- end of row -->


        <div class="modal-footer">
          <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $internal_message_group->name : ''?>" />

          <input type="button" name="update" data-id="<?=$edit_action ? $internal_message_group->id : '' ?>" value="Save" class="btn btn-primary update_internal_message_group_dlg_btn" /> &nbsp;
          <button type="button" onclick="internal_message_group_cancel()" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
