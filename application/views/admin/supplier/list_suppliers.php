

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Suppliers</h1>
	</div>
	<button type="button" class="btn btn-primary edit_supplier_btn" id="edit_supplier_btn_">+ New Supplier</button>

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
	                        <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
														<a href="<?= base_url('admin/supplier/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Email
														</a>
													</th>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
													 <a href="<?= base_url('admin/supplier/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Name
													 </a>
												 </th>
												 <th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
													 <a href="<?= base_url('admin/supplier/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Company
													 </a>
												 </th>
	                        <th scope="col">Note </th>
	                        <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $supplier):?>

													<tr>
														<td><?=$supplier->email ?></td>
													  <td><?=ucwords_null($supplier->first_name. " ".$supplier->last_name)?></td>
		                        <td><?=ucwords_null($supplier->company)?></td>
														<td><?=$supplier->note ?></td>

		                        <td>
																		<a href="#" class="edit_supplier_btn" title="Edit" id="edit_supplier_btn_<?=$supplier->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>

																		<a href="#" title="Delete" class="delete_btn" id="delete_btn_<?=$supplier->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
