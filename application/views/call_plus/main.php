<?php
/*
 * Created on May 23, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<?php if ($is_popup_view): ?>
<style>
#main1 {
	margin: 30px;
}
</style>

<?php endif; ?>





<script >
	var email_rules = "<?= $this->config->item('call_plus_email_rules'); ?>";
	<?php /*
  var contact_name_rules = "<?= $this->config->item('call_plus_contact_name_rules'); ?>";
	*/ ?>
	var cp_first_name_rules = "<?= $this->config->item('call_plus_first_name_rules'); ?>";
	var cp_last_name_rules = "<?= $this->config->item('call_plus_last_name_rules'); ?>";
  var phone_rules = "<?= $this->config->item('call_plus_phone_rules'); ?>";
	var phone2_rules = "<?= $this->config->item('call_plus_phone2_rules'); ?>";
	var job_title_rules = "<?= $this->config->item('call_plus_job_title_rules'); ?>";

	var cp_company_rules = "<?= $this->config->item('call_plus_company_rules'); ?>";
	var cp_address1_rules = "<?= $this->config->item('call_plus_address1_rules'); ?>";
	var cp_address2_rules = "<?= $this->config->item('call_plus_address2_rules'); ?>";
	var cp_city_rules = "<?= $this->config->item('call_plus_city_rules'); ?>";
	var cp_state_rules = "<?= $this->config->item('call_plus_state_rules'); ?>";
	var cp_postcode_rules = "<?= $this->config->item('call_plus_postcode_rules'); ?>";
	var cp_country_rules = "<?= $this->config->item('call_plus_country_rules'); ?>";

	var lead_rules = "<?= $this->config->item('call_plus_lead_rules'); ?>";

	var note_rules = "<?= $this->config->item('call_plus_note_rules'); ?>";


	var call_type_other_comments_rules = "<?= $this->config->item('call_plus_call_type_other_comments_rules'); ?>";
//	var missed_opportunity_fault_rules = "<?= $this->config->item('call_plus_missed_opportunity_fault_rules'); ?>";
	var missed_opportunity_part_description_rules = "<?= $this->config->item('call_plus_missed_opportunity_part_description_rules'); ?>";
//	var missed_opportunity_vehicle_rules = "<?= $this->config->item('call_plus_missed_opportunity_vehicle_rules'); ?>";



</script>



<div class="pagetitle">

	<div class=" d-flex  justify-content-between  align-items-center">
		<h1><?=$page_title?></h1>


		<div>
			<?php /*
			<a target="vehicle_data" href="<?=site_url('vehicle_data')?>" ><span class="badge  bg-primary">Vehicle Data</span></a>
			*/ ?>
		</div>

		<div>
			<?php if (isset($call_plus_form) && $call_plus_form): ?>
				 <?php if ($call_plus_form->customer_id): ?>
					 <span class="badge bg-secondary">Customer# <?=$call_plus_form->customer_id?></span>
				 <?php elseif ($call_plus_form->enquiry_id): ?>
					 <span class="badge bg-secondary">Enquiry# <?=get_enquiry_number_formatted($call_plus_form->enquiry_id)?></span>
				 <?php endif;?>

			<?php endif;?>

		</div>
	</div>

  <?php show_errors($errors)?>

	<nav>

		<ol class="breadcrumb">

		</ol>

	</nav>

</div><!-- End Page Title -->

