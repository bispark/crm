
<div class="card info-card revenue-card shadow show-if-customer"  style="display:<?=$customer_id ? 'block': 'none'?>">
  <div class="card-body"  >
    <h5 class="card-title text-nowrap" >Customer Details</h5>

      <div class="row">


        <ul class="list-group">

					<li class="list-group-item d-flex justify-content-between align-items-center">

						<div class="ms-0">Welcome Box Sent</div>
						<div class="btn-group " role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="welcome_box_sent" value="<?=VALUE_YES?>" id="btnradio_welcome_box_sent_yes" autocomplete="off"
              <?=set_radio ('welcome_box_sent', VALUE_YES, ($call_plus_form && $call_plus_form->welcome_box_sent ==VALUE_YES))?>
              >
							<label class="btn btn-outline-primary" for="btnradio_welcome_box_sent_yes">Yes</label>

							<input type="radio" class="btn-check" name="welcome_box_sent" value="<?=VALUE_NO?>" id="btnradio_welcome_box_sent_no" autocomplete="off"
              <?php /*
              <?=  !$call_plus_form || ($call_plus_form && $call_plus_form->welcome_box_sent == VALUE_NO)?  'checked' : ''?>
              */ ?>
              <?=set_radio ('welcome_box_sent', VALUE_NO, !$call_plus_form ||  ($call_plus_form && $call_plus_form->welcome_box_sent ==VALUE_NO))?>
              >
							<label class="btn btn-outline-primary" for="btnradio_welcome_box_sent_no">No</label>


						</div>

						<div class="ms-0">Welcome Pack Sent</div>
						<div class="btn-group ms-2" role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="welcome_pack_sent" value="<?=VALUE_YES?>" id="btnradio_welcome_pack_sent_yes" autocomplete="off"

              <?=set_radio ('welcome_pack_sent', VALUE_YES, ($call_plus_form && $call_plus_form->welcome_pack_sent ==VALUE_YES))?>
              >
							<label class="btn btn-outline-primary" for="btnradio_welcome_pack_sent_yes">Yes</label>

							<input type="radio" class="btn-check" name="welcome_pack_sent" value="<?=VALUE_NO?>" id="btnradio_welcome_pack_sent_no" autocomplete="off"

                <?=set_radio ('welcome_pack_sent', VALUE_NO, !$call_plus_form ||  ($call_plus_form && $call_plus_form->welcome_pack_sent ==VALUE_NO))?>
              >
							<label class="btn btn-outline-primary" for="btnradio_welcome_pack_sent_no">No</label>


						</div>

          </li>


					<li class="list-group-item d-flex justify-content-between align-items-center">
	          <div>Customer Type</div>
	          <div class="col-md-8 col-lg-8">
	            <div  class="row" >


	              <div class="col-11">

	                <select  name="customer_type" size="3"  id="customer_type"  class="form-select"  aria-label=""
	                  onchange="set_field_modified('is_customer_type_modified')"
	                   >
	                  <?php foreach ($customer_type_options as $option): ?>
                      <?php /*
	                    <option  value="<?=$option?>" <?= ($call_plus_form && $call_plus_form->customer_type == $option) ? 'selected' : '';?>><?=$option?></option>
                      */ ?>
                      <option  value="<?=$option?>" <?= set_select("customer_type",$option, ($call_plus_form && $call_plus_form->customer_type == $option))?>><?=$option?></option>
	                  <?php endforeach; ?>


	                </select>

	                <?=info_box("info_customer_type", '') ?>
	                <div class="clearfix"></div>
	                <?=error_box("check_customer_type", form_error('customer_type')) ?>
	                <div class="clearfix"></div>
	              </div>
	              <div class="col-1">

	                <input  type="checkbox" name="is_customer_type_modified" id="is_customer_type_modified"   value="1"  <?=set_checkbox('is_customer_type_modified',1, get_is_field_modified($call_plus_form, 'customer_type', false))?>/>


	              </div>
	            </div><!-- end of row -->
	          </div><!-- end of col -->
	        </li>

          <li class="list-group-item d-flex justify-content-between align-items-center">
	          <div>Account Type</div>
	          <div class="col-md-8 col-lg-8">
	            <div  class="row" >


	              <div class="col-11">

	                <select  name="account_type" size="3"  id="account_type"  class="form-select"  aria-label=""
	                  onchange="set_field_modified('is_account_type_modified')"
	                   >
	                  <?php foreach ($account_type_options as $option): ?>
                      <?php /*
	                    <option  value="<?=$option?>" <?= ($call_plus_form && $call_plus_form->account_type == $option) ? 'selected' : '';?>><?=substr($option, 0, 20)?></option>
                      */ ?>
                      <option  value="<?=$option?>" <?= set_select("account_type",$option, ($call_plus_form && $call_plus_form->account_type == $option))?>><?=$option?></option>
	                  <?php endforeach; ?>


	                </select>

	                <?=info_box("info_account_type", '') ?>
	                <div class="clearfix"></div>
	                <?=error_box("check_account_type", form_error('account_type')) ?>
	                <div class="clearfix"></div>
	              </div>
	              <div class="col-1">

	                <input  type="checkbox" name="is_account_type_modified" id="is_account_type_modified"   value="1"  <?=set_checkbox('is_account_type_modified',1, get_is_field_modified($call_plus_form, 'account_type', false))?>/>


	            </div><!-- end of row -->
	          </div><!-- end of col -->
	        </li>


        </ul><!-- End Default List group -->

    </div> <!-- end of row -->


  </div> <!-- end of card body -->
</div>
