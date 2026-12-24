

<div class="container">

  <div class="col-lg-12 col-md-12 d-flex flex-column align-items-left ps-5">

    <?=$_header_block ?>

    <div class="mb-3 d-flex justify-content-between align-items-center">

      <div class="pagetitle my-4">
        <h1>Repair Request Form</h1>
      </div>

    </div>

    <?php show_errors($errors)?>
		<?php show_flash_message()?>

    <div class="card">


      <div class="card-body">

        <p class="card-text fw-bold pt-4">
          You will only be able to access and print your UPS label after accepting our Terms & Conditions below and completing the repair form.
          You can complete the repair request online, or download the form PDF & complete it offline.
        </p>

        <p class="card-text pt-3">Accept Terms & conditions.</p>
        <p class="card-text border border-secondary p-3">
          By clicking the box below, you confirm that you have read, understood, and agree to our Terms & Conditions and Privacy Policy.
          <a target="_blank" href="<?=$this->config->item('cvelectronics_t_and_c')?>"><?=$this->config->item('cvelectronics_t_and_c')?> <i  class="bi bi-arrow-up-right-square"></i></a>
        </p>


        <div class="form-check">

          <input class="form-check-input" type="checkbox" data-repair_request_uid = "<?=$repair_request->uid?>" value="1" name="accept_t_and_c" id="accept_t_and_c">
          <label class="form-check-label" for="accept_t_and_c" >
            I agree to the above Terms & Condions and Privacy Policy.
          </label>

        </div>





      </div> <!-- end of card body -->

    </div> <!-- end of card -->





    <div class="card mb-3 ">
      <div class="card-body">
        <h4 class="mt-4">Repair Form Options</h4>

        <p class="card-text pt-4">
          You can print the UPS label once you complete a Repair Request Form.
        <?php /*  You can complete the repair request online, or download the form PDF & complete it offline.*/ ?>
        </p>
      </div>

      <div class="row">
        <div class="col-sm-12 col-md-4">
          <div class="card-body">

            <p class="card-text">Download, complete it offline and upload.</p>
            <a href="<?=site_url('repair_request/index/'.$repair_request->uid."/".Repair_requests::FORM_TYPE_OFFLINE)?>" class="btn btn-outline-primary verify_t_c_acceptance">
              Download & Complete it Offline
            </a>
          </div>
        </div>
        <div class="col-sm-12 col-md-4">
          <div class="card-body ">

            <p class="card-text">Complete the repair request online.</p>
            <a href="<?=site_url('repair_request/index/'.$repair_request->uid."/".Repair_requests::FORM_TYPE_ONLINE)?>" class="btn btn-primary verify_t_c_acceptance">
              Complete it Online
            </a>
          </div>
        </div>

        <div class="col-sm-12 col-md-4">
          <div class="card-body ">

            <p class="card-text">Already completed repair form? Click below.</p>
            <a href="<?=site_url('repair_request/index/'.$repair_request->uid."/".Repair_requests::FORM_TYPE_ALREADY_COMPLETED)?>" class="btn btn-primary verify_t_c_acceptance">
              Already Completed
            </a>
          </div>


        </div>


      </div> <!--end of row -->

    </div> <!-- end of card -->

      <?php show_errors($errors)?>

    <div class="card" style="width1:100px; ">
      <img class="card-img-top" src="<?=IMAGE_URL?>repair-request-header.png" alt="Card image">

    </div>

  </div> <!--end of col-12 -->


</div> <!-- end of container inside -->


<?=$_footer_block ?>
