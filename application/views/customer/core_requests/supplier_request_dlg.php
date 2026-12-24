<?php
/*
 * Created on January 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >

	var price_rules = "<?= $this->config->item('supplier_request_price_rules'); ?>";
  var status_id_rules = "<?= $this->config->item('supplier_request_status_id_rules'); ?>";
  var tracking_number_rules = "<?= $this->config->item('supplier_request_tracking_number_rules'); ?>";
  var courier_rules = "<?= $this->config->item('supplier_request_courier_rules'); ?>";


</script>


<div class="modal fade  edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Supplier Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">


       <div class="row mb-3">
         <label for="price" class="col-md-4 col-lg-3 col-form-label">Price:</label>
         <div class="col-4 col-lg-3">
           <input type="text" name="price" id="price" class="form-control"  size="3" value="<?=set_value('price', $supplier_request->price)?>"
             onblur="crm.util.validate_input(this, 'price')"
           />
           <?=info_box("info_price", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_price", form_error('price')) ?>
           <div class="clearfix"></div>
         </div>
      </div>



      <div class="row mb-3">
        <div  class="col-md-4 col-lg-3 col-form-label">Status:</div>
        <div class="col-md-8 col-lg-9">

          <input type="radio" name="status_id"  value="<?=Supplier_requests::SENT?>" <?= ($supplier_request->status_id == Supplier_requests::SENT) ?  'checked' : ''?>  /> <?=get_supplier_request_label(Supplier_requests::SENT)?><br>
          <input type="radio" name="status_id"  value="<?=Supplier_requests::QUOTED_CUSTOMER?>" <?= ($supplier_request->status_id == Supplier_requests::QUOTED_CUSTOMER)?  'checked' : ''?>  /> <?=get_supplier_request_label(Supplier_requests::QUOTED_CUSTOMER)?><br>
          <input type="radio" name="status_id"  value="<?=Supplier_requests::ORDERED?>" <?= ($supplier_request->status_id == Supplier_requests::ORDERED)?  'checked' : ''?>  /> <?=get_supplier_request_label(Supplier_requests::ORDERED)?><br>
          <input type="radio" name="status_id"  value="<?=Supplier_requests::ORDERED_FROM_ANOTHER?>" <?= ($supplier_request->status_id == Supplier_requests::ORDERED_FROM_ANOTHER)?  'checked' : ''?>  /> <?=get_supplier_request_label(Supplier_requests::ORDERED_FROM_ANOTHER)?><br>
          <input type="radio" name="status_id"  value="<?=Supplier_requests::NOT_REQURED?>" <?= ($supplier_request->status_id == Supplier_requests::NOT_REQURED)?  'checked' : ''?>  /> <?=get_supplier_request_label(Supplier_requests::NOT_REQURED)?><br>


          <?=info_box("info_status_id", '') ?>
          <div class="clearfix"></div>

        </div>
     </div>
     <?php  $input_enabled = ($supplier_request->status_id == Supplier_requests::ORDERED
            || $supplier_request->status_id == Supplier_requests::ORDERED_FROM_ANOTHER); ?>

     <div class="row mb-3">
       <label for="courier" class="col-md-4 col-lg-3 col-form-label">Courier:</label>
       <div class="col-12 col-lg-9">
         <input <?=$input_enabled? '': 'disabled' ?> type="text" name="courier" id="courier" class="form-control"  size="3" value="<?=set_value('courier', $supplier_request->courier)?>"
           onblur="crm.util.validate_input(this, 'courier')"
         />
         <?=info_box("info_courier", '') ?>
         <div class="clearfix"></div>
         <?=error_box("check_courier", form_error('courier')) ?>
         <div class="clearfix"></div>
       </div>
    </div>
    <div class="row mb-3">
      <label for="tracking_number" class="col-md-4 col-lg-3 col-form-label">Tracking Number:</label>
      <div class="col-12 col-lg-9">
        <input  <?=$input_enabled? '': 'disabled' ?> type="text" name="tracking_number" id="tracking_number" class="form-control"  size="3" value="<?=set_value('tracking_number', $supplier_request->tracking_number)?>"
          onblur="crm.util.validate_input(this, 'tracking_number')"
        />
        <?=info_box("info_tracking_number", 'Max 32 characters.') ?>
        <div class="clearfix"></div>
        <?=error_box("check_tracking_number", form_error('tracking_number')) ?>
        <div class="clearfix"></div>
      </div>
   </div>

        <div class="modal-footer">


          <input type="button" name="update"  data-supplier-request-id = "<?=$supplier_request->id?>" value="Save" class="btn btn-primary update_supplier_request_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
var ordered = <?=Supplier_requests::ORDERED?>;
var ordered_from_another = <?=Supplier_requests::ORDERED_FROM_ANOTHER?>;
var radios = document.querySelectorAll("input[name=status_id]");
var courier = document.getElementById("courier");
var tracking_number = document.getElementById("tracking_number");

for (var i = 0; i < radios.length; i++) {
  radios[i].addEventListener('change', function() {
    var enable =(this.value == ordered || this.value == ordered_from_another) ? true  : false;
    courier.disabled = !enable;
    tracking_number.disabled = !enable;
  });
}

</script>
