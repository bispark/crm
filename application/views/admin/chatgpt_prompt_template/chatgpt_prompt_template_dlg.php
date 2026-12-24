<?php
/*
 * Created on October 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script>
  var name_rules =  "<?= $edit_action ? $this->config->item('chatgpt_prompt_template_edit_name_rules') : $this->config->item('chatgpt_prompt_template_name_rules'); ?>";
  var content_rules = "<?= $this->config->item('chatgpt_prompt_template_content_rules'); ?>";


</script>

<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> ChatGPT Prompt Template</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name' , $chatgpt_prompt_template ? $chatgpt_prompt_template->name : '')?>"
                onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
              />
              <?=info_box("info_name", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_name", form_error('name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>



        <div class="row mb-3">
          <label for="content" class="col-md-4 col-lg-3 col-form-label">Content: <span class="crm-required">*</span>

              </label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'content',
                  'id'          => 'content',
                'value'       =>	$edit_action ? $chatgpt_prompt_template->content : '',
                  'rows'        => '12',
                  'cols'        => '50',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'content')"
            ));?>

            <?=info_box("info_content", 'Use [[csv]] for analysis CSV,

            ') ?>
            <div class="clearfix"></div>
            <?=error_box("check_content", form_error('content')) ?>
            <div class="clearfix"></div>
          </div>
       </div>



        <div class="modal-footer">
            <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $chatgpt_prompt_template->name : ''?>" />
          <input type="button" name="update" data-id="<?=$edit_action ? $chatgpt_prompt_template->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
