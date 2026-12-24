<?php
/*
 * Created on July 29, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
  var catalog_note_rules = "<?= $this->config->item('leadinfo_details_catalog_note_rules'); ?>";

</script>



<div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$leadinfo->catalog_note? 'Edit' : 'Create'?> Catalogue Note </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php show_errors($errors)?>

          <div class="row mb-3">
            <label for="template_name" class="col-md-4 col-lg-3 col-form-label">Template:</label>
            <div class="col-md-8 col-lg-9">

              <select name="template_name" id= "template_name"  class="form-select" aria-label="" >
                <option  value="" ></option>
                <?php foreach ($templates as $template): ?>
                  <option  value="<?=$template->name?>" ><?=$template->name?></option>
                <?php endforeach; ?>


              </select>
              <?=info_box("info_template_name", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_template_name", form_error('template_name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="sent_date" class="col-md-4 col-lg-3 col-form-label">Sent Date: <span class="crm-required"></span></label>
           <div class="col-md-8 col-lg-9">
             <input type="date" name="sent_date" id="sent_date" class="form-control"  value="<?=set_value('sent_date', date('Y-m-d'))?>"

             />
             <?=info_box("info_sent_date", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_sent_date", form_error('sent_date')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

          <div class="row mb-3">
            <label for="catalog_note" class="col-md-1 col-lg-1 col-form-label">&nbsp;</label>
            <div class="col-md-11 col-lg-11">
              <input type="text" name="catalog_note" id="catalog_note" class="form-control"  value="<?=set_value('catalog_note',  $leadinfo->catalog_note? $leadinfo->catalog_note: '')?>"
                    onblur="crm.util.validate_input(this, 'catalogue note')"
              />
              <?=info_box("info_catalog_note", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_catalog_note", form_error('catalog_note')) ?>
              <div class="clearfix"></div>
            </div>
         </div>




        <div class="modal-footer">
          <input type="hidden"  name="leadinfo_id" id="leadinfo_id" value="<?=$leadinfo->id?>" />


          <input type="button" name="update" data-leadinfo_id="<?=$leadinfo->id?>" value="Save" class="btn btn-primary update_leadinfo_catalog_note_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
