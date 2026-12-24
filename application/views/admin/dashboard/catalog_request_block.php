<?php
/*
 * Created on July 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
						<i class="bi bi-card-image"></i>
					</div>
					<div class="ms-3">Catalogue Requests (Stannp / Non Stannp)</div>

					<?php /*
					<div style="width:14rem"></div>
					<a   href="<?=site_url("admin/dashboard/message_stats/")?>"><i  class="bi bi-arrow-up-right-square"></i></a>
					*/ ?>
				</h5>




				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text">Sent <span  class="text-muted small"></span> Yesterday</p>
					</div>

					<div style="width:7rem"></div>
					<h1><?=$catalog_requests_sent_yesterday_stannp?> / <?=$catalog_requests_sent_yesterday_non_stannp?></h1>

			 </div>

			 <div class="d-flex align-items-center">

				 <div  style="width:15rem">
					 <p class="card-text">Sent Today
					 </p>
				 </div>

				 <div style="width:7rem"></div>
				 <h1><?=$catalog_requests_sent_today_stannp?> / <?=$catalog_requests_sent_today_non_stannp?></h1>

			</div>




		 <div class="d-flex align-items-center">

			 <div  style="width:15rem">
				 <p class="card-text">Weekly Sent Total</p>
			 </div>

			 <div style="width:7rem"></div>
 			 <h1><?=$catalog_requests_sent_this_week_stannp?> / <?=$catalog_requests_sent_this_week_non_stannp?></h1>

		</div>

	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
