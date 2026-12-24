

<section class="section ">
	<div class="row   mt-4" >

      <div class="col-6 col-sm-9">
				<?php if ( $total_rows_all > 0): ?>
        <div class="card ">
          <div class="card-body">


             <form action="<?=site_url('customer/details/'.$customer->id.'/core_request')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
               <div class="row ">
                   <label for="filter_status_id" class="col-sm-3 col-form-label">Request Status</label>


									 <div class="col-10 col-sm-5 ">
				             <select name="filter_status_id" id= "filter_status_id"  class="form-select" aria-label="" >
											 	<option  value="" <?=!$filter_status_id? "selected" : ""?>>All </option>
								       <?php foreach (get_supplier_request_statuses() as $status_id=>$label): ?>
				                 <option  value="<?=$status_id?>" <?=$filter_status_id == $status_id ? "selected" : ""?>><?=$label?> </option>
				               <?php endforeach; ?>
				             </select>
									 </div>


                   <div class="col-sm-3">
                      <button type="submit" class="btn btn-outline-primary my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if($filter_status_id) :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
                      <?php endif;?>
                   </div>

               </div>
             </form>

          </div> <!-- end of card body -->
        </div> <!-- end of card -->
					<?php endif; ?>
      </div> <!--end of col-->
			<div class="col-6 col-sm-3">
			 <?php if ($has_open_orders): ?>
				<button type="button" class="btn btn-outline-primary edit_btn" data-customer-id = "<?=$customer? $customer->id : ''?>">+ Core Request</button>
			<?php else: ?>
				<div class="border border-secondary rounded d-inline-flex p-2 no-wrap"> No open orders</div>

				<?php endif; ?>
		</div> <!-- end of col -->
	</div> <!-- end of row -->

	<div class="card ">
		<div class="card-body">
			 <form action="<?=site_url('customer/details/'.$customer->id.'/core_request')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
			 <input type="checkbox" id="show_all_customers"  name="show_all_customers" value="1" <?=$show_all_customers ? 'checked': ''?>> &nbsp;&nbsp;All customers

			 <input type="hidden" name="filter_all_customers" value="1"/>
			 </form>
		 </div><!-- end of card body -->
	 </div><!-- end of card -->
</section>





    <?php show_flash_message()?>

		<section class="section dashboard ">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>
                      <?php show_info("No requests found.") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

	                	</div>


	                  <table class="table table-borderless datatable">
	                    <thead>
	                      <tr>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Customer
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "job_number");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/job_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Job Number
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Part Number
														</a>
													</th>

													<th scope="col">Part Description </th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "make");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/make/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Vehicle Make
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "model");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/model/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Vehicle Model
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "chassis_number");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/chassis_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Chassis Number
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "quantity");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/quantity/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Quantity
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "from_name");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/from_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Agent (From)
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "to_name");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/to_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Supplier (To)
														</a>
													</th>
													<th scope="col">Attachment</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Status
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "price");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/price/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Price
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "courier");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/courier/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Courier
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "tracking_number");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/tracking_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Tracking Number
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "modified");?>
														<a href="<?= base_url('customer/details/'.$customer->id.'/core_request').'/sort_col/modified/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Last Update
														</a>
													</th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $supplier_request):?>
													<tr>
														<td>
															<?php if ($supplier_request->first_name || $supplier_request->last_name) : ?>
																<?=$supplier_request->first_name ? ucwords_null($supplier_request->first_name ." ". $supplier_request->last_name) : ''?></td>
															<?php else: ?>
															<?=$supplier_request->company ? ucwords_null($supplier_request->company) : ''?>
															<?php endif; ?>
														<td><?=$supplier_request->job_number ?></td>
														<td><?=$supplier_request->part_number ?></td>
														<td><?=$supplier_request->part_description ?></td>
														<td><?=$supplier_request->make ?></td>
														<td><?=$supplier_request->model ?></td>
														<td><?=$supplier_request->chassis_number ?></td>
														<td><?=$supplier_request->quantity ?></td>
														<td><?=$supplier_request->from_email ?></td>
														<td><?= $supplier_request->to_email ?></td>
														<td><a href="<?=site_url("auth/core_request_attachment/".$supplier_request->core_request_id)?>"><?=$supplier_request->file_name?></a></td>

														<td><?=get_supplier_request_label($supplier_request->status_id)?></td>
														<td><?=number_format($supplier_request->price, 2) ?></td>
														<td><?= $supplier_request->courier ?></td>
														<td><?= $supplier_request->tracking_number ?></td>

														<td><?=get_message_date_formatted_dmy_his(mysql_date_to_utc($supplier_request->modified, $this->config->item('MYSQL_TZ_OFFSET')))?></td>


														<td>
															<a href="<?=site_url('customer/view_supplier_request/'.$supplier_request->customer_id.'/'.$supplier_request->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>


															<?php if (get_can_edit_supplier_request($supplier_request->status_id)):?>
																<a href="#" class="edit_supplier_request_btn" title="Edit"  data-supplier-request-id = "<?=$supplier_request->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
															<?php endif; ?>


															<?php if (get_can_delete_supplier_request($supplier_request->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" id="delete_btn_<?=$supplier_request->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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
				<?php echo isset($pagination_block)? $pagination_block : ''?>


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>

<script>
var checkbox = document.querySelector("input[id=show_all_customers]");

checkbox.addEventListener('change', function() {
	this.form.submit();
});

</script>
