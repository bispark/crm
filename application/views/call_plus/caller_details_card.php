<?php
/*
function get_is_field_modified($call_plus_form, $fld_name, $keep_checked = true) {

	if(is_null($call_plus_form)) {
		return $keep_checked;
	}
	if($call_plus_form->is_pending == VALUE_YES) {
	 return	$keep_checked;
	}

		$fields_modified =  @explode(",", $call_plus_form->fields_modified);
		if(!is_array($fields_modified )) {
			$fields_modified = array($fields_modified);
		}

		return in_array($fld_name, $fields_modified);
}
*/


function get_google_phone_search_link($phone) {
 	return str_replace("SEARCH_PHONE", $phone, get_google_search_link());
}
?>
<script>

var google_search_link = '<?=get_google_search_link()?>';
function update_google_search_link(phone) {

	var info_phone_elem = document.getElementById('info_phone');
	if(info_phone_elem) {
		var link = phone ? google_search_link.replace('SEARCH_PHONE', phone) : '';
		info_phone_elem.innerHTML  = link;
	}
}
</script>

<div class="card info-card revenue-card shadow" >
  <div class="card-body"  >
    <div class=" d-flex  justify-content-between align-items-center">
      <h5 class="card-title text-nowrap" >Caller Details</h5>


    </div>

      <div class="row">
        <div class="col-lg-12">


        <ul class="list-group">
				<?php	if($call_plus_form && !$call_plus_form->customer_id): ?>
					<?=$customer_search_block?>
				<?php endif; ?>
				<li class=" d-flex justify-content-end align-items-center">
					<div class="pt-2 pb-3">
					 <span class="me-3">Select All</span><input  type="checkbox"  id="select_all_caller_details"   value="1" />
				 </div>
				</li>

          <li class="list-group-item d-flex justify-content-between align-items-center">
						<div>Phone <span class="crm-required">*</span></div>
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                <input type="text" name="phone" id="phone" class="form-control"  value="<?=set_value('phone', $call_plus_form ? $call_plus_form->phone : '')?>"
                onblur="crm.util.validate_input(this, 'phone'); update_google_search_link(this.value)"
								onchange="set_field_modified('is_phone_modified')"
                />

								<?php if($call_plus_form && $call_plus_form->phone): ?>
                	<?=info_box("info_phone", get_google_phone_search_link($call_plus_form->phone)) ?>
								<?php else: ?>
									<?=info_box("info_phone","")?>
								<?php endif; ?>
							  <div class="clearfix"></div>
                <?=error_box("check_phone", form_error('phone')) ?>
                <div class="clearfix"></div>
              </div>

              <div class="col-1">

								<input  type="checkbox" class="caller_details" name="is_phone_modified" id="is_phone_modified"   value="1" <?=set_checkbox('is_phone_modified',1, get_is_field_modified($call_plus_form, 'phone', false))?>/>

							</div>

            </div> <!--end of row -->

					</div> <!-- end of  col -->
          </li>

					<li class="list-group-item d-flex justify-content-between align-items-center">
						<div>Alternative Phone <span class="crm-required"></span></div>
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                <input type="text" name="phone2" id="phone2" class="form-control"  value="<?=set_value('phone2', $call_plus_form ? $call_plus_form->phone2 : '')?>"
                onblur="crm.util.validate_input(this, 'phone2')"
								onchange="set_field_modified('is_phone2_modified')"
                />

								<?=info_box("info_phone2","")?>
							  <div class="clearfix"></div>
                <?=error_box("check_phone2", form_error('phone2')) ?>
                <div class="clearfix"></div>
              </div>

              <div class="col-1">

								<input  type="checkbox" class="caller_details" name="is_phone2_modified" id="is_phone2_modified"   value="1" <?=set_checkbox('is_phone2_modified',1, get_is_field_modified($call_plus_form, 'phone2', false))?>/>

							</div>

            </div> <!--end of row -->

					</div> <!-- end of  col -->
          </li>

          <?php /*
          <li class="list-group-item d-flex justify-content-between align-items-center">
						<div>Contact Name <span class="crm-required">*</span></div>

            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="contact_name" id="contact_name" class="form-control"  value="<?=set_value('contact_name', $call_plus_form ? $call_plus_form->contact_name : '')?>"
                  onblur="crm.util.validate_input(this, 'contact name')"
									onchange="set_field_modified('is_contact_name_modified')"
                  />
                  <?=info_box("info_contact_name", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_contact_name", form_error('contact_name')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

									  <input  type="checkbox" class="caller_details" name="is_contact_name_modified" id="is_contact_name_modified"   value="1"  <?=set_checkbox('is_contact_name_modified',1, get_is_field_modified($call_plus_form, 'contact_name', false))?>/>
                </div>
              </div> <!--end of row -->

            </div>
          </li>
          */ ?>

          <li class="list-group-item d-flex justify-content-between align-items-center">
						<div>First Name <span class="crm-required">*</span></div>

            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_first_name" id="cp_first_name" class="form-control"  value="<?=set_value('cp_first_name', $call_plus_form ? $call_plus_form->first_name : '')?>"
                  onblur="crm.util.validate_input(this, 'first name')"
									onchange="set_field_modified('is_first_name_modified')"
                  />
                  <?=info_box("info_cp_first_name", 'Maximum 30 characters.') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_first_name", form_error('cp_first_name')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

									  <input  type="checkbox" class="caller_details" name="is_first_name_modified" id="is_first_name_modified"   value="1"  <?=set_checkbox('is_first_name_modified',1, get_is_field_modified($call_plus_form, 'first_name', false))?>/>
                </div>
              </div> <!--end of row -->

            </div>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center">
						<div>Last Name <span class="crm-required">*</span></div>

            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_last_name" id="cp_last_name" class="form-control"  value="<?=set_value('cp_last_name', $call_plus_form ? $call_plus_form->last_name : '')?>"
                  onblur="crm.util.validate_input(this, 'last name')"
									onchange="set_field_modified('is_last_name_modified')"
                  />
                  <?=info_box("info_cp_last_name", 'Maximum 30 characters.') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_last_name", form_error('cp_last_name')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

									  <input  type="checkbox" class="caller_details" name="is_last_name_modified" id="is_last_name_modified"   value="1"  <?=set_checkbox('is_last_name_modified',1, get_is_field_modified($call_plus_form, 'last_name', false))?>/>
                </div>
              </div> <!--end of row -->

            </div>
          </li>




       <?php $read_only_email = false; //$call_plus_form && $call_plus_form->enquiry_id > 0; ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>Email <span class="crm-required"></span></div>
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                    <input
										<?= $read_only_email ? 'readonly': ''?>
										type="text" name="email" id="email" class="form-control"  value="<?=set_value('email', $call_plus_form ? $call_plus_form->email : '')?>"
                    onblur="crm.util.validate_input(this, 'email'); monitor_email_field_change(this.value)"
										onchange="set_field_modified('is_email_modified')"
                    />
                    <?=info_box("info_email", '') ?>
                    <div class="clearfix"></div>
                    <?=error_box("check_email", form_error('email')) ?>
                    <div class="clearfix"></div>
                </div>

                <div class="col-1">

                    <input  type="checkbox" class="caller_details" name="is_email_modified" id="is_email_modified"   value="1" <?=set_checkbox('is_email_modified',1, get_is_field_modified($call_plus_form, 'email', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>
					<li class="list-group-item d-flex justify-content-between align-items-center">
            Job Title
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="job_title" id="job_title" class="form-control"  value="<?=set_value('job_title', $call_plus_form ? $call_plus_form->job_title : '')?>"
                  onblur="crm.util.validate_input(this, 'job title')"
									onchange="set_field_modified('is_job_title_modified')"
                  />
                  <?=info_box("info_job_title", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_job_title", form_error('job_title')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

                    <input  type="checkbox" class="caller_details" name="is_job_title_modified" id="is_job_title_modified"   value="1" <?=set_checkbox('is_job_title_modified',1, get_is_field_modified($call_plus_form, 'job_title', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>


					<li class="list-group-item d-flex justify-content-between align-items-center">
						<div>Lead <span class="crm-required">*</span></div>
						 <div class="col-md-6 col-lg-6">
							<div  class="row" >


								<?php $selected_leads = $call_plus_form && $call_plus_form->lead ? unserialize($call_plus_form->lead): array(); ?>
								<div class="col-11">

									<select  name="lead[]" size="3"  id="lead"  class="form-select" multiple aria-label=""

										onchange=" crm.util.validate_input(this, 'lead'); set_field_modified('is_lead_modified');"
										 >
										 <?php foreach ($lead_options as $option): ?>

										 	<option  value="<?=$option?>" <?= set_select("lead[]",$option, in_array($option, $selected_leads))?>><?=$option?></option>
										 <?php endforeach; ?>


									</select>

									<?=info_box("info_lead", '') ?>
									<div class="clearfix"></div>
									<?=error_box("check_lead", form_error('lead[]')) ?>
									<div class="clearfix"></div>
								</div>
								<div class="col-1">

									<input  type="checkbox" class="caller_details" name="is_lead_modified" id="is_lead_modified"   value="1"  <?=set_checkbox('is_lead_modified',1, get_is_field_modified($call_plus_form, 'lead', false))?>/>


								</div>
							</div><!-- end of row -->
						</div><!-- end of col -->
					</li>


					<li class="list-group-item ">
						<?=$address_search_block?>
					</li>

          <li class="list-group-item d-flex justify-content-between align-items-center">
            Company
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_company" id="cp_company" class="form-control"  value="<?=set_value('cp_company', $call_plus_form ? $call_plus_form->company : '')?>"
                  onblur="crm.util.validate_input(this, 'company')"
									onchange="set_field_modified('is_company_modified')"
                  />
                  <?=info_box("info_cp_company", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_company", form_error('cp_company')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

									<input  type="checkbox" class="caller_details" name="is_company_modified" id="is_company_modified"   value="1" <?=set_checkbox('is_company_modified',1, get_is_field_modified($call_plus_form, 'company', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>

					<li class="list-group-item d-flex justify-content-between align-items-center">
            Address (1)
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_address1" id="cp_address1" class="form-control"  value="<?=set_value('cp_address1', $call_plus_form ? $call_plus_form->address1 : '')?>"
                  onblur="crm.util.validate_input(this, 'address (1)')"
									onchange="set_field_modified('is_address1_modified')"
                  />
                  <?=info_box("info_cp_address1", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_address1", form_error('cp_address1')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

                    <input  type="checkbox" class="caller_details" name="is_address1_modified" id="is_address1_modified"   value="1" <?=set_checkbox('is_address1_modified',1, get_is_field_modified($call_plus_form, 'address1', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>

					<li class="list-group-item d-flex justify-content-between align-items-center">
            Address (2)
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_address2" id="cp_address2" class="form-control"  value="<?=set_value('cp_address2', $call_plus_form ? $call_plus_form->address2 : '')?>"
                  onblur="crm.util.validate_input(this, 'address (2)')"
									onchange="set_field_modified('is_address2_modified')"
                  />
                  <?=info_box("info_cp_address2", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_address2", form_error('cp_address2')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

                    <input  type="checkbox" class="caller_details" name="is_address2_modified" id="is_address2_modified"   value="1" <?=set_checkbox('is_address2_modified',1, get_is_field_modified($call_plus_form, 'address2', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>
					<li class="list-group-item d-flex justify-content-between align-items-center">
            City
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_city" id="cp_city" class="form-control"  value="<?=set_value('cp_city', $call_plus_form ? $call_plus_form->city : '')?>"
                  onblur="crm.util.validate_input(this, 'city')"
									onchange="set_field_modified('is_city_modified')"
                  />
                  <?=info_box("info_cp_city", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_city", form_error('cp_city')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

                    <input  type="checkbox" class="caller_details" name="is_city_modified" id="is_city_modified"   value="1" <?=set_checkbox('is_city_modified',1, get_is_field_modified($call_plus_form, 'city', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>

					<li class="list-group-item d-flex justify-content-between align-items-center">
            State
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_state" id="cp_state" class="form-control"  value="<?=set_value('cp_state', $call_plus_form ? $call_plus_form->state : '')?>"
                  onblur="crm.util.validate_input(this, 'state')"
									onchange="set_field_modified('is_state_modified')"
                  />
                  <?=info_box("info_cp_state", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_state", form_error('cp_state')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

                    <input  type="checkbox" class="caller_details" name="is_state_modified" id="is_state_modified"   value="1" <?=set_checkbox('is_state_modified',1, get_is_field_modified($call_plus_form, 'state', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>

					<li class="list-group-item d-flex justify-content-between align-items-center">
            Postcode
            <div class="col-md-6 col-lg-6">
              <div  class="row" >
                <div class="col-11">
                  <input type="text" name="cp_postcode" id="cp_postcode" class="form-control"  value="<?=set_value('cp_postcode', $call_plus_form ? $call_plus_form->postcode : '')?>"
                  onblur="crm.util.validate_input(this, 'postcode')"
									onchange="set_field_modified('is_postcode_modified')"
                  />
                  <?=info_box("info_cp_postcode", '') ?>
                  <div class="clearfix"></div>
                  <?=error_box("check_cp_postcode", form_error('cp_postcode')) ?>
                  <div class="clearfix"></div>
                </div>

                <div class="col-1">

                    <input  type="checkbox" class="caller_details" name="is_postcode_modified" id="is_postcode_modified"   value="1" <?=set_checkbox('is_postcode_modified',1, get_is_field_modified($call_plus_form, 'postcode', false))?>/>


                </div>
              </div> <!--end of row -->

            </div>
          </li>

					<li class="list-group-item d-flex justify-content-between align-items-center">
						Country
						<div class="col-md-6 col-lg-6">
							<div  class="row" >
								<div class="col-11">
									<input type="text" name="cp_country" id="cp_country" class="form-control"  value="<?=set_value('cp_country', $call_plus_form ? $call_plus_form->country : '')?>"
									onblur="crm.util.validate_input(this, 'country')"
									onchange="set_field_modified('is_country_modified')"
									/>
									<?=info_box("info_cp_country", '') ?>
									<div class="clearfix"></div>
									<?=error_box("check_cp_country", form_error('cp_country')) ?>
									<div class="clearfix"></div>
								</div>

								<div class="col-1">

										<input  type="checkbox" class="caller_details" name="is_country_modified" id="is_country_modified"   value="1" <?=set_checkbox('is_country_modified',1, get_is_field_modified($call_plus_form, 'country', false))?>/>


								</div>
							</div> <!--end of row -->

						</div>
					</li>






        </ul><!-- End Default List group -->
      </div>
    </div> <!-- end of row -->


    <div class="row mt-4 ms-1">
      <div class=" d-flex  align-items-center">

					<input  type="checkbox" name="is_new_customer" id="is_new_customer"   value="1" <?=set_checkbox('is_new_customer',1, $call_plus_form && $call_plus_form->is_new_customer == VALUE_YES )?>/> &nbsp; &nbsp;Select if the customer is new.


					<?php /*
					<input  type="checkbox" name="is_new_customer" id="is_new_customer"   value="1" /> &nbsp; &nbsp;Select if the customer is new.
	*/ ?>

			</div>
   </div> <!-- end of row -->

  </div> <!-- end of card body -->
</div>
