<?php
/*
 * Created on January 09, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>
 <script >
  var job_number_rules = "<?= $this->config->item('core_request_job_number_rules'); ?>";
 	var quantity_rules = "<?= $this->config->item('core_request_quantity_rules'); ?>";
 	var part_number_rules = "<?=  $this->config->item('core_request_part_number_rules') ?>";
 	var note_rules = "<?= $this->config->item('core_request_note_rules'); ?>";
 	var part_description_rules = "<?= $this->config->item('core_request_part_description_rules'); ?>";


 </script>


<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Compose"?> Core Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php  if(isset($errors) && !empty($errors)): ?>
            <?=show_errors($errors)?>
          <?php endif; ?>

          <div class="row" >
                <div class="col-lg-6 col-md-12">

                  <div class="row mb-3">
                    <label for="job_number" class="col-md-4 col-lg-3 col-form-label">Job #: <span class="crm-required"></span></label>
                    <div class="col-md-8 col-lg-9">

                      <?php $selected_job_number = $core_request ? $core_request->job_number : ''; ?>

                      <select name="job_number" id= "job_number"  class="form-select" aria-label="" >
                        <?php foreach ($order_ids as $job_number): ?>
                          <option  value="<?=$job_number?>" <?=$selected_job_number == $job_number ? "selected" : ""?>><?=$job_number?></option>
                        <?php endforeach; ?>


                      </select>
                      <?=info_box("info_job_number", '') ?>
                      <div class="clearfix"></div>
                      <?=error_box("check_job_number", form_error('job_number')) ?>
                      <div class="clearfix"></div>
                    </div>
                 </div>

                 <div class="row mb-3">
                   <label for="part_number" class="col-md-4 col-lg-3 col-form-label">Part Number: <span class="crm-required">*</span></label>
                   <div class="col-7 col-lg-4">
                     <input type="text" name="part_number" id="part_number" class="form-control"  value="<?=set_value('part_number', $core_request ? $core_request->part_number : '')?>"
                       onblur="crm.util.validate_input(this, 'part number')"
                     />
                     <?=info_box("info_part_number", '') ?>
                     <div class="clearfix"></div>
                     <?=error_box("check_part_number", form_error('part_number')) ?>
                     <div class="clearfix"></div>
                   </div>
                </div>

                <div class="row mb-3">
                  <label for="part_description" class="col-md-4 col-lg-3 col-form-label">Description: <span class="crm-required">*</span></label>
                  <div class="col-md-8 col-lg-9">
                    <?= form_textarea( array(
                      'name' => 'part_description',
                          'id'          => 'part_description',
                          'value'       =>	$edit_action ? $core_request->part_description : '',
                          'rows'        => '3',
                          'cols'        => '10',
                          'class' => "form-control",
                          'onblur'=>"crm.util.validate_input(this, 'part_description')"
                    ));?>

                    <?=info_box("info_part_description", '') ?>
                    <div class="clearfix"></div>
                    <?=error_box("check_part_description", form_error('part_description')) ?>
                    <div class="clearfix"></div>
                  </div>
               </div>

                <div class="row mb-3">
                  <label for="quantity" class="col-md-4 col-lg-3 col-form-label">Quantity: <span class="crm-required">*</span></label>
                  <div class="col-md-8 col-lg-9">
                    <input type="text" name="quantity" id="quantity" class="form-control"  value="<?=set_value('quantity', $core_request ? $core_request->quantity : '')?>"
                      onblur="crm.util.validate_input(this, 'quantity')"
                    />
                    <?=info_box("info_quantity", '') ?>
                    <div class="clearfix"></div>
                    <?=error_box("check_quantity", form_error('quantity')) ?>
                    <div class="clearfix"></div>
                  </div>
               </div>
               <div class="row mb-3">
                 <label for="note" class="col-md-4 col-lg-3 col-form-label">Note:</label>
                 <div class="col-md-8 col-lg-9">
                   <?= form_textarea( array(
                     'name' => 'note',
                         'id'          => 'note',
                         'value'       =>	$edit_action ? $core_request->note : '',
                         'rows'        => '3',
                         'cols'        => '10',
                         'class' => "form-control",
                         'onblur'=>"crm.util.validate_input(this, 'note')"
                   ));?>

                   <?=info_box("info_note", '') ?>
                   <div class="clearfix"></div>
                   <?=error_box("check_note", form_error('note')) ?>
                   <div class="clearfix"></div>
                 </div>
              </div>
              <div class="row mb-3">
                <label for="attachment" class="col-md-4 col-lg-3 col-form-label">Attachment: <span class="crm-required">*</span></label>
                <div class="col-md-8 col-lg-9">

                  <input  name="attachment" id="attachment"  type="file" accept="<?=@implode(",",$this->config->item('allowed_mail_attachment_types'))?>" />
                  <?=info_box("info_attachment", '') ?>
                  <div class="help-block"><?=get_valid_core_attachment_instruction()?></div>

                </div>
              </div>
           </div> <!-- end of col -->
           <div class="col-lg-6 col-md-12" >
             <label class="col-form-label">Select suppliers: <span class="crm-required">*</span></label>
             <div class="" id="supplier_table_block">
               <?=$supplier_table?>
             </div>
             <?=info_box("info_selected_supplier_ids", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_selected_supplier_ids", form_error('selected_supplier_ids')) ?>
             <div class="clearfix"></div>

             <input type="hidden" name="selected_supplier_ids" value="<?=$supplier_ids_str?>" />
           </div> <!-- end of col -->
         </div> <!-- end of row -->


        <div class="modal-footer">
          <input type="button" name="update" data-status-id="<?=Supplier_requests::DRAFT?>" data-customer-id = "<?=$customer_id?>" data-core-request-id ="<?=$edit_action ? $core_request->id : '' ?>"  value="Save As Draft" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <input type="button" name="update"  data-status-id="<?=Supplier_requests::PENDING?>" data-customer-id = "<?=$customer_id?>" data-core-request-id ="<?=$edit_action ? $core_request->id : '' ?>"  value="Send" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
