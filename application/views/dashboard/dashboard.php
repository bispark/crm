<?php
/*
 * Created on May 23, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<?php if ($is_popup_view): ?>
<style>
#main1 {
	margin: 30px;
}
</style>
<?php endif; ?>


<div class="pagetitle">
	<h1><?=$page_title?></h1>

	<nav>

		<ol class="breadcrumb">
				<!--
			<li class="breadcrumb-item"><a href="index.html">Home</a></li>
			<li class="breadcrumb-item active">Dashboard</li>
				-->
		</ol>

	</nav>

</div><!-- End Page Title -->

<?php show_flash_message()?>

<section class="section dashboard">
  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
				<div class="col-lg-6 ">
					<?=$call_logs_block?>
					<?=$user_notes_block?>
					<?=$user_tasks_block?>
					<?=$master_parts_block?>
				</div> <!--end of col-lg-6 -->
				<?php /*
        <div class="col-lg-6" id="notes_list_block">
          <?= $notes_list ?>
        </div> <!-- end of COL -->
				*/ ?>

        <div class="col-lg-6" >
        <?php /*  <div class="row"> */ ?>
            <div class="card info-card revenue-card shadow">
              <div class="card-body"  >
                <div class=" d-flex align-items-center">
                  <h5 class="card-title text-nowrap" >Live Stats</h5>
                </div>
              </div> <!--end of card body -->
            </div> <!-- End of  Card -->
        <?php /* </div> */?>

          <?=$collection_block?>
					<?=$incomplete_accounts_block?>

					<?=$incomplete_enquiries_block?>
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
