
<div class="pagetitle "><h1>Email Flow Templates ~ <?=$email_flow->name?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/email_flow')?>">Email Flow</a></li>
			<li class="breadcrumb-item active">Email Flow Templates</li>
		</ol>
	</nav>
</div>

<div class="d-flex justify-content-between align-items-center  " >
		<div class="pagetitle "></div>
		<button type="button" class="btn btn-primary edit_email_flow_template_btn" data-email_flow_id="<?=$email_flow->id?>" >+ New Template</button>
</div>


    <?php show_flash_message()?>

		<section class="section dashboard mt-4">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>
                      <?php show_info("No templates found.") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Total#  <?=count($records)?></span></h5>
	                    </div>

	                	</div>


	                  <table class="table table-borderless datatable">
	                    <thead>
	                      <tr>
													<th scope="col">Priority </th>
													<th scope="col">Name </th>
													<th scope="col">Context </th>
													<th scope="col">Vehicle Make </th>


													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $email_flow_template):?>
													<tr>
		                        <td>
															<?=$email_flow_template->priority?>
														</td>

														<td>
															<?=$email_flow_template->template_name?>
														</td>
														<td>
															<?=get_message_template_context_label($email_flow_template->template_context_id)?>
														</td>
														<td>
															<?=get_vehicle_make_label($email_flow_template->template_vehicle_make_id)?>
														</td>




														<td>

															<a href="#" title="Delete" class="delete_email_flow_template_btn"    data-email_flow_template_id="<?=$email_flow_template->id?>"><i  class="bi bi-trash ms-2 "></i></a>
        										</td>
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


	        </div><!-- End Right side columns -->

	    </section>


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
