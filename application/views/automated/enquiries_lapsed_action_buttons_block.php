<section class="section ">
     <div class="row">
        <div class="card ">
          <div class="card-body">

             <form action="<?=site_url('automated/lapsed_enquiries')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
               <div class="row pt-3">
                    <input type="hidden" name="selected_enquiry_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >
                    <input type="hidden" name="selected_message_template_id" id ="selected_message_template_id" value="<?=$selected_message_template_id?>" >
                    <input type="hidden" name="selected_sender_id" id ="selected_sender_id" value="<?=$selected_sender_id?>" >


                    <div class="col-12 col-sm-3">
                        <button type="submit" onclick="return confirm_send_mail()" class="btn btn-primary" name="send_lapsed_emails" value="send_lapsed_emails" title="send lapsed emails" >Send  Emails</button>
                    </div>
                    <div class="col-12 col-sm-3">
                      <div class="row pb-3" id="schedule_block_<?=$action_block_suffix?>" style="display:none;">
                         <div class="col-6">
                          <input type="date" name="schedule_date" id="schedule_date" class="form-control"  value="<?=date('Y-m-d')?>" />
                         </div>
                        <div class="col-4">
                             <select name="schedule_hour" id="schedule_hour"  class="form-select">
                               <?php $default_schedule_hour = get_default_schedule_hour(); ?>
                               <?php for ($i=1; $i <= 24; $i++): ?>
                                 <?php $label = ($i > 12) ?  str_pad(($i - 12),2,"0",STR_PAD_LEFT). " PM" : str_pad($i,2,"0",STR_PAD_LEFT). " AM"; ?>
                                 <option <?=$i == $default_schedule_hour ? 'selected': ''?> value="<?=$i?>"><?=$label?></option>
                               <?php endfor; ?>

                              </select>
                        </div>
                      </div><!-- end of row -->
                      <button type="submit" onclick="return schedule_action('<?=$action_block_suffix?>')" class="btn btn-primary mt-2 mt-sm-0" name="schedule_lapsed_emails" value="schedule_lapsed_emails" title="schedule lapsed emails" ><span id="schedule_btn_label_<?=$action_block_suffix?>">Schedule</span></button>
                    </div>
                    <div class="col-12 col-sm-3">
                     <button type="submit"  onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="skip_lapsed_emails" value="skip_lapsed_emails" title="skip lapsed emails" >Skip 10+ Days</button>
                    </div>

                    <div class="col-12 col-sm-3">
                     <button type="submit"  onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="exclude_from_lapsed" value="exclude_from_lapsed" title="exclude from lapsed campaign" >Exclude from Lapsed</button>
                    </div>
                </div> <!--end of row -->
               </form>
             </div>
          </div>
      </div>
</section>
