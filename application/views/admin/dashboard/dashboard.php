<?php
/*
 * Created on July 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>


<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle ">
		<h1>Dashboard</h1>
	</div>

	<form action="<?=site_url('admin/dashboard/index')?>" class="d-flex align-items-center" novalidate method="post" accept-charset="utf-8">
		<input type="date" name="dashboard_date" id="dashboard_date" class="form-control "  style="width:140px;" value="<?= $dashboard_date ? get_date_formatted_ymd($dashboard_date) : date('Y-m-d')?>" />
		<?php if($dashboard_date) :?>
			<button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
		<?php endif;?>
	</form>


</div>



<section class="section dashboard mt-2" >
  <div class="row">
    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
        <div class="col-lg-6" >


          <?=$collection_block?>
					<?=$inout_block?>
					<?=$team_phone_stats_block?>
					<?php /*
					<?=$call_plus_call_types_block?>
					*/ ?>
					<?=$new_accounts_block?>
					<?=$website_stats_block?>
					<?=$notes_block?>
					<?=$message_block?>

        </div> <!-- end of COL -->

        <div class="col-lg-6" >

						<?=$agent_phone_calls_stats_block?>
						<?=$agent_call_types_stats_block?>
						<?=$agent_action_items_stats_block?>
						<?=$agent_fixably_stats_block?>
						<?=$agent_proactive_stats_block?>
					  <?=$catalog_request_block?>

						<?php /*
						<?=$customer_stats_block?>
						<?=$product_stats_block?>
						*/ ?>


        </div> <!--end of col -->

      </div> <!--end of row -->



<?php /*
			<div class="row">
				<div class="col-lg-6" id="notes_list_block">
					<?= $notes_list ?>
				</div>
			</div> <!-- end of row -->

			<div class="row">
				<div class="col-lg-6 ">
					<?=$customer_types_block?>
				</div> <!-- end of col-lg6 -->

				<div class="col-lg-6 ">
					<?=$leads_block?>
				</div> <!-- end of col-lg6 -->

			</div> <!-- end of row -->
*/ ?>

    </div><!-- End Left side columns -->
  </div>

</section>

<script >
(function() {
  var datePicker = document.getElementById('dashboard_date');
  if(datePicker) {
    datePicker.addEventListener('change', function (e) {
			this.form.submit();
    });
  }
})();
</script>
