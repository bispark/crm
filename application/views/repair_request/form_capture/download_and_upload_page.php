

<div class="container">

  <div class="col-lg-12 col-md-12 d-flex flex-column align-items-left ps-5">

    <?=$_header_block ?>

    <div class="  mb-4 d-flex justify-content-between align-items-center">

      <div class="pagetitle my-4">
        <h1>Repair Request Form</h1>
      </div>

    </div>

    <?php show_errors($errors)?>
    <?php show_flash_message()?>

    <?php if($repair_request->form_type_id != Repair_requests::FORM_TYPE_ALREADY_COMPLETED): ?>

      <div class="card">
        <div class="card-body">

          <p class="card-text pt-3">
            Please download the Repair Request Form PDF. You can edit and upload the PDF. Or take a print, complete it, scan it & upload.
        </p>


          <p class="card-text">Click below to downlad the form PDF.</p>
          <a target="_blank" href="<?=site_url('repair_request/download_offline_form/'.$repair_request->uid)?>" class="btn btn-outline-primary"><i class="bi bi-file-pdf"> </i> Download Repair Request Form</a>
        </div><!-- end of card body -->
      </div> <!-- end of card -->

  <?php endif; ?>
    <form onsubmit="return validate_file_upload();" enctype="multipart/form-data" action="<?=site_url('repair_request/index/'.$repair_request->uid.'/'.$repair_request->form_type_id)?>" method="post" class="needs-validation" accept-charset="utf-8" novalidate>

      <input type="hidden" name="cve_token" value="<?=$csrf_token?>" />

      <div class="row">
        <div class="col-sm-12 col-md-6">

          <?php if($repair_request->form_type_id != Repair_requests::FORM_TYPE_ALREADY_COMPLETED): ?>

            <div class="card-body">
              <div class="pt-3 pb-3">
                <p class="card-subtitle">Upload the completed Repair Request Form PDF.</p>
                <label for="completed_offline_form" class="form-label"></label>
                <input class="form-control mb-2" name="completed_offline_form" id="completed_offline_form" type="file" accept="application/pdf" >
                <?=info_box("info_completed_offline_form", report_request_get_valid_form_attachment_instruction()) ?>
              </div>
            </div> <!-- end of card body -->

          <?php endif; ?>


            <?=$diagnostics_upload_block?>


        </div> <!-- end of col -6 -->
        <div class="col-sm-12 col-md-6">
          <?php if($repair_request->form_type_id != Repair_requests::FORM_TYPE_ALREADY_COMPLETED): ?>
              <div class="card-body ">

                <p class="card-text pt-3">If you have already included the repair request form in the parcel, please select below.</p>

                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" name="repair_form_in_parcel" id="repair_form_in_parcel">
                  <label class="form-check-label" for="repair_form_in_parcel">
                    Repair Request Form in the parcel / Already Supplied Faults.
                  </label>
                </div>
              </div>
          <?php endif; ?>
        </div>


      </div> <!--end of row -->




     <?=$next_and_back_button_card?>

    </form>
  </div> <!--end of col-12 -->


</div> <!-- end of container inside -->


<?=$_footer_block ?>
