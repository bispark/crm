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
						<i class="bi bi-people"></i>
					</div>
					<div class="ms-3">New Accounts</div>


				</h5>
				<?php if(empty($customer_created_user_name_and_counts)): ?>
					<div  >
						<p class="card-text">No new accounts.</p>
					</div>
				<?php endif;?>
				<?php foreach ($customer_created_user_name_and_counts as $o): ?>
					<div class="d-flex align-items-center">

						<div  style="width:15rem">
							<p class="card-text"><?=ucwords_null($o->user_first_name. " ".$o->user_last_name)?></p>
						</div>

						<div style="width:7rem"></div>
						<h1><?=$o->customer_count?> </h1>

				 </div>

				<?php endforeach; ?>



	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
