<?php
/*
 * Created on October 25, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

 <script >
  var order_id_rules = "<?= $this->config->item('core_product_order_id_rules'); ?>";
  var note_rules = "<?= $this->config->item('core_product_note_rules'); ?>";

 </script>

 <?php
  $is_ber  = VALUE_NO;
  if($core_product && $core_product->is_ber == VALUE_YES) {
    $is_ber  = VALUE_YES;
  }
 ?>


 <div class="modal fade edit_dlg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title">Assign Job / BER</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">

          <div class="row mb-3">
             <label for="order_id" class="col-md-6 col-lg-3 col-form-label">Job #: <span class="crm-required"></span></label>
             <div class="col-md-6 col-lg-9">
               <input type="text" name="order_id" id="order_id" class="form-control"  value="<?=set_value('order_id', ($core_product && $core_product->order_id > 0) ? $core_product->order_id : '')?>"
                 onblur="crm.util.validate_input(this, 'job #')"
               />
               <?=info_box("info_order_id", 'Required if you do not select the BER.') ?>
               <div class="clearfix"></div>
               <?=error_box("check_order_id", form_error('order_id')) ?>
               <div class="clearfix"></div>
             </div>
        </div>


        <div class="row mb-3">
          <label for="is_ber" class="col-md-6 col-lg-3 col-form-label">BER - Beyond Repiar:</label>
          <div class="col-md-6 col-lg-9">
            <input type="checkbox" name="is_ber"  value="1" <?=set_checkbox('is_ber',1,  $is_ber == VALUE_YES)?>  />


            <?=info_box("info_is_ber", 'Select to mark the product as BER.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_is_ber", form_error('is_ber')) ?>
            <div class="clearfix"></div>
          </div>
       </div>



      <div class="row mb-3">
          <label for="note" class="col-md-6 col-lg-3 col-form-label"> Note: <span class="crm-required"></span></label>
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

          <div class="col-md-6 col-lg-9">
            <?= form_textarea( $args);?>

            <?=info_box("info_note", 'Required if you select the BER.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_note", form_error('note')) ?>
            <div class="clearfix"></div>
          </div>

     </div>





         <div class="modal-footer">

           <input type="button" name="update" data-id="<?=$core_product->id?>" value="Save" class="btn btn-primary update_job_ber_dlg_btn" /> &nbsp;
           <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
         </div>
       </div>
     </div>
   </div>
 </div>
