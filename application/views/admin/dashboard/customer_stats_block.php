<?php
/*
 * Created on July 15, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
						<i class="bi bi-bar-chart"></i>
					</div>
					<div class="ms-3">Customer Stats - Active Customers</div>
					<a class="ms-3"  href="<?=site_url("admin/dashboard/customer_stats/")?>"><i  class="bi bi-arrow-up-right-square"></i></a>

				</h5>





				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text">Last 30 Days</p>
					</div>
					<div style="width:7rem"></div>
					<h1><?=$customer_stat_30?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($customer_stat_30_percentage)?>%)</span></h1>

			 </div>

			 <div class="d-flex align-items-center">

				 <div  style="width:15rem">
					 <p class="card-text">Last 60 Days</p>
				 </div>

				 <div style="width:7rem"></div>
				 <h1><?=$customer_stat_60?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($customer_stat_60_percentage)?>%)</span></h1>

			</div>

			<div class="d-flex align-items-center">

				<div  style="width:15rem">
					<p class="card-text">Last 90 Days</p>
				</div>

				<div style="width:7rem"></div>
 				<h1><?=$customer_stat_90?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($customer_stat_90_percentage)?>%)</span></h1>

		 </div>

		 <div class="d-flex align-items-center">

			 <div  style="width:15rem">
				 <p class="card-text">Last 6 Months</p>
			 </div>

			 <div style="width:7rem"></div>
			 <h1><?=$customer_stat_180?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($customer_stat_180_percentage)?>%)</span></h1>

		</div>

		<div class="d-flex align-items-center">

			<div  style="width:15rem">
				<p class="card-text">Over 6 Months</p>
			</div>

			<div style="width:7rem"></div>
			<h1><?=$customer_stat_over_180?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($customer_stat_over_180_percentage)?>%)</span></h1>

	 </div>

	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
