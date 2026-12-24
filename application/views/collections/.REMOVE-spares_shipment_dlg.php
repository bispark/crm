<?php
/*
 * Created on November 07, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script>
	var order_id_rules = "<?= $this->config->item('spares_shipment_order_id_rules'); ?>";
  var collection_type_id_rules = "<?= $this->config->item('spares_shipment_collection_type_id_rules'); ?>";
  var company_rules = "<?= $this->config->item('spares_shipment_company_rules'); ?>";
  var tracking_number_rules = "<?=$this->config->item('spares_shipment_tracking_number_rules'); ?>";
  var reference_date_rules = "<?= $this->config->item('spares_shipment_reference_date_rules'); ?>";
</script>


<?php
  $is_uk_collection_type = VALUE_YES;
  $is_international_collection_type = VALUE_NO;
  if($spares_shipment && $spares_shipment->collection_type_id == $this->config->item('international_collection_id')) {
    $is_uk_collection_type = VALUE_NO;
    $is_international_collection_type = VALUE_YES;
  }

  $is_completed_YES = $spares_shipment && $spares_shipment->is_completed == VALUE_YES;
  $is_completed_NO = !$is_completed_YES;

 ?>


<div class="modal fade modal-lg edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Spares</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row">
          <div class="col-6" >

            <div class="row mb-3">
              <label for="collection_type_id" class="col-md-4 col-lg-3 col-form-label">Collection Type:</label>
              <div class="col-md-8 col-lg-9">

                <div class="btn-group ms-4" role="group" aria-label="Basic radio toggle button group">
                  <input type="radio" class="btn-check" name="collection_type_id" value="<?=$this->config->item('uk_collection_id')?>" id="btnradio1" autocomplete="off" <?= $is_uk_collection_type == VALUE_YES?  'checked' : ''?>>
                  <label class="btn btn-outline-primary" for="btnradio1">UK</label>

                  <input type="radio" class="btn-check" name="collection_type_id"  value="<?=$this->config->item('international_collection_id')?>" id="btnradio2" autocomplete="off" <?= $is_international_collection_type == VALUE_YES?  'checked' : ''?>>
                  <label class="btn btn-outline-primary" for="btnradio2">International</label>

                </div>

                <div class="clearfix"></div>
              </div>

           </div>

           <div class="row mb-3">
             <label for="company" class="col-md-4 col-lg-3 col-form-label">Company: <span class="crm-required">*</span></label>
             <div class="col-md-8 col-lg-9">
               <input type="text" name="company" id="company" class="form-control"  value="<?=set_value('company', $spares_shipment ? $spares_shipment->company : '')?>"
                 onblur="crm.util.validate_input(this, 'company')"
               />
               <?=info_box("info_company", 'Max. 60 characters.') ?>
               <div class="clearfix"></div>
               <?=error_box("check_company", form_error('company')) ?>
               <div class="clearfix"></div>
             </div>
          </div>



            <div class="row mb-3">
              <label for="order_id" class="col-md-4 col-lg-3 col-form-label">Job Number: </label>
              <div class="col-md-8 col-lg-9">
                <input type="text" name="order_id" id="order_id" class="form-control"  value="<?=set_value('order_id', $spares_shipment ? $spares_shipment->order_id : '')?>"
                  onblur="crm.util.validate_input(this, 'job number')"
                />
                <?=info_box("info_order_id", '') ?>
                <div class="clearfix"></div>
                <?=error_box("check_order_id", form_error('order_id')) ?>
                <div class="clearfix"></div>
              </div>
           </div>





         <div class="row mb-3">
           <label for="tracking_number" class="col-md-4 col-lg-3 col-form-label">Tracking Number: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="tracking_number" id="tracking_number" class="form-control"  value="<?=set_value('tracking_number', $spares_shipment ? $spares_shipment->tracking_number : '')?>"
               onblur="crm.util.validate_input(this, 'tracking number')"
             />
             <?=info_box("info_tracking_number", 'Max. 60 characters. e.g., 1Z7YV177049363xxxx') ?>
             <div class="clearfix"></div>
             <?=error_box("check_tracking_number", form_error('tracking_number')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div class="row mb-3">

          <label for="is_completed" class="col-md-4 col-lg-3 col-form-label">Completed:</label>
          <div class="col-md-8 col-lg-9">

            <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="is_completed" value="<?=VALUE_YES?>" id="btnradio_is_completed1" autocomplete="off" <?= $is_completed_YES?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_is_completed1">Yes</label>


              <input type="radio" class="btn-check" name="is_completed"  value="<?=VALUE_NO?>" id="btnradio_is_completed2" autocomplete="off" <?= $is_completed_NO?  'checked' : ''?>>
              <label class="btn btn-outline-primary" for="btnradio_is_completed2">No</label>



            </div>
              <div class="crm-field-info-text mt-1" id="info_is_completed"><?php /* Select "Yes" to start tracking. */ ?> </div>
            <div class="clearfix"></div>
          </div>

       </div>





         <div class="row mb-3">
           <label for="reference_date" class="col-md-4 col-lg-3 col-form-label">Reference Date: </label>
           <div class="col-md-8 col-lg-9">
             <input type="date" name="reference_date" id="reference_date" class="form-control"  value="<?=set_value('reference_date', $spares_shipment ? get_date_formatted_ymd($spares_shipment->reference_date) : '')?>"
               onblur="crm.util.validate_input(this, 'reference date')"
             />
             <?=info_box("info_reference_date", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_reference_date", form_error('reference_date')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div  class="row mb-3" >
          <label for="is_royal_mail" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
          <div class="col-md-8 col-lg-9">
            <input type="checkbox" name="is_royal_mail" id="is_royal_mail"   value="1" <?=set_checkbox('is_royal_mail',1,  $spares_shipment && $spares_shipment->is_royal_mail == VALUE_YES)?>   /> Royal Mail

            <?=info_box("is_royal_mail", 'Select to track Royal Mail as courier.') ?>
            <div class="clearfix"></div>

          </div>

        </div>
    </div> <!-- end of col-6 -->

    <div class="col-6">
      <input type="button" name="add_core_product" id="add_core_product"  value="+ Add Core Product" class="btn btn-outline-secondary mb-5" /> &nbsp;
    <?php /*  <?=$spares_core_product_dlg_block?> */ ?>
      <span id="core_product_blocks"></span>

    </div> <!-- end of col-6 -->
  </div> <!-- end of row -->



        <div class="modal-footer">
          <input type="button" name="update" data-spares_shipment_id="<?=$spares_shipment? $spares_shipment->id : ''?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
