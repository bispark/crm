
<div class="row mb-3">
    <label for="cemc_ids" class="col-md-4 col-lg-3 col-form-label">Customer (or Enquiry / Marketing Lead / Contact) Ids: <span class="crm-required">*</span></label>
    <?php
    $args = array(
      'name' => 'cemc_ids',
          'id'          => 'cemc_ids',
        'value'       =>	set_value('cemc_ids', ''),
          'rows'        => '3',
          'cols'        => '7',
          'class' => "form-control",
          'onblur'=>"crm.util.validate_input(this, 'customer / enquiry / marketing lead / contact Ids')"
    );

    ?>
    <div class="col-md-8 col-lg-4">
      <?= form_textarea( $args);?>

      <?=info_box("info_cemc_ids", 'Customer / Enquiry / Marketing Lead / contact Ids (e.g. 1039, E00029, M00004, CN00018) separated by space, comma or newline.') ?>
      <div class="clearfix"></div>
      <?=error_box("check_cemc_ids", form_error('cemc_ids')) ?>
      <div class="clearfix"></div>
    </div>

</div>

<div class="row mb-3">
  <label for="template_id" class="col-md-4 col-lg-3 col-form-label">Template: <span class="crm-required">*</span></label>
  <div class="col-md-8 col-lg-4">
    <?php $selected_template_id = $catalog_request ? $catalog_request->template_id : ''; ?>

    <select name="template_id[]" id= "template_id"  class="form-select" aria-label="" multiple >
      <?php foreach ($templates as $template): ?>
        <option  value="<?=$template->id?>|<?=$template->name?>" <?= set_select("template_id[]", $template->id."|".$template->name, $selected_template_id == $template->id)?>><?=$template->name?></option>
        <?php /*
        <option  value="<?=$template->id?>|<?=$template->name?>" <?=$selected_template_id == $template->id ? "selected" : ""?>><?=$template->name?></option>
        */ ?>
      <?php endforeach; ?>


    </select>
    <?=info_box("info_template_id", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_template_id", form_error('template_id[]')) ?>
    <div class="clearfix"></div>
  </div>
</div>


<div class="row mb-3">
  <label for="reason" class="col-md-4 col-lg-3 col-form-label">Reason: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-4">
    <?php $selected_reason = $catalog_request ? $catalog_request->reason : ''; ?>

    <select name="reason" id= "reason"  class="form-select" aria-label="" >
      <?php foreach ($reasons as $reason): ?>
        <option  value="<?=$reason?>" <?=$selected_reason == $reason? "selected" : ""?>><?=$reason?></option>
      <?php endforeach; ?>


    </select>
    <?=info_box("info_reason", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_reason", form_error('reason')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="row mb-3">
  <label for="is_first_class" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
  <div class="col-md-8 col-lg-4">
    <input  type="checkbox" name="is_first_class" id="is_first_class"   value="1"   <?=$catalog_request && $catalog_request->is_first_class == VALUE_YES  ? 'checked': '' ?>  /> First class
    <?=info_box("info_is_first_class", 'Select to request first class mail.') ?>
    <div class="clearfix"></div>
    <?=error_box("check_is_first_class", form_error('is_first_class')) ?>
    <div class="clearfix"></div>
  </div>
</div>

<div class="modal-footer">

  <input type="button" name="update"  value="Save" class="btn btn-primary update_multiple_catalog_request_dlg_btn" /> &nbsp;
  <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
</div>
