<script >


	var contact_name_rules = "<?= $this->config->item('repair_request_contact_name_rules'); ?>";
	var company_rules = "<?= $this->config->item('repair_request_company_rules'); ?>";
	var address1_rules = "<?= $this->config->item('repair_request_address1_rules'); ?>";
	var address2_rules = "<?= $this->config->item('repair_request_address2_rules'); ?>";

	var state_rules = "<?= $this->config->item('repair_request_state_rules'); ?>";
	var postcode_rules = "<?= $this->config->item('repair_request_postcode_rules'); ?>";
	var country_rules = "<?= $this->config->item('repair_request_country_rules'); ?>";

	var cve_order_reference_rules = "<?= $this->config->item('repair_request_cve_order_reference_rules'); ?>";
	var customer_reference_rules = "<?= $this->config->item('repair_request_customer_reference_rules'); ?>";
	var phone_rules = "<?= $this->config->item('repair_request_phone_rules'); ?>";
	var email_rules = "<?= $this->config->item('repair_request_email_rules'); ?>";
	var make_rules = "<?= $this->config->item('repair_request_make_rules'); ?>";
	var model_rules = "<?= $this->config->item('repair_request_model_rules'); ?>";
	var reg_number_rules = "<?= $this->config->item('repair_request_reg_number_rules'); ?>";
	var chassis_number_rules = "<?= $this->config->item('repair_request_chassis_number_rules'); ?>";
	var fault_description_rules = "<?= $this->config->item('repair_request_fault_description_rules'); ?>";
	var repair_description_rules = "<?= $this->config->item('repair_request_repair_description_rules'); ?>";

</script>




