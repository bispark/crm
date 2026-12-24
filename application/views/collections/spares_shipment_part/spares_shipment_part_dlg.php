<?php
/*
 * Created on October 29, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
 	var part_code_rules = "<?=$this->config->item('core_product_part_code_rules');?>";
 	var core_product_group_id_rules = "<?= $this->config->item('core_product_group_id_rules');?>";
  var quantity_rules = "<?=$this->config->item('spares_shipment_part_quantity_rules');?>";
  var order_id_rules = "<?= $this->config->item('core_product_order_id_rules'); ?>";



 </script>



 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $spares_shipment_part ? "Edit " : "Add " ?>Core Spare Part</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

           <div class="row mb-3">
             <label for="part_code" class="col-md-4 col-lg-3 col-form-label">CVE Part Code: <span class="crm-required">*</span></label>
             <div class="col-md-8 col-lg-9">
               <input type="part_code" name="part_code" id="part_code" class="form-control"  value="<?=set_value('part_code', $spares_shipment_part ? $spares_shipment_part->part_code : '')?>"
                 onblur="crm.util.validate_input(this, 'CVE part code')"
               />
               <?=info_box("info_part_code", '') ?>
               <div class="clearfix"></div>
               <?=error_box("check_part_code", form_error('part_code')) ?>
               <div class="clearfix"></div>
             </div>
          </div>

          <?php $selected_core_product_group_id = $spares_shipment_part ? $spares_shipment_part->core_product_group_id : ''; ?>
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
         <?php $selected_purchase_condition_id = $spares_shipment_part ? $spares_shipment_part->purchase_condition_id : ''; ?>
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


<?php if($edit_action): ?>
  <?php
  $suggested_order_id = $spares_shipment &&  $spares_shipment->order_id ?  $spares_shipment->order_id : "";
  ?>

  <div class="row mb-3">
     <label for="order_id" class="col-md-6 col-lg-3 col-form-label">Job #: <span class="crm-required"></span></label>
     <div class="col-md-6 col-lg-9">
       <input type="text" name="order_id" id="order_id" class="form-control"  value="<?=set_value('order_id', ($spares_shipment_part && $spares_shipment_part->order_id > 0) ? $spares_shipment_part->order_id : '')?>"
         onblur="crm.util.validate_input(this, 'job #')"
       />
       <?=info_box("info_order_id", $suggested_order_id ? $suggested_order_id : "") ?>
       <div class="clearfix"></div>
       <?=error_box("check_order_id", form_error('order_id')) ?>
       <div class="clearfix"></div>
     </div>
</div>

     <?php endif;?>



     <?php if(!$edit_action): ?>

       <div class="row mb-3">
         <label for="quantity" class="col-md-4 col-lg-3 col-form-label">quantity: <span class="crm-required"></span></label>
         <div class="col-md-8 col-lg-9">
           <input type="text" name="quantity" id="quantity" class="form-control"  value="<?=set_value('quantity',  '1')?>"
             onblur="crm.util.validate_input(this, 'quantity')"
           />
           <?=info_box("info_quantity", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_quantity", form_error('quantity')) ?>
           <div class="clearfix"></div>
         </div>
      </div>

<?php endif;?>

         <div class="modal-footer">
           <input type="button" name="update" data-spares_shipment_id="<?=$spares_shipment_id?>" data-id="<?=$edit_action ? $spares_shipment_part->id : '' ?>" value="Save" class="btn btn-primary update_spares_shipment_part_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
