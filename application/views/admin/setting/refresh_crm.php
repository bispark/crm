

<script >
	var time_in_hours_rules = "<?= $this->config->item('setting_time_in_hours_rules');?>";

</script>

<div class="pagetitle">
	<h1>Refresh CRM</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">

			<?php if (in_array($refresh_status_val, array(Settings:: JOB_PENDING, Settings:: JOB_INPROGRESS))): ?>

					<div class="row mt-4">

						<label for="time_in_hours" class="col-md-4 col-lg-3 col-form-label">CRM (<?=ucwords_null(str_replace ("_", " ", $refresh_type))?>) refresh request status: </label>
						<div class="col-6 col-md-2">
							 <?= get_crm_refresh_status_label($refresh_status_val);?>
						</div>



					</div>


			<?php else: ?>
				<div class="row mt-4 ">
					<?php $cls = str_contains($last_message, "ERROR") ? 'alert-danger' : 'alert-success'; ?>
					<?php if($last_message): ?>
						<div class="alert <?=$cls?>" ><?=$last_message?></div>
					<?php endif;?>
				</div>

					<div class="row mt-4">
						<label for="time_in_hours" class="col-md-4 col-lg-3 col-form-label">Past Duration (in Hours) for Data Refresh: <span class="crm-required">*</span></label>
						<div class="col-6 col-md-2">
							<input type="text" name="time_in_hours" id="time_in_hours" class="form-control"  value="<?= $time_in_hours ? $time_in_hours: set_value('time_in_hours')?>"
								onblur="crm.util.validate_input(this, 'time (in hours)')"
							/>
							<?=info_box("info_time_in_hours", '') ?>
							<div class="clearfix"></div>
							<?=error_box("check_time_in_hours", form_error('time_in_hours')) ?>
						</div>
				</div>

				<div class="row mt-5">
					<label for="refresh_type" class="col-md-4 col-lg-3 col-form-label">Type: <span class="crm-required">*</span></label>
					<div class="col-6 col-md-6">

		          <div class="btn-group " role="group" aria-label="Basic radio toggle button group">

							 <input type="radio" class="btn-check" name="refresh_type"  value="customers" id="btnradio_customers" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'customers' ?  'checked' : ''?>>
							 <label class="btn btn-outline-primary" for="btnradio_customers">Customers</label>

							 <input type="radio" class="btn-check" name="refresh_type"  value="orders" id="btnradio_orders" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'orders' ?  'checked' : ''?>>
							<label class="btn btn-outline-primary" for="btnradio_orders">Orders</label>



							<input type="radio" class="btn-check" name="refresh_type"  value="invoices" id="btnradio_invoices" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'invoices' ?  'checked' : ''?>>
						 <label class="btn btn-outline-primary" for="btnradio_invoices">Invoices</label>

						 <input type="radio" class="btn-check" name="refresh_type"  value="customer_dates" id="btnradio_customer_dates" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'customer_dates' ?  'checked' : ''?>>
						 <label class="btn btn-outline-primary" for="btnradio_customer_dates">Customer Review Dates</label>



						 <input type="radio" class="btn-check" name="refresh_type"  value="parts" id="btnradio_parts" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'parts' ?  'checked' : ''?>>
						 <label class="btn btn-outline-primary" for="btnradio_parts">Parts</label>


						 <input type="radio" class="btn-check" name="refresh_type"  value="twilio_messages" id="btnradio_twilio_messages" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'twilio_messages' ?  'checked' : ''?>>
						 <label class="btn btn-outline-primary" for="btnradio_twilio_messages">Short Messages</label>



		            <input type="radio" class="btn-check" name="refresh_type"  value="call_logs" id="btnradio_call_logs" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'call_logs' ?  'checked' : ''?>>
		            <label class="btn btn-outline-primary" for="btnradio_call_logs">Call Logs</label>

								<input type="radio" class="btn-check" name="refresh_type"  value="custom_fields" id="btnradio_custom_fields" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'custom_fields' ?  'checked' : ''?>>
		            <label class="btn btn-outline-primary" for="btnradio_custom_fields">Custom Fields</label>

								<input type="radio" class="btn-check" name="refresh_type"  value="catalog_templates" id="btnradio_catalog_templates" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'catalog_templates' ?  'checked' : ''?>>
		            <label class="btn btn-outline-primary" for="btnradio_catalog_templates">Catalogue Templates</label>

								<input type="radio" class="btn-check" name="refresh_type"  value="part_analysis_summary" id="btnradio_part_analysis_summary" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'part_analysis_summary' ?  'checked' : ''?>>
		            <label class="btn btn-outline-primary" for="btnradio_part_analysis_summary">Part Analysis</label>



								<input type="radio" class="btn-check" name="refresh_type"  value="mailchimp_campaign_notes" id="btnradio_mailchimp_campaign_notes" autocomplete="off" <?= $refresh_type  && $refresh_type  == 'mailchimp_campaign_notes' ?  'checked' : ''?>>
								<label class="btn btn-outline-primary" for="btnradio_mailchimp_campaign_notes">Mailchimp Campaigns/Notes</label>


								<input type="radio" class="btn-check" name="refresh_type" value="all" id="btnradio_all" autocomplete="off" <?= !$refresh_type || $refresh_type == 'all'?  'checked' : ''?>>
							 <label class="btn btn-outline-primary" for="btnradio_all">All</label>




		        </div>
						<?=info_box("info_refresh_type", 'Select All option for a complete CRM refresh.') ?>
						<div class="clearfix"></div>
						<?=error_box("check_refresh_type", form_error('refresh_type')) ?>
					</div>
			</div>

				<div class="row mt-4 mb-4">
					<div class="col-5 col-md-5" style="text-align:right;">
				  	<input type="button" name="run"  value="Run" class="btn btn-primary refresh-crm" />

					</div>
				</div>

			<?php endif; ?>
</section>
