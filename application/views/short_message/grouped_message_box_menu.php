<div class="col-sm-12 col-md-6">
    <div class="btn-group mt-2" role="group" aria-label="Basic radio toggle button group">
      <input type="radio" class="btn-check" name="sm_status_filter" value="<?=$sm_status_filter == MESSAGE_STATUS_RECEIVED ? VALUE_YES : VALUE_NO?>" id="btnradio1" autocomplete="off"
        onclick="window.location.href = '<?=site_url("short_message/inbox/".$message_type_id)?>'"
       <?= $sm_status_filter == MESSAGE_STATUS_RECEIVED?  'checked' : ''?>>
      <label class="btn btn-outline-primary" for="btnradio1">Inbox</label>

      <input type="radio" class="btn-check" name="sm_status_filter"  value="<?=$sm_status_filter == MESSAGE_STATUS_DRAFT ? VALUE_YES : VALUE_NO ?>" id="btnradio2" autocomplete="off"
      onclick="window.location.href = '<?=site_url("short_message/index/".MESSAGE_STATUS_DRAFT."/".$message_type_id)?>'"
      <?= $sm_status_filter == MESSAGE_STATUS_DRAFT?  'checked' : ''?>>
      <label class="btn btn-outline-primary" for="btnradio2">Drafts</label>

      <input type="radio" class="btn-check" name="sm_status_filter"  value="<?=$sm_status_filter == MESSAGE_STATUS_PROCESSING ? VALUE_YES : VALUE_NO ?>" id="btnradio3" autocomplete="off"
      onclick="window.location.href = '<?=site_url("short_message/index/".MESSAGE_STATUS_PROCESSING."/".$message_type_id)?>'"
      <?= in_array($sm_status_filter, get_short_message_outbox_status_ids())  ?  'checked' : ''?>>
      <label class="btn btn-outline-primary" for="btnradio3">Outbox</label>

      <input type="radio" class="btn-check" name="sm_status_filter"  value="<?=$sm_status_filter == MESSAGE_STATUS_SENT ? VALUE_YES : VALUE_NO ?>" id="btnradio4" autocomplete="off"
      onclick="window.location.href = '<?=site_url("short_message/index/".MESSAGE_STATUS_SENT."/".$message_type_id)?>'"
      <?= $sm_status_filter == MESSAGE_STATUS_SENT ?  'checked' : ''?>>
      <label class="btn btn-outline-primary" for="btnradio4">Sent</label>
  </div>
</div>
