<style>
       .custom-checkbox  {
          color: #198754;
           border-color: #198754;
       }

</style>

<div class="card info-card revenue-card shadow" >
  <div class="card-body"  >
    <h5 class="card-title text-nowrap" >Call Type </h5>

    <div  class="btn-group flex-wrap" role="group" aria-label="Basic radio toggle button group">
      <input type="radio"   class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR?>" id="btnradio_type_collection_repair" autocomplete="off" <?=  set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR, !$call_plus_form || ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_collection_repair"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR)?></label>

      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY?>" id="btnradio_type_collection_warranty" autocomplete="off"  <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY))?> >
      <label class="btn btn-outline-primary" for="btnradio_type_collection_warranty"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY)?></label>

      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF?>" id="btnradio_type_customer_drop_off" autocomplete="off"  <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF))?> >
      <label class="btn btn-outline-primary" for="btnradio_type_customer_drop_off"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF)?></label>


      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_ENQUIRY_12V?>" id="btnradio_type_enquiry_12v" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_ENQUIRY_12V, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_ENQUIRY_12V))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_enquiry_12v"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_ENQUIRY_12V)?></label>

      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_ENQUIRY_24V?>" id="btnradio_type_enquiry_24v" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_ENQUIRY_24V, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_ENQUIRY_24V))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_enquiry_24v"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_ENQUIRY_24V)?></label>

      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_CURRENT_JOB?>" id="btnradio_type_current_job" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_CURRENT_JOB, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_CURRENT_JOB))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_current_job"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_CURRENT_JOB)?></label>

      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_PREVIOUS_JOB?>" id="btnradio_type_previous_job" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_PREVIOUS_JOB, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_PREVIOUS_JOB))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_previous_job"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_PREVIOUS_JOB)?></label>


      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY?>" id="btnradio_type_missed_opportunity" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_missed_opportunity"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY)?></label>

      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_CHASING_CREDIT?>" id="btnradio_type_chasing_credit" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_CHASING_CREDIT, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_CHASING_CREDIT))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_chasing_credit"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_CHASING_CREDIT)?></label>

      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_TRANSFER?>" id="btnradio_type_transfer" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_TRANSFER, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_TRANSFER))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_transfer"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_TRANSFER)?></label>


      <input type="radio" class="btn-check call-type_cbx" name="call_type_id" value="<?=Call_plus_forms::CALL_TYPE_OTHER?>" id="btnradio_type_other" autocomplete="off" <?=set_radio ('call_type_id', Call_plus_forms::CALL_TYPE_OTHER, ($call_plus_form && $call_plus_form->call_type_id == Call_plus_forms::CALL_TYPE_OTHER))?>>
      <label class="btn btn-outline-primary" for="btnradio_type_other"><?=get_call_type_label(Call_plus_forms::CALL_TYPE_OTHER)?></label>

    </div>
    



    <div class="row mt-3" id="call_plus_missed_opportunity_block" style="display:<?= $is_missed_opportunity_call_type ? 'block': 'none' ?>">
      <label for="missed_opportunity_part_description" class="col-md-4 col-lg-3 col-form-label">Part Description: <span class="crm-required">*</span></label>
      <div class="col-md-8 col-lg-12">
        <textarea name="missed_opportunity_part_description" id="missed_opportunity_part_description" class="form-control"
        onblur="crm.util.validate_input(this, 'part description')" >
        <?=set_value('missed_opportunity_part_description', $call_plus_form ? $call_plus_form->missed_opportunity_part_description : '')?>
       </textarea>
        <?=info_box("info_missed_opportunity_part_description", '') ?>
        <div class="clearfix"></div>
        <?=error_box("check_missed_opportunity_part_description", form_error('missed_opportunity_part_description')) ?>
        <div class="clearfix"></div>
      </div>
    </div>





  </div> <!-- end of card body -->
</div>
