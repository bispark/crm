<?php
/*
 * Created on December 20, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script>
  var order_id_rules =  "<?=$this->config->item('print_label_order_id_rules')?>";
  var label_template_id_rules = "<?= $this->config->item('print_label_template_id_rules'); ?>";

</script>




<div class="modal fade  edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Print Label</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Job #: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="text" name="order_id" id="order_id" class="form-control"  value="<?=set_value('order_id' , '')?>"
                onblur="crm.util.validate_input(this, 'job number'); update_label_templates_select_box(this.value)"
              />
              <?=info_box("info_order_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_order_id", form_error('order_id')) ?>
              <div class="clearfix"></div>
            </div>
         </div>



         <div class="row mb-3">
           <label for="label_template_id" class="col-md-4 col-lg-3 col-form-label">Label Template: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">

             <select name="label_template_id[]"  id="label_template_id" class="form-select" aria-label="" multiple >
               <option value=""></option>

             </select>

             <?=info_box("info_label_template_id[]", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_label_template_id[]", form_error('label_template_id[]')) ?>
             <div class="clearfix"></div>
           </div>
        </div>


        <div class="modal-footer">

          <input type="button" name="update"  value="Save" class="btn btn-primary update_print_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
