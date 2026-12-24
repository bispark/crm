<?php
/*
 * Created on June 04, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script>
    var text_rules = "<?= $this->config->item('message_content_text_rules'); ?>";
    var category_rules = "<?= $this->config->item('message_content_category_rules'); ?>";

</script>




<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Message Content</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">





         <div class="row mb-3">
           <label for="category" class="col-md-4 col-lg-3 col-form-label">Category: </label>
           <div class="col-md-4 col-lg-3">
             <input type="text" name="category" id="category" class="form-control"  value="<?=set_value('category', $message_content ? $message_content->category : '')?>"
               onblur="crm.util.validate_input(this, 'category')"
             />
             <?=info_box("info_category", $category_info ? $category_info : 'Maximum 32 characters.') ?>
             <div class="clearfix"></div>
             <?=error_box("check_category", form_error('category')) ?>
             <div class="clearfix"></div>
           </div>
        </div>





        <div class="row mb-3">
          <label for="text" class="col-md-4 col-lg-3 col-form-label">Content: <span class="crm-required">*</span>


          </label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'text',
                  'id'          => 'text',
                'value'       =>	$edit_action ? $message_content->text : '',
                  'rows'        => '12',
                  'cols'        => '50',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'text')"
            ));?>

            <?=info_box("info_text", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_text", form_error('text')) ?>
            <div class="clearfix"></div>
          </div>
       </div>



        <div class="modal-footer">

          <input type="button" name="update" id="update_dlg_btn" data-id="<?=$edit_action ? $message_content->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
