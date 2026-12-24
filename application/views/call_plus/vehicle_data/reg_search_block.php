
<div class="card mt-4 info-card revenue-card shadow" >
  <div class="card-body" style="padding-top:20px;">


    <div class="row mb-3">
      <label for="reg_followup_search_text" class="col-sm-2 col-form-label"></label>
      <div class="col-lg-6 col-12  d-flex align-items-center">
        <input type="text" name="reg_followup_search_text" id="reg_followup_search_text" placeholder="Search by VRM number or VIN number." class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>
      </div>
      <div class="col-sm-2">
        <button  name="reg_lookup"   value="reg_lookup" class="btn btn-outline-primary  my-2 my-sm-0 reg_search_btn"><i class="bi bi-arrow-right"></i></button>

      </div>

    </div> <!--end of row -->

    <div id="make_model_year_filter_block"><?=$make_model_year_filter_block?> </div>

    <div id="action_capture_block"><?=$action_capture_block?> </div>


  </div> <!-- end of card body -->
</div> <!-- end of card -->
