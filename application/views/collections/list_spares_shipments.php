<?php
/*
 * Created on November 08, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<script>
var SPARES_SHIPMENT_UPDATE_URL = '<?=site_url('collections/list_spares_shipments')?>';
</script>


<?=$nav_block?>
<section class="section ">

	<div class="row mt-2">
		<div class="card ">
			<div class="card-body">
				<div class="text-muted mt-3 col-12 col-md-12">
					<span class=" me-3">Refresh parcel status. May take a few minutes to complete.</span>
					<div class="d-block d-md-none ">&nbsp;</div>
					<button  name="run" class="btn btn-primary refresh-shipments" >
						<i class="bi bi-bootstrap-reboot"></i>
					</button>
				</div>
	   </div>
	</div>
</div>

	<div class="row ">
			<?php show_flash_message()?>
			<h6 id="response-text"></h6>

	</div>


      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
						<form action="<?=site_url('collections/list_spares_shipments')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

              <div class="row mb-3">
									<?php /*if(get_is_admin()):*/ ?>


													<label for="filter_completion_status" class="col-sm-2 col-form-label">Completion Status</label>

												  <div class="col-8 col-sm-3 ">
												 	 <select name="filter_completion_status" id= "filter_completion_status"  class="form-select" aria-label="" >
												 			<option  value="" <?=!$filter_completion_status? "selected" : ""?>>All</option>
												 			<option  value="<?=VALUE_NO?>" <?=$filter_completion_status == VALUE_NO ? "selected" : ""?>>Not Completed</option>
												 			<option  value="<?=VALUE_YES?>" <?=$filter_completion_status == VALUE_YES ? "selected" : ""?>>Completed</option>

												 	 </select>
												  </div>
										<?php /* endif; */ ?>

			                   <label for="filter_tracking_tag" class="col-sm-2 col-form-label">Parcel Status</label>

												 <div class="col-8 col-sm-3 ">
							             <select name="filter_tracking_tag" id= "filter_tracking_tag"  class="form-select" aria-label=""  >
														 	<option  value="all" <?=!$filter_tracking_tag? "selected" : ""?>>All </option>
											       <?php foreach ($tracking_tags as $tag=>$count): ?>
							                 <option  value="<?=$tag?>" <?=$filter_tracking_tag == $tag ? "selected" : ""?>><?=get_parcel_status_label($tag)?> (<?=$count?>)</option>
							               <?php endforeach; ?>
							             </select>
												 </div>


			                   <div class="col-sm-2">
			                      <button type="submit" class="btn btn-outline-primary my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
			                      <?php if($filter_tracking_tag || $filter_completion_status) :?>
			                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
			                      <?php endif;?>
			                   </div>

						 </div> <!-- end of  row -->
					</form>


          </div> <!-- end of card body -->
        </div> <!-- end of card -->


      </div> <!--end of row-->


</section>



<section class="section dashboard">



  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
        <!-- Recent Sales -->
        <div class="col-12" >
          <div class="card recent-sales overflow-auto" >
            <?php if (empty($records)): ?>

                <?php show_info("No records found.") ?>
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
                    <th scope="col"></th>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        #
                      </a>
                    </th>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Job Number
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "collection_type_id");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/collection_type_id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Collection Type
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Company
                      </a>
                    </th>


                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "tracking_number");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/tracking_number/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Tracking Number
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_royal_mail");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/is_royal_mail/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Royal Mail
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_completed");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/is_completed/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Completed
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "reference_date");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/reference_date/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Reference Date
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "tracking_tag");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/tracking_tag/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Parcel Status
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "estimated_delivery_ts");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/estimated_delivery_ts/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Estimated Delivery Date
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "tracking_api_ts");?>
                      <a href="<?= base_url('collections/list_spares_shipments').'/sort_col/tracking_api_ts/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Last Updated
                      </a>
                    </th>
                    <th scope="col"></th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($records as $record):?>
                    <?php $parcel_status_label = get_parcel_status_label($record->tracking_tag); ?>
                    <tr>

                      <td>
                          <a href="#" class="edit_btn" title="Edit" data-spares_shipment_id="<?=$record->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
                          <a href="#" title="Delete" class="delete_btn" data-spares_shipment_id="<?=$record->id?>" ><i  class="bi bi-trash ms-2 "></i></a>
                      </td>
                      <td>
                        <?=$record->id?>
                      </td>
											<td style="color:orange; border: 1px solid orange;">
												<a target="_blank" href="<?=get_order_view_url().$record->order_id?>">
												<?=$record->order_id ? $record->order_id : 'NA'?>
												</a>
											</td>
											<td style="color:red; border: 1px solid red;">
													<?=get_collection_type_label($record->collection_type_id)?>
											</td>
											<td style="color:grey; border-top: 1px solid yellow;">
												<?= $record->company?>
											</td>


											<td style="color:green; border: 1px solid green;">
												<?=$record->tracking_number?>
											</td>
											<td><?=$record->is_royal_mail == VALUE_YES ? 'Yes': 'No' ?></td>
                      <td><?=$record->is_completed == VALUE_YES ? 'Yes': 'No' ?></td>

											<td >
												<?=get_date_formatted_dmy($record->reference_date)?>
											</td>

											<td>
												<a target="_blank" href="<?="https://www.aftership.com/track/".$record->tracking_number?>"> <?=$parcel_status_label?> </a>
											</td>
                      <td>
                        <?php if (strtolower($parcel_status_label) != 'delivered'): ?>
                          <?=$record->estimated_delivery_ts ? utc_to_london_formatted_dmyhi( $record->estimated_delivery_ts ) : ''?>

                        <?php endif; ?>
                      </td>
											<td>
												<?=$record->tracking_api_ts ? utc_to_london_formatted_dmyhi( $record->tracking_api_ts ) : ''?>
											</td>






                      <td>
													<a href="<?=site_url('collections/list_spares_shipment_parts/'.$record->id)?>"  title="list spares shipment parts" >Core spare parts <i  class="bi bi-arrow-up-right-square ms-1"></i></a>
													<br><br>
                          <a href="#" class="edit_btn" title="Edit" data-spares_shipment_id="<?=$record->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
                          <a href="#" title="Delete" class="delete_btn" data-spares_shipment_id="<?=$record->id?>" ><i  class="bi bi-trash ms-2 "></i></a>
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




  </div>
 </section>

 <?php echo isset($pagination_block)? $pagination_block : ''?>
 <form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
		<span id="dlg" class="closeable_dlg"></span>
	</form>
