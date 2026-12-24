<?php
/*
 * Created on February 14, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>



<div class="pagetitle">
	<h1>Engineer ~ <?=ucwords_null($engineer->first_name. " ".$engineer->last_name)?></h1>

	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/engineering')?>">Engineering Jobs</a></li>
			<li class="breadcrumb-item active">Engineer ~ <?=ucwords_null($engineer->first_name. " ".$engineer->last_name)?></li>
		</ol>
	</nav>


</div><!-- End Page Title -->

<section class="section dashboard">
  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
				<div class="col-lg-9 ">
					<?=$products_serviced_block?>
					<?=$availability_block?>
				</div> <!--end of col-lg-6 -->

        <div class="col-lg-3" >



					<?=$productive_time_block?>
					<?=$warranties_stats_block?>



        </div> <!--end of col -->

      </div> <!--end of row -->


			<div class="row">

		 </div> <!-- end of row -->


    </div><!-- End Left side columns -->
  </div>

</section>

<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
	<span id="dlg" class="closeable_dlg"></span>
</form>
