<?php
/*
 * Created on October 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<style>
pre {
  white-space: pre-wrap;       /* Customarily forces text to wrap */
  word-wrap: break-word;       /* Optional: breaks long, continuous words or URLs if they overflow */
}
</style>

<div class="modal fade modal  edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?= $response_content ? 'Analysis' : 'Query' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if($query_content): ?>
            <pre>
              <?=$query_content?>
            </pre>
          <?php endif; ?>

          <?php if($response_content): ?>
            <?=$response_content?>
          <?php endif; ?>




        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