<section class="section dashboard">
  <div class="row">
		<form id="call_plus_form" action="<?=site_url('call_plus/edit/'.$call_uuid )?>/<?=$force_edit?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
				<div class="col-xs-12 col-lg-6 ">


					<?=$caller_details_card?>

					<?=$misc_fields_card?>



				</div> <!--end of col-lg-6 -->


        <div class="col-xs-12 col-lg-6"  >
					<?=$traffic_light_card?>
					<?php if($customer_id || $enquiry_id) :?>
						<?=$campaigns_card?>
					<?php endif; ?>

					<?php if (!empty($jobs_open_records)): ?>
          	<?=$jobs_open_card?>
					<?php endif ;?>
					<?php if (!empty($jobs_completed_records)): ?>
          	<?=$jobs_completed_card?>
					<?php endif ;?>



					<?=$agent_guide_card?>
					<?php /*

				<?php if($customer_id): ?>
					<?=$recommendation_card?>
				<?php endif ?>
				*/ ?>



			</div> <!--end of col lg-6-->



      </div> <!--end of row -->

			<?php if($customer_id || $enquiry_id): ?>
				<?php $is_expanded = $call_plus_form && $call_plus_form->is_pending == VALUE_NO;
				?>
				<div class="row">
						<div class="col-xs-12 col-lg-12"  >
							<div class="accordion accordion-flush" >
							  <div class="accordion-item">
							    <h2 class="accordion-header" id="flush-headingOne">
							      <button style="width: min-content;" class="accordion-button <?=$is_expanded? '': 'collapsed'?>" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
							        <h5 class="card-title text-nowrap me-2 ms-4" >Vehicle Data
											</h5>
												<img class="me-3" style="width:110px;"  src="<?=IMAGE_URL.'reg-lookup.png' ?>">
							      </button>
							    </h2>
							    <div id="flush-collapseOne" class="accordion-collapse <?=$is_expanded? '': 'collapse'?> " aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
							      <div class="accordion-body">
								 			 			<?=$vehicle_data_card?>

										</div>
							    </div>
							  </div>
							</div>
					</div> <!--end of col -->
				</div> <!-- end of row -->

			<?php endif ?>


			<div class="row">
				<div class="col-xs-12 col-lg-6 ">

					<?php if($customer_id || $enquiry_id) :?>
						<?=$fleet_card?>
					<?php endif; ?>

					<?=$call_type_card?>

					<?php if($customer_id || $enquiry_id) :?>
						<?=$other_comments_card?>
					<?php endif; ?>

				</div> <!--end of col-lg-6 -->


        <div class="col-xs-12 col-lg-6"  >
					<?php if($customer_id): ?>
						<?=$recommendation_card?>
					<?php endif ?>
					<?php /*
					<?php if($customer_id || $enquiry_id) :?>
						<?=$campaigns_card?>
					<?php endif; ?>
					*/ ?>

						<?=$call_summary_card?>

				<?php if($customer_id || $enquiry_id): ?>
					<?=$action_items_card?>
				<?php endif ?>

			</div> <!--end of col lg-6-->



      </div> <!--end of row -->



			<?php if ( !$call_plus_form || $call_plus_form->is_pending == VALUE_YES): ?>
				<div class="row" >
					<div class="col-lg-4"  >
					</div>
					<div class="col-xs-12 col-lg-8"  >
						<div class="card info-card revenue-card">
							<div class="card-body">
									<div class="card-footer">
										<?php if(!$customer_id && !$enquiry_id): ?>
											<input type="submit" name="register_customer" value="Save" class="btn btn-primary " />
										<?php else: ?>

												<button style="display:<?=$customer_id ? 'inline': 'none'?>!important" type="submit"  class="btn btn-primary show-if-customer" name="submit_call_plus_form_and_view_customer" value="view_customer" title="View Customer" >View Customer</button>
												<button style="display:<?=$customer_id ? 'inline': 'none'?>!important" type="submit"  class="btn btn-primary ms-5 show-if-customer" name="submit_call_plus_form_and_create_new_order" value="create_new_order" title="Create New Order" >+ New Order</button>

												<button type="submit"  class="btn btn-primary ms-5" name="submit_call_plus_form" value="submit" title="Submit" >Submit</button>
										<?php endif; ?>


									</div>
							</div>
						</div> <!--end of card -->
					</div>



		 </div> <!-- end of row -->
		<?php endif; ?>




    </div><!-- End Left side columns -->
		</form>
  </div> <!--end of row -->

</section>


<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
	<span id="dlg" class="closeable_dlg"></span>
</form>
