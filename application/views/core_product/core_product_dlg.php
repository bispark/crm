<?php
/*
 * Created on October 24, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var part_code_rules = "<?= $edit_action ? $this->config->item('core_product_edit_part_code_rules'): $this->config->item('core_product_part_code_rules');?>";

 	var core_product_group_id_rules = "<?= $this->config->item('core_product_group_id_rules');?>";
  var location_rules = "<?= $this->config->item('core_product_location_rules'); ?>";
<?php /*
  var note_rules = "<?= $this->config->item('core_product_note_rules'); ?>";
  */ ?>

 </script>

 <?php
  $is_tested  = VALUE_NO;
  if($core_product && $core_product->is_tested == VALUE_YES) {
    $is_tested  = VALUE_YES;
  }
 ?>


 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $core_product ? "Edit " : "Add " ?>Core Product</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

           <div class="row mb-3">
             <label for="part_code" class="col-md-4 col-lg-3 col-form-label">CVE Part Code: <span class="crm-required">*</span></label>
             <div class="col-md-8 col-lg-9">
               <input type="part_code" name="part_code" id="part_code" class="form-control"  value="<?=set_value('part_code', $core_product ? $core_product->part_code : '')?>"
                 onblur="crm.util.validate_input(this, 'CVE part code', null,{current_part_code: $j('input#current_part_code').val()})"
               />
               <?=info_box("info_part_code", '') ?>
               <div class="clearfix"></div>
               <?=error_box("check_part_code", form_error('part_code')) ?>
               <div class="clearfix"></div>
             </div>
          </div>

          <?php $selected_core_product_group_id = $core_product ? $core_product->core_product_group_id : ''; ?>
          <div class="row mb-3">
            <label for="core_product_group_id" class="col-md-4 col-lg-3 col-form-label">Core Product Group: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <select name="core_product_group_id" id= "core_product_group_id"  class="form-select" aria-label="" >
                <?php foreach ($core_product_groups as $core_product_group): ?>
                  <option  value="<?=$core_product_group->id?>" <?=set_select('core_product_group_id',$core_product_group->id, $selected_core_product_group_id == $core_product_group->id);?>><?=ucwords_null($core_product_group->name)?></option>
                <?php endforeach; ?>
              </select>
              <?=info_box("info_core_product_group_id", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_core_product_group_id", form_error('core_product_group_id')) ?>
              <div class="clearfix"></div>
            </div>
         </div>
         <?php $selected_purchase_condition_id = $core_product ? $core_product->purchase_condition_id : ''; ?>
         <div class="row mb-3">
           <label for="purchase_condition_id" class="col-md-4 col-lg-3 col-form-label">Purchase Condition:</label>
           <div class="col-md-8 col-lg-9">
             <select name="purchase_condition_id" id= "purchase_condition_id"  class="form-select" aria-label="" >
               <?php foreach (get_core_product_purchase_conditions_assoc() as $purchase_condition_id=>$purchase_condition_label): ?>
                 <option  value="<?=$purchase_condition_id?>" <?=set_select('purchase_condition_id',$purchase_condition_id, $selected_purchase_condition_id == $purchase_condition_id);?> ><?=ucwords_null($purchase_condition_label)?></option>
               <?php endforeach; ?>
             </select>
             <?=info_box("info_purchase_condition_id", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_purchase_condition_id", form_error('purchase_condition_id')) ?>
             <div class="clearfix"></div>
           </div>
        </div>



        <div class="row mb-3">
          <label for="is_tested" class="col-md-4 col-lg-3 col-form-label">Tested:</label>
          <div class="col-md-8 col-lg-9">
            <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="is_tested" value="<?=VALUE_YES?>" id="btnradio_tested_yes" autocomplete="off" <?= $is_tested == VALUE_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_tested_yes">Yes</label>


              <input type="radio" class="btn-check" name="is_tested"  value="<?=VALUE_NO?>" id="btnradio_tested_no" autocomplete="off" <?= $is_tested == VALUE_NO?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_tested_no">No</label>


            </div>
            <?=info_box("info_is_tested", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_is_tested", form_error('is_tested')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="location" class="col-md-4 col-lg-3 col-form-label">Location: <span class="crm-required"></span></label>
         <div class="col-md-8 col-lg-9">
           <input type="text" name="location" id="location" class="form-control"  value="<?=set_value('location', $core_product ? $core_product->location : '')?>"
             onblur="crm.util.validate_input(this, 'location')"
           />
           <?=info_box("info_location", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_location", form_error('location')) ?>
           <div class="clearfix"></div>
         </div>
      </div>
      <?php /*
      <div class="row mb-3">
          <label for="note" class="form-label"> Note: <span class="crm-required"></span></label>
          <?php
          $args = array(
            'name' => 'note',
                'id'          => 'note',
              'value'       =>	set_value('note', $core_product ? $core_product->note : ''),
                'rows'        => '3',
                'cols'        => '7',
                'class' => "form-control",
                'onblur'=>"crm.util.validate_input(this, 'note')"
          );
          ?>

          <div class="col-md-8 col-lg-9">
            <?= form_textarea( $args);?>

            <?=info_box("info_note", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_note", form_error('note')) ?>
            <div class="clearfix"></div>
          </div>

     </div>
 */ ?>




         <div class="modal-footer">
          
           <input type="button" name="update" data-id="<?=$edit_action ? $core_product->id : '' ?>" value="Save" class="btn btn-primary update_core_product_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
