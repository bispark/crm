
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>
<?php
$selected_part_ids = get_selected_entity_ids($cbx_value_key);
$selected_part_ids_label = "";
if(count($selected_part_ids) > 0) {
	$selected_part_ids_label = count($selected_part_ids)." selected";
}
?>
<div class="pagetitle">
	<h1>Assign Part Groups</h1>
</div>


<?=$search_block?>



<?php show_flash_message()?>


<?php show_errors($errors)?>




<section class="section dashboard">
	<h5 class="card-title"> </h5>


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
											<span class="badge bg-warning text-dark" id="selected_part_ids_label" ><?=$selected_part_ids_label?></span>
											<button onclick='$j("#assign_part_group_btn").trigger("click");'  style="display:<?=$selected_part_ids_label ? 'inline' : 'none'?>;"  class="btn btn-primary ms-5 " id="assign_part_group_btn_top" title="Assign Part Group" >Assign Part Group</button>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>
											<th scope="col" >
												<input type="checkbox"  name="select_all"   id="select_all" >
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
												<a href="<?= base_url('admin/part_group/assign').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Part Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "product_created_ts");?>
												<a href="<?= base_url('admin/part_group/assign').'/sort_col/product_created_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date Part Created
												</a>
											</th>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "vehicle_type");?>
												<a href="<?= base_url('admin/part_group/assign').'/sort_col/vehicle_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Vehicle Type
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
												<a href="<?= base_url('admin/part_group/assign').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Part Description
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "primary_group_name");?>
												<a href="<?= base_url('admin/part_group/assign').'/sort_col/primary_group_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Primary Group Name
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "secondary_group_name");?>
												<a href="<?= base_url('admin/part_group/assign').'/sort_col/secondary_group_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Secondary Group Name
												</a>
											</th>


										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>
												<td>

													<input type="checkbox"  name="ids[]" class="parts-id-cbx"  value="<?=$cbx_value_key?>|<?=$record->id?>" <?= in_array($record->id, get_selected_entity_ids($cbx_value_key)) ? "checked" : ""?> >

												</td>


												<td>
													<?=$record->part_number ?>

												</td>
												<td><?= ($record->product_created_ts && $record->product_created_ts > 0 )? date('d/m/Y', $record->product_created_ts): ''?></td>
												<td><?=$record->vehicle_type?></td>
												<td><?=$record->name?></td>
												<td><?=$record->primary_group_name?></td>
												<td><?=$record->secondary_group_name?></td>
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

			<?php if (!empty($records)): ?>
						<section class="section ">
						     <div class="row">
						        <div class="card ">
						          <div class="card-body">

						               <div class="row pt-3">


																<div class="col-12 col-sm-4">
															 			<button   class="btn btn-primary edit_assign_part_group_btn" id="assign_part_group_btn"  title="Assign Part Group" >Assign Part Group</button>
														 		</div>



														</div> <!--end of row -->

												 </div>
											</div>
									</div>
						</section>
				<?php endif; ?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
