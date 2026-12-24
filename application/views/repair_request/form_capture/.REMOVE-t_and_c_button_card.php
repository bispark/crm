<div class="card">


  <div class="card-body">
    <p class="card-text pt-3">Accept Terms & conditions.</p>
    <p class="card-text border border-secondary p-3">
      By clicking the box below, you confirm that you have read, understood, and agree to our Terms & Conditions and Privacy Policy.
      <a target="_blank" href="<?=$this->config->item('cvelectronics_t_and_c')?>"><?=$this->config->item('cvelectronics_t_and_c')?> <i  class="bi bi-arrow-up-right-square"></i></a>
    </p>


    <div class="form-check">
      <input class="form-check-input" type="checkbox" value="1" name="accept_t_and_c" id="accept_t_and_c">
      <label class="form-check-label" for="accept_t_and_c">
        I agree to the above Terms & Condions and Privacy Policy.
      </label>
    </div>


    <div class="card-footer row mb-3">
      <div class="col-12" align="right">
        <button type="submit" name="<?=$action_name?>"  id="<?=$next_button_id?>" value="<?=$action_name?>" class="btn btn-primary submit_btn" >Next</button>
        <a href="<?=site_url("repair_request/index/".$repair_request->uid.'/'.Repair_requests::FORM_TYPE_NONE)?>" class="btn btn-outline-primary">Back</a>
      </div>
    </div> <!-- end of card footer -->


  </div> <!-- end of card body -->

</div> <!-- end of card -->
