<?php
/*
 * Created on February 14, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>



<div class="pagetitle">
	<h1>Engineering Jobs</h1>

	<nav>

		<ol class="breadcrumb"></ol>

	</nav>

</div><!-- End Page Title -->

<?php show_flash_message()?>

<section class="section dashboard">
  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
				<div class="col-lg-9 ">
					<?=$jobs_block?>
				</div> <!--end of col-lg-6 -->

        <div class="col-lg-3" >


					<?=$status_stats_block?>
					<?=$goods_in_block?>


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
