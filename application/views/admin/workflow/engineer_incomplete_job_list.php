
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Jobs in Queue ~ <?=ucwords_null($user->first_name." ".$user->last_name)?></h1>

    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">

          <a href="<?=site_url('admin/workflow/jobs_open')?>">
          Engineering Dashboard
          </a>

        </li>
        <li class="breadcrumb-item active">Jobs in Queue</li>
      </ol>
    </nav>


	</div>

</div>




    <?php show_flash_message()?>

		<section class="section dashboard">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <!-- Recent Sales -->
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>

												<?php show_info("No records found") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                        <h5 class="card-title"><span>Total: <?=count($records)?> record<?=count($records) > 1? 's': ''?>.</span></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>


                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                            <a href="<?= base_url('admin/workflow/engineer_incomplete_jobs/'.$user->id).'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Job Number
                            </a>
                          </th>
                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "status_name");?>
                            <a href="<?= base_url('admin/workflow/engineer_incomplete_jobs/'.$user->id).'/sort_col/status_name/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Status
                            </a>
                          </th>

	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>

													<tr>
                            <td>
                              <a target="_blank" href="<?=get_order_view_url().$record->id?>">
                              <?=$record->id?>
                              </a>
                            </td>
                            <td ><?=$record->status_name?></td>

		                      </tr>
												<?php endforeach; ?>



	                    </tbody>
	                  </table>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->







				</div><!-- End of rows -->


	    </section>
