<div class="btn-group mt-2" role="group" aria-label="Basic radio toggle button group">
  <input type="radio" class="btn-check callback_nav_btn" name="callback_nav_btn" value="1" id="customer_notes_type_tab" autocomplete="off"
    onclick="window.location.href = '<?=site_url('callback/customer_notes')?>'" <?= $tab_type == "CUSTOMER_NOTES"?  'checked' : ''?>>
  <label class="btn btn-outline-primary" for="customer_notes_type_tab">Customer Call Backs</label>


  <input type="radio" class="btn-check callback_nav_btn" name="callback_nav_btn"   value="2" id="enquiry_notes_type_tab" autocomplete="off"
  onclick="window.location.href = '<?=site_url('callback/enquiry_notes')?>'" <?= $tab_type == "ENQUIRY_NOTES"?  'checked' : ''?>>
  <label class="btn btn-outline-primary" for="enquiry_notes_type_tab">Enquiry Call Backs</label>


</div>
