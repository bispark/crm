
<script>
function set_status_filter (status_id) {
  window.location.href = '<?=site_url($method_url) ?>/' + status_id + '/<?=$message_type_id?>';
}


function get_folder_url (status_id) {
	return '<?=site_url($method_url) ?>/' + status_id + '/<?=$message_type_id?>';
}

</script>

<div class="col-sm-12 col-md-6">
  <div class="btn-group mt-2" role="group" aria-label="Basic radio toggle button group">
    <input type="radio" class="btn-check" name="sm_status_filter" value="<?=$sm_status_filter == MESSAGE_STATUS_RECEIVED ? VALUE_YES : VALUE_NO?>" id="btnradio1" autocomplete="off"
      onclick="set_status_filter(<?= MESSAGE_STATUS_RECEIVED?>)"
     <?= $sm_status_filter == MESSAGE_STATUS_RECEIVED?  'checked' : ''?>>
    <label class="btn btn-outline-primary" for="btnradio1">Inbox</label>

    <input type="radio" class="btn-check" name="sm_status_filter"  value="<?=$sm_status_filter == MESSAGE_STATUS_DRAFT ? VALUE_YES : VALUE_NO ?>" id="btnradio2" autocomplete="off"
    onclick="set_status_filter(<?= MESSAGE_STATUS_DRAFT?>)"
    <?= $sm_status_filter == MESSAGE_STATUS_DRAFT?  'checked' : ''?>>
    <label class="btn btn-outline-primary" for="btnradio2">Drafts</label>

    <input type="radio" class="btn-check" name="sm_status_filter"  value="<?=$sm_status_filter == MESSAGE_STATUS_PROCESSING ? VALUE_YES : VALUE_NO ?>" id="btnradio3" autocomplete="off"
    onclick="set_status_filter(<?= MESSAGE_STATUS_PROCESSING?>)"
    <?= in_array($sm_status_filter, get_short_message_outbox_status_ids())  ?  'checked' : ''?>>
    <label class="btn btn-outline-primary" for="btnradio3">Outbox</label>

    <input type="radio" class="btn-check" name="sm_status_filter"  value="<?=$sm_status_filter == MESSAGE_STATUS_SENT ? VALUE_YES : VALUE_NO ?>" id="btnradio4" autocomplete="off"
    onclick="set_status_filter(<?= MESSAGE_STATUS_SENT?>)"
    <?= $sm_status_filter == MESSAGE_STATUS_SENT ?  'checked' : ''?>>
    <label class="btn btn-outline-primary" for="btnradio4">Sent</label>
</div>
</div>
