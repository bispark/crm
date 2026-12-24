<div class="card-body ">
  <p class="card-subtitle">If you have any Diagnostics or Images you believe would be helpful please upload below.</p>
  <label for="diagnostics_image" class="form-label"></label>
  <input class="form-control mb-2" name="diagnostics_image" id="diagnostics_image" type="file" accept="<?=repair_request_get_allowed_diagnostics_attachment_types()?>" >
  <?=info_box("info_diagnostics_image", report_request_get_valid_diagnostics_attachment_instruction()) ?>
</div> <!-- end of car body -->
