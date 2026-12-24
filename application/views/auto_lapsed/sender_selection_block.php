

<section class="section ">

        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>



                 <div class="row mb-3">

                   <?php if (get_is_admin()): ?>
                     <label for="sender_id" class="col-sm-3 col-form-label">Sender</label>



                     <div class="col-8 col-sm-3 ">

                       <select name="sender_id" id= "sender_id"  class="form-select" aria-label="" >
                         <?php foreach ($users as $user): ?>
                           <option  value="<?=$user->id?>" <?=$selected_sender_id == $user->id ? "selected" : ""?>><?=ucwords_null($user->first_name. " ".$user->last_name)?></option>
                         <?php endforeach; ?>
                       </select>


  									 </div>
                      <?php endif; ?>





                 </div>

                 <div class="row">
                   <div class="form-check mt-4 col-6 ">
                      <input class="form-check-input" type="checkbox" id="hide_customers_having_sent_email_in_7days" value="<?=Settings::LAPSED_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_EMAIL_IN_7_DAYS?>"  <?=$hide_customers_having_email_sent_in_7_days == VALUE_YES ? 'checked': ''?> >
                      <label class="form-check-label" for="hide_customers_having_sent_email_in_7days">
                        Hide customers having an email sent in the last 7 days.
                      </label>
                    </div>

                    <div class="form-check mt-4 col-6">
                       <input class="form-check-input" type="checkbox" id="show_gb_customers_only" value="<?=Settings::LAPSED_CUSTOMER_SHOW_GB_CUSTOMERS_ONLY?>"  <?=$show_gb_customers_only == VALUE_YES ? 'checked': ''?> >
                       <label class="form-check-label" for="show_gb_customers_only">
                         Show GB customers only.
                       </label>
                     </div>
                 </div>


          </div> <!-- end of card body -->
        </div> <!-- end of card -->


</section>
