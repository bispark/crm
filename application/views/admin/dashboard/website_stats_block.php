<?php
/*
 * Created on June 03, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
						<i class="bi bi-globe"></i>
					</div>
					<div class="ms-3">Website Stats</div>


				</h5>




				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text">Collection Requests</p>
					</div>

					<div style="width:7rem"></div>
					<h1><?=$collection_request_count?> </h1>

			 </div>

			 <div class="d-flex align-items-center">

				 <div  style="width:15rem">
					 <p class="card-text">Enquiry Forms</p>
				 </div>

				 <div style="width:7rem"></div>
				 <h1><?=$enquiry_form_count?> </h1>

			</div>



	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
