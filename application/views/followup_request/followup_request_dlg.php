<?php
/*
 * Created on September 12, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var order_id_rules = "<?= $this->config->item('followup_request_order_id_rules'); ?>";
 	var part_number_rules = "<?= $this->config->item('followup_request_part_number_rules'); ?>";
 	var engineer_id_rules = "<?= $this->config->item('followup_request_engineer_id_rules'); ?>";
  var reason_rules = "<?= $this->config->item('followup_request_reason_rules'); ?>";
  var conclusion_rules = "<?= $this->config->item('followup_request_conclusion_rules'); ?>";

 </script>

 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $followup_request ? "Edit " : "Add " ?>Follow Up Request</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

           <div class="row mb-3">
             <label for="order_id" class="col-md-4 col-lg-3 col-form-label">Job#: <span class="crm-required">*</span></label>
             <div class="col-md-8 col-lg-9">
               <input  type="order_id" name="order_id" id="order_id" class="form-control"  value="<?=set_value('order_id', $followup_request ? $followup_request->order_id : '')?>"
                 onblur="crm.util.validate_input(this, 'job number', null,{current_order_id: $j('input#current_order_id').val()})"
               />
               <?=info_box("info_order_id", 'Order number') ?>
               <div class="clearfix"></div>
               <?=error_box("check_order_id", form_error('order_id')) ?>
               <div class="clearfix"></div>
             </div>
          </div>
          <div id="engineer_product_block">
            <?=$engineer_product_select_block?>

        </div>




       <div class="row mb-3">
         <label for="reason" class="col-md-4 col-lg-3 col-form-label">Reasons: <span class="crm-required"></span></label>
         <div class="col-md-8 col-lg-9">
           <?= form_textarea( array(
             'name' => 'reason',
                 'id'          => 'reason',

               'value'       =>	$edit_action ? $followup_request->reason : '',
                 'rows'        => '3',
                 'cols'        => '10',
                 'class' => "form-control",
                 'onblur'=>"crm.util.validate_input(this, 'reason')"
           ));?>

           <?=info_box("info_reason", 'Max. 200 characters.') ?>
           <div class="clearfix"></div>
           <?=error_box("check_reason", form_error('reason')) ?>
           <div class="clearfix"></div>
         </div>
      </div>

      <?php if($edit_action): ?>

        <div class="row mb-3">
          <label for="conclusion" class="col-md-4 col-lg-3 col-form-label">Conclusions: <span class="crm-required"></span></label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'conclusion',
                  'id'          => 'conclusion',

                'value'       =>	$edit_action ? $followup_request->conclusion : '',
                  'rows'        => '3',
                  'cols'        => '10',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'conclusion')"
            ));?>

            <?=info_box("info_conclusion", 'Max. 200 characters.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_conclusion", form_error('conclusion')) ?>
            <div class="clearfix"></div>
          </div>
       </div>
     <?php endif; ?>




         <div class="modal-footer">
           <input type="hidden"  name="current_order_id" id="current_order_id" value="<?=$edit_action ? $followup_request->order_id : ''?>" />

           <input type="button" name="update" data-id="<?=$edit_action ? $followup_request->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary cancel_dlg_btn" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
