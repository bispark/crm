<?php if($call_summary): ?>
<div class="card info-card revenue-card shadow" >
  <div class="card-body"  >
      <h5 class="card-title text-nowrap" >
        Recent Call Summary
        <i id="call_summary_expanded" class="bi bi-chevron-down ms-3" style="display:inline; cursor: pointer !important"></i>
        <i id="call_summary_collapsed" class="bi bi-chevron-up ms-3" style="display:none; cursor: pointer !important"></i>
      </h5>

      <div class="text-muted call-summary-content" style="display:none;">  @<?=utc_to_london_formatted_dmyhi($call_summary_created_ts)?></div>

      <p class="card-text call-summary-content" style="display:none;">

        <?=$call_summary?>
      </p>


  </div> <!-- end of card body -->
</div>
<?php endif; ?>
