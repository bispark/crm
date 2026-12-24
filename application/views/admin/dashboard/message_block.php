<?php
/*
 * Created on July 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
						<i class="bi bi-envelope"></i>
					</div>
					<div class="ms-3">Emails</div>


					<div style="width:14rem"></div>
					<a   href="<?=site_url("admin/dashboard/message_stats/")?>"><i  class="bi bi-arrow-up-right-square"></i></a>

				</h5>




				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text">Sent <span  class="text-muted small"></span> Yesterday</p>
					</div>

					<div style="width:7rem"></div>
					<h1><?=$messages_sent_yesterday?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($percent_opened_yesterday)?>%)</span></h1>

			 </div>

			 <div class="d-flex align-items-center">

				 <div  style="width:15rem">
					 <p class="card-text">Sent Today
					 </p>
				 </div>

				 <div style="width:7rem"></div>
				 <h1><?=$messages_sent_today?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($percent_opened_today)?>%)</span> / <?=$messages_scheduled_today?></h1>

			</div>



			<div class="d-flex align-items-center">

				<div  style="width:15rem">
					<p class="card-text">Sending Tomorrow</p>
				</div>

				<div style="width:7rem"></div>
				<h1><?=$messages_sending_tomorrow?> </h1>

		 </div>

		 <div class="d-flex align-items-center">

			 <div  style="width:15rem">
				 <p class="card-text">Weekly Sent Total</p>
			 </div>

			 <div style="width:7rem"></div>
 			 <h1><?=$messages_sent_this_week?> <span class="text-muted small" style="font-size: 1.0rem">(<?=round($percent_opened_this_week)?>%)</span></h1>

		</div>

	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
