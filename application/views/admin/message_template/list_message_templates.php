

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Message Templates</h1>
	</div>
	<button type="button" class="btn btn-primary edit_btn" id="edit_btn_">+ New Message Template</button>

</div>

<section class="section ">



				<?php if ( count($categories) > 0): ?>
        <div class="card mt-4" >
          <div class="card-body" style="padding-top:20px;">


             <form action="<?=site_url('admin/message_template/index')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
               <div class="row">
                   <label for="filter_category" class="col-sm-3 col-form-label">Category</label>


									 <div class="col-10 col-sm-5 ">
				             <select name="filter_category" id= "filter_category"  class="form-select" aria-label="" >
											 	<option  value="" <?=!$filter_category? "selected" : ""?>>All </option>
								       <?php foreach ($categories as $category): ?>
				                 <option  value="<?=$category?>" <?=$filter_category == $category ? "selected" : ""?>><?=$category?> </option>
				               <?php endforeach; ?>
				             </select>
									 </div>


                   <div class="col-sm-3">
                      <button type="submit" class="btn btn-outline-primary my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if($filter_category) :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
                      <?php endif;?>
                   </div>

               </div>
             </form>

          </div> <!-- end of card body -->
        </div> <!-- end of card -->
					<?php endif; ?>


	 </section>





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
	                  <div class="row my-3">

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>

													<th scope="col">
	                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
														<a href="<?= base_url('admin/message_template/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
	                        </th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "type_id");?>
													 <a href="<?= base_url('admin/message_template/index').'/sort_col/type_id/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Type
													 </a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "category");?>
													 <a href="<?= base_url('admin/message_template/index').'/sort_col/category/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Category
													 </a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "call_plus_type_id");?>
													 <a href="<?= base_url('admin/message_template/index').'/sort_col/call_plus_type_id/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Call Plus Type
													 </a>
													</th>
													<th scope="col">
														 <?php $link_obj =get_link_obj($sort_col, $sort_order, "reference");?>
														 <a href="<?= base_url('admin/message_template/index').'/sort_col/reference/sort_order/'.$link_obj->next_order.'/'?>">
															 <?=$link_obj->img?>
															 Reference
														 </a>
													</th>

													<th scope="col">
														 <?php $link_obj =get_link_obj($sort_col, $sort_order, "context_id");?>
														 <a href="<?= base_url('admin/message_template/index').'/sort_col/context_id/sort_order/'.$link_obj->next_order.'/'?>">
															 <?=$link_obj->img?>
															 Context
														 </a>
													</th>

													<th scope="col">
														 <?php $link_obj =get_link_obj($sort_col, $sort_order, "vehicle_make_id");?>
														 <a href="<?= base_url('admin/message_template/index').'/sort_col/vehicle_make_id/sort_order/'.$link_obj->next_order.'/'?>">
															 <?=$link_obj->img?>
															 Vehicle Make
														 </a>
													</th>

													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $message_template):?>
													<tr>

		                        <td><?=$message_template->name ?></td>
														<td><?=get_message_template_type_label($message_template->type_id) ?></td>
														<td><?=$message_template->category ?></td>
														<td><?=get_call_plus_template_type_label($message_template->call_plus_type_id) ?></td>
														<td><?=$message_template->reference ?></td>
														<td><?=get_message_template_context_label($message_template->context_id) ?></td>
														<td><?=get_vehicle_make_label($message_template->vehicle_make_id) ?></td>

														<td>
															<a href="#" class="edit_btn" title="Edit" id="edit_btn_<?=$message_template->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
															<?php if(get_can_delete_message_template($message_template->id)): ?>
																<a href="#" title="Delete" class="delete_btn" id="delete_btn_<?=$message_template->id?>"><i  class="bi bi-trash ms-2 "></i></a>
															<?php endif; ?>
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

	      </div>
	    </section>


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
