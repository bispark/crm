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
						<i class="bi bi-clipboard-data"></i>
					</div>
					<div class="ms-3">Product Stats - Closed WTD / MTD </div>
				</h5>

				<?php foreach ($product_stats as $product_category => $values): ?>
				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text"><?=$product_category?></p>
					</div>
					<a class=""  href="<?=site_url("admin/dashboard/product_stats/".$product_category)?>"><i  class="bi bi-arrow-up-right-square"></i></a>

					<div style="width:7rem"></div>
					<h1><?=$values['wtd_total_quantity']?> <span class="text-muted small" style="font-size: 1.0rem">(<?=$values['mtd_total_quantity']?>)</span></h1>

			 </div>

			<?php endforeach; ?>




	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
