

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

                 <div class="row mb-3">
                   <div class="col-6 col-sm-6 ">
                     <div class="form-check mt-4 ">
                        <input class="form-check-input toggle_customer_settings" type="checkbox" id="hide_customers_having_sent_catalog_in_7days" value="<?=Settings::AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS?>"  <?=$hide_customers_having_catalog_sent_in_7_days == VALUE_YES ? 'checked': ''?> >
                        <label class="form-check-label" for="hide_customers_having_sent_catalog_in_7days">
                          Hide customers having a catalogue sent in the last 7 days.
                        </label>
                      </div>
                   </div>

                   <div class="col-6 col-sm-6 ">
                     <div class="form-check mt-4 ">
                        <input class="form-check-input toggle_customer_settings" type="checkbox" id="show_uk_customers_only" value="<?=Settings::AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY?>"  <?=$show_uk_customers_only == VALUE_YES ? 'checked': ''?> >
                        <label class="form-check-label" for="show_uk_customers_only">
                          Show UK customers only.
                        </label>
                      </div>
                   </div>

                 </div> <!--end of row -->



                  <form action="<?=site_url('auto_lapsed_catalog/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

                    <div class="row mb-3">
                    <label for="filter_customer_type" class="col-sm-2  col-form-label">Customer Type</label>
                    <div class="col-8 col-sm-4 ">
                      <select name="filter_customer_type" id= "filter_customer_type"  class="form-select" onchange="this.form.submit()">
                        <option  value="all" <?= !$filter_customer_type ? "selected" : ""?>>All </option>
                        <?php foreach ($customer_types as $customer_type): ?>
                          <option  value="<?=$customer_type?>" <?=$filter_customer_type == $customer_type ? "selected" : ""?>><?=ucwords_null($customer_type)?></option>
                        <?php endforeach; ?>
                      </select>
                   </div>

                   </div> <!--end of row -->
                 </form>



          </div> <!-- end of card body -->
        </div> <!-- end of card -->


</section>
