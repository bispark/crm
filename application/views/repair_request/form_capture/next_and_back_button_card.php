<div class="card">


  <div class="card-body">



    <div class="card-footer row mt-3">
      <div class="col-12" align="right">
        <button type="submit" name="<?=$action_name?>"  id="<?=$next_button_id?>" value="<?=$action_name?>" class="btn btn-primary submit_btn" >Next</button>
        <a href="<?=site_url("repair_request/index/".$repair_request->uid.'/'.Repair_requests::FORM_TYPE_NONE)?>" class="btn btn-outline-primary">Back</a>
      </div>
    </div> <!-- end of card footer -->


  </div> <!-- end of card body -->

</div> <!-- end of card -->
