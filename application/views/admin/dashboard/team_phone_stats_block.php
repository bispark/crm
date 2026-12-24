<?php
/*
 * Created on June 05, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
						<i class="bi bi-telephone-plus"></i>
					</div>
					<div class="ms-3">Team Phone Stats</div>


				</h5>




				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text">Total Phone Calls <span  class="text-muted small"></span> Today</p>
					</div>

					<div style="width:7rem"></div>
					<h1><?=$total_calls_today?> </h1>

			 </div>

			 <div class="d-flex align-items-center">

				 <div  style="width:15rem">
					 <p class="card-text">Average Duration
					 </p>
				 </div>

				 <div style="width:7rem"></div>
				 <h1><?=$average_call_duration_today?> </h1>

			</div>




	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
