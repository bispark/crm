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
						<i class="bi bi-stickies"></i>
					</div>
					<div class="ms-3">Callbacks / Notes / Reg Lookups</div>
				</h5>




				<div class="d-flex align-items-center">

					<div  style="width:15rem">
						<p class="card-text">Callbacks Today / WTD</p>
					</div>
					<a class=""  href="<?=site_url("admin/dashboard/note_stats/".VALUE_NO)?>"><i  class="bi bi-arrow-up-right-square"></i></a>

					<div style="width:7rem"></div>
					<h1><?=$callback_notes_today?> <span class="text-muted small" style="font-size: 1.0rem">(<?=$all_notes_today?>)</span></h1>

			 </div>

			 <div class="d-flex align-items-center">

				 <div  style="width:15rem">
					 <p class="card-text">Notes Today / WTD</p>
				 </div>
				 <a class=""  href="<?=site_url("admin/dashboard/note_stats/".VALUE_YES)?>"><i  class="bi bi-arrow-up-right-square"></i></a>

				 <div style="width:7rem"></div>
				 <h1><?=$all_notes_today?> <span class="text-muted small" style="font-size: 1.0rem">(<?=$all_notes_this_week?>)</span></h1>

			</div>

			<div class="d-flex align-items-center">

				<div  style="width:15rem">
					<p class="card-text">Reg Lookups / WTD</p>
				</div>
				<a   href="<?=site_url("admin/dashboard/reg_lookup_stats")?>"><i  class="bi bi-arrow-up-right-square"></i></a>

				<div style="width:7rem"></div>
				
 			 <h1><?=$reg_lookups_today?> <span class="text-muted small" style="font-size: 1.0rem">(<?=$reg_lookups_this_week?>)</span></h1>


		 </div>



	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
