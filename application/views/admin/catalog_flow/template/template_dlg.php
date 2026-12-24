<?php
/*
 * Created on March 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var priority_rules = "<?= $this->config->item('catalog_flow_template_priority_rules'); ?>";

  var catalog_template_id_rules = "<?= $this->config->item('catalog_flow_template_catalog_template_id_rules'); ?>";


</script>



<div class="modal fade  edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Catalogue Flow Template </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="priority" class="col-md-4 col-lg-3 col-form-label">Priority: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="priority" id="priority" class="form-control"  value="<?=set_value('priority', $catalog_flow_template ? $catalog_flow_template->priority : '')?>"

                  onblur="crm.util.validate_input(this, 'priority', null,{current_priority: $j('input#current_priority').val(), catalog_flow_id: $j('input#catalog_flow_id').val()})"

              />
              <?=info_box("info_priority", 'Must be unique.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_priority", form_error('priority')) ?>
              <div class="clearfix"></div>
            </div>
          </div>

          <div class="row mb-3">
            <label for="catalog_template_id" class="col-md-4 col-lg-3 col-form-label">Catalogue Template: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <select  name="catalog_template_id" id= "catalog_template_id"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

                 <?php if(!$selected_catalog_template_id): ?>
                   <option selected disabled value=""  >Catalogue Template</option>
                 <?php endif; ?>
                 <?php foreach ($catalog_templates as $catalog_template): ?>
                      <option  value="<?=$catalog_template->id?>" <?=$selected_catalog_template_id == $catalog_template->id ? "selected" : ""?>><?=ucwords_null($catalog_template->name)?> </option>
                <?php endforeach; ?>



              </select>
              <?=info_box("info_catalog_template_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_catalog_template_id", form_error('catalog_template_id')) ?>
              <div class="clearfix"></div>
            </div>
          </div>




        </div>


        <div class="modal-footer">
          <input type="hidden"  name="current_priority" id="current_priority" value="<?=$catalog_flow_template ? $catalog_flow_template->priority : ''?>" />
          <input type="hidden"  name="catalog_flow_id" id="catalog_flow_id" value="<?=$catalog_flow_id?>" />


          <input type="button" name="update"  data-catalog_flow_id="<?=$catalog_flow_id?>"  data-catalog_flow_template_id="<?=!is_null($catalog_flow_template) ? $catalog_flow_template->id : ''?>" value="Save" class="btn btn-primary update_catalog_flow_template_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
