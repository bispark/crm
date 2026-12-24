<?php
/*
 * Created on February 14, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>



<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Engineering Dashboard <?= $crm_engineer_full_name ? " ~ $crm_engineer_full_name": "" ?>
		</h1>

		<?php if(get_is_admin() && $crm_engineer_full_name): ?>
		<nav>
			<ol class="breadcrumb">
				<li class="breadcrumb-item">

					<a href="<?=site_url('admin/workflow/jobs_open/all/none')?>">
					Engineering Dashboard
					</a>

				</li>
				<li class="breadcrumb-item active">All</li>
			</ol>
		</nav>
	<?php endif; ?>

	</div>
	<?php if( (get_is_non_engineer() || get_is_senior_engineer()) && ($crm_engineer_id == 'none')): ?>

	<div>
		<a href="<?=site_url('admin/workflow/jobs_open/upstairs/'.$crm_engineer_id)?>">Upstairs <i  class="bi bi-arrow-up-right-square"></i></a> &nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="<?=site_url('admin/workflow/jobs_open/downstairs/'.$crm_engineer_id)?>">Downstairs <i  class="bi bi-arrow-down-right-square"></i></a> &nbsp;&nbsp;|&nbsp;&nbsp;
		<a href="<?=site_url('admin/workflow/jobs_open/all/'.$crm_engineer_id)?>">All  <?php /*<i  class="bi bi-arrow-up-right-square"></i> */ ?></a>
	</div>
 <?php endif; ?>
 <?php $exempted_roles = array(Users:: SENIOR_ENGINEER_ROLE); ?>
 <?php /* if(get_is_non_engineer($exempted_roles) && ($crm_engineer_id == 'none') */ ?>
 <?php if(get_is_non_engineer() || get_is_senior_engineer()): ?>
			<button type="button" class="btn btn-primary edit_followup_request_btn" data-id="">+ New Follow Up Request</button>
	<?php endif; ?>

</div>

<section class="section dashboard">
  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
				<div class= "<?=$is_summary_block_collpased ? 'col-lg-12' : 'col-lg-9'?>" id="left_jobs_block">
					<?php
					/*if( get_is_non_engineer()  && ($crm_engineer_id == 'none')):*/
					if( (get_is_non_engineer() || get_is_senior_engineer()) && $view_complete_dashboard):
					 ?>

						<?=$engineers_idle_block?>

						<?=$top_status_stats_block?>
					<?php endif; ?>
					<?=$jobs_open_block?>
				</div> <!--end of col-lg-6 -->

        <div class="col-lg-3" id="right_summary_block" style="display:<?=$is_summary_block_collpased ? 'none': 'block' ?>;">
					<?php
						//if(get_is_non_engineer() && ($crm_engineer_id == 'none')):
						if( (get_is_non_engineer() || get_is_senior_engineer()) && $view_complete_dashboard):
						?>

					<?=$engineers_list_block?>
					<?=$jobs_received_stats_block?>
					<?=$jobs_pending_stats_block?>
					<?php /*
          <?=$status_stats_block?>
					*/?>
				<?php endif;?>


        </div> <!--end of col -->

      </div> <!--end of row -->




    </div><!-- End Left side columns -->
  </div>
<?php
//if(get_is_non_engineer() && ($crm_engineer_id == 'none')):
	if( (get_is_non_engineer() || get_is_senior_engineer()) && $view_complete_dashboard):
?>

	<div style="display:<?=$is_summary_block_collpased ? 'none': 'block' ?>;" class="position-fixed top-50 end-0 me-2" style="z-index: 1030;" id="collapse_summary_button">
	  <button type="button" class="btn btn-outline-primary border-0 btn-lg ">
	    <i class="bi bi-chevron-right"></i>
	  </button>
	</div>
	<div style="display:<?=$is_summary_block_collpased ? 'block': 'none' ?>;" class="position-fixed top-50 end-0 me-3" style="z-index: 1030;" id="expand_summary_button">
	  <button type="button" class="btn btn-outline-primary border-0 btn-lg ">
	    <i class="bi bi-chevron-left"></i>
	  </button>
	</div>
<?php endif; ?>

</section>

<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
	<span id="dlg" class="closeable_dlg"></span>
</form>
