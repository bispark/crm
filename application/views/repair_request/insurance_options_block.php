<?php if($repair_request->insurance_type_id != Repair_requests::INSURANCE_TYPE_NONE): ?>
  <?php show_info(repair_request_get_insurance_type_label($repair_request->insurance_type_id));?>

<?php else: ?>
  <div class="card">
      <form action="<?=site_url('repair_request/ups_label/'.$repair_request->uid)?>" method="post" class=" needs-validation" accept-charset="utf-8" novalidate>

      <div class="card-body">
        <h5 class="card-title">Parcel Insurance
          <span class="fw-light">(This is an additional charge on top of our standard £18.50 Return Carrier Charge)</span>

        </h5>

        <p class="card-text">
          If you would like to insure your collection and delivery back.
          Please click one of the following, the charge will be added to your final invoice.
        </p>

        <div class="form-check">
          <input class="form-check-input" type="radio" value="<?=Repair_requests::INSURANCE_TYPE_500?>" name="insurance_type_id" id="insurance_500">
          <label class="form-check-label" for="insurance_500">
            <?=repair_request_get_insurance_type_label(Repair_requests::INSURANCE_TYPE_500)?>
            <br>Or
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio"  value="<?=Repair_requests::INSURANCE_TYPE_1000?>" name="insurance_type_id" id="insurance_1000" >
          <label class="form-check-label" for="insurance_1000">
           <?=repair_request_get_insurance_type_label(Repair_requests::INSURANCE_TYPE_1000)?>
          </label>
        </div>

       <p class="card-text mt-3">
         Full information regarding this service can be found on the following link -
         <a href="<?=$this->config->item('parcel_insurance_details')?>" target="_blank"> Parcel Insurance <i  class="bi bi-arrow-up-right-square"></i></a>

         <p class="fw-lighter">
           CV Electronics Ltd (the seller) accepts no liability for any delay, loss or damage to your property in transit to the seller, by using our free collection courier service, you are acknowledging the liability for any delay, loss or damage to your property in transit is (yours) the buyers.
         </p>
        </p>

        <div class="col-12" >
          <button type="submit" name="insure_collection" value="insure_collection" class="btn btn-primary">Insure Collection</button>
        </div>

     </div> <!-- end of card body-->
    </form>

  </div> <!-- end of card -->
  <?php endif;?>