<div class="container">

	<div class="col-lg-12 col-md-12 d-flex flex-column align-items-left ps-5">

		<?=$_header_block ?>

		<div class=" mt-4 mb-4 d-flex justify-content-between align-items-center">

			<div class="pagetitle my-4">
				<h1>Repair Request Form</h1>
			</div>

		</div>





		<?php show_errors($errors)?>
		<?php show_flash_message()?>

		<form id="repair_request_form_online"  enctype="multipart/form-data"  action="<?=site_url('repair_request/index/'.$repair_request->uid."/".Repair_requests:: FORM_TYPE_ONLINE)?>" method="post" class=" needs-validation" accept-charset="utf-8" novalidate>

		<input type="hidden" name="cve_token" id="cve_token" value="<?=$csrf_token?>" />
		<div class="card mb-3 mt-3">

			<div class="card-body">
				<div class="row mb-3 pt-3">
					<p class="info-label" > Fields marked (*) are mandatory.</p>
				</div>








					<?=$customer_details_block?>
					<?=$vehicle_details_block?>




					<div class="row mb-3">
						<label for="is_return_collection_address_same" class="col-md-4 col-lg-3 col-form-label">Is Your Return Address Same as Collection Address? <span class="crm-required"></span></label>
						<div class="col-md-8 col-lg-4">
							<input type="checkbox" name="is_return_collection_address_same" id="is_return_collection_address_same"  value="1"  <?=set_checkbox('is_return_collection_address_same',1,'')?>/> Yes

							<?=info_box("info_is_return_collection_address_same", '') ?>
							<div class="clearfix"></div>
							<?=error_box("check_is_return_collection_address_same", form_error('is_return_collection_address_same')) ?>
							<div class="clearfix"></div>
						</div>
					</div> <!--end of row -->

					<div class="row mb-3">
						<label for="is_billing_collection_address_same" class="col-md-4 col-lg-3 col-form-label">Is Your Billing Address Same as Collection Address? <span class="crm-required"></span></label>
						<div class="col-md-8 col-lg-4">
							<input type="checkbox" name="is_billing_collection_address_same" id="is_billing_collection_address_same"  value="1"  <?=set_checkbox('is_billing_collection_address_same',1,'')?> /> Yes

							<?=info_box("info_is_billing_collection_address_same", '') ?>
							<div class="clearfix"></div>
							<?=error_box("check_is_billing_collection_address_same", form_error('is_billing_collection_address_same')) ?>
							<div class="clearfix"></div>
						</div>
					</div> <!--end of row -->

					<div class="row mb-3">
						<label for="is_vehicle_diagnostices_attached" class="col-md-4 col-lg-3 col-form-label">Are Your Full Vehicle Diagnostics Printed & Attached? <span class="crm-required"></span></label>
						<div class="col-md-8 col-lg-4">
							<input type="checkbox" name="is_vehicle_diagnostices_attached" id="is_vehicle_diagnostices_attached"  value="1"  <?=set_checkbox('is_vehicle_diagnostices_attached',1,'')?>/> Yes

							<?=info_box("info_is_vehicle_diagnostices_attached", '') ?>
							<div class="clearfix"></div>
							<?=error_box("check_is_vehicle_diagnostices_attached", form_error('is_vehicle_diagnostices_attached')) ?>
							<div class="clearfix"></div>
						</div>
					</div> <!--end of row -->


					<div class="row mb-3">
								<label for="repair_description"  class="form-label">Description of Item/s for Repair: <span class="crm-required"></span></label>

								<?= form_textarea( array(
									'name' => 'repair_description',
											'id'          => 'repair_description',
										'value'       =>	set_value('repair_description', ''),
											'rows'        => '3',
											'cols'        => '5',
											'class' => "form-control",
											'onblur'=>"crm.util.validate_input(this, 'repair description')"
								));?>

								<?=info_box("info_repair_description", '') ?>
								<div class="clearfix"></div>
								<?=error_box("check_repair_description", form_error('repair_description')) ?>
								<div class="clearfix"></div>
					</div> <!--end of row -->

					<div class="row mb-3">
								<label for="fault_description"  class="form-label">Description of Fault/s: <span class="crm-required">*</span></label>

								<?= form_textarea( array(
									'name' => 'fault_description',
											'id'          => 'fault_description',
										'value'       =>	set_value('fault_description',  ''),
											'rows'        => '3',
											'cols'        => '5',
											'class' => "form-control",
											'onblur'=>"crm.util.validate_input(this, 'fault description')"
								));?>

								<?=info_box("info_fault_description", '') ?>
								<div class="clearfix"></div>
								<?=error_box("check_fault_description", form_error('fault_description')) ?>
								<div class="clearfix"></div>
					</div> <!--end of row -->

					<div class="row mb-3">
						<label for="cve_order_reference" class="col-md-4 col-lg-3 col-form-label">CVE Order Reference:</label>
						<div class="col-md-8 col-lg-4">

							<input readonly type="text" name="cve_order_reference" id="cve_order_reference" class="form-control"  value="<?=set_value('cve_order_reference', $repair_request ?  $repair_request->order_id: '')?>"
							onblur="crm.util.validate_input(this, 'cve_order_reference')"
							/>
							<?=info_box("info_cve_order_reference", '') ?>
							<div class="clearfix"></div>
							<?=error_box("check_cve_order_reference", form_error('cve_order_reference')) ?>
							<div class="clearfix"></div>
						</div>
					</div> <!--end of row -->

					<div class="row mb-3">
						<label for="customer_reference" class="col-md-4 col-lg-3 col-form-label">Your Order Number:</label>
						<div class="col-md-8 col-lg-4">

							<input  type="text" name="customer_reference" id="customer_reference" class="form-control"  value="<?=set_value('customer_reference', $repair_request ?  $repair_request->customer_reference: '')?>"
							onblur="crm.util.validate_input(this, 'customer_reference')"
							/>
							<?=info_box("info_customer_reference", '') ?>
							<div class="clearfix"></div>
							<?=error_box("check_customer_reference", form_error('customer_reference')) ?>
							<div class="clearfix"></div>
						</div>
					</div> <!--end of row -->




			</div> <!-- end of card body -->

			<?=$diagnostics_upload_block?>
		</div> <!-- end of card -->

		<?=$next_and_back_button_card?>
		</form>

	</div> <!--end of col-12 -->


</div> <!-- end of container inside -->

<?=$confirm_dialog?>

<?=$_footer_block ?>
