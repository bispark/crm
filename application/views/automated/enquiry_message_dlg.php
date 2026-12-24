<?php
/*
 * Created on August 23, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>




<div class="modal fade modal  edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Enquiry ~ <?=get_enquiry_number_formatted($enquiry->id)?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>
            <?=$enquiry->message?>
          </p>




        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
