<?php
/*
 * Created on July 14, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
						<i class="bi bi-cash-stack"></i>
					</div>
					<div class="ms-3">In / Out Totals (&#163;) Excl. VAT</div>
				</h5>




				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text">Goods In.</p>
					</div>
					<a class=""  href="<?=site_url("admin/dashboard/inout_items/in/".$day_start_ts.'/'.$day_end_ts)?>"><i  class="bi bi-arrow-up-right-square"></i></a>

					<div style="width:7rem"></div>

					<h1><?=number_format($goods_in, 2, ".", ",")?> </h1>

			 </div>

			 <div class="d-flex align-items-center">

				 <div  style="width:15rem">
					 <p class="card-text">Good Out.</p>
				 </div>
				 <a class=""  href="<?=site_url("admin/dashboard/inout_items/out/".$day_start_ts.'/'.$day_end_ts)?>"><i  class="bi bi-arrow-up-right-square"></i></a>


				 <div style="width:7rem"></div>
				 <h1><?=number_format($goods_out, 2, ".", ",")?></h1>

			</div>

			<div class="d-flex align-items-center">

				<div  style="width:15rem">
					<p class="card-text">Weekly Total</p>
				</div>

				<div style="width:7rem"></div>
				<h1> <?=number_format($goods_out_this_week, 2, ".", ",")?></h1>

		 </div>



	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
