
<?php
function _get_foramtted_address($address1, $address2, $city, $state, $country, $postcode) {
	$address = array();
	if($address1)   {
		$address[] = ucwords_null($address1);
	}
	else if($address2)   {
		$address[] = ucwords_null($address2);
	}
	$line = array();
	if($city) {
		$line[] = ucwords_null($city);
	}
	if($state) {
		$line[] = ucwords_null($state);
	}
	if(!empty($line)) {
		$address[] = @implode(", ", $line);
	}
	$last_line = array();
	if($postcode) {
		$last_line[] = $postcode;
	}
	if($country) {
		$last_line[] = ucwords_null($country);
	}
	if(!empty($last_line)) {
		$address[] = @implode(", ", $last_line);
	}
	return @implode("<br> ", 	$address);
}
 ?>
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Insurance Quotes</h1>
	</div>


</div>



<section>
  <div class="row">
    <div class="card ">
      <div class="card-body">
        <h5 class="card-title"></h5>
         <form action="<?=site_url('admin/insurance_quote/index')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
           <div class="row mb-3">


                   <label for="filter_status_id" class="col-sm-1 col-form-label">Status</label>

                   <div class="col-8 col-sm-4 ">
                     <select name="filter_status_id" id= "filter_status_id"  class="form-select" aria-label="" onchange="this.form.submit();" >
                       <?php foreach ($insurance_quote_status_assoc as $status_id=>$label): ?>
                         <option  value="<?=$status_id?>" <?=$filter_status_id == $status_id ? "selected" : ""?>><?=$label?> </option>
                       <?php endforeach; ?>
                     </select>
                   </div>




           </div>
         </form>

      </div> <!-- end of card body -->
    </div> <!-- end of card -->

  </div> <!--end of row-->
</section>

<?php show_flash_message()?>
<?php show_errors($errors)?>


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


											<div class="col-6">
												<?php if($n_unconfirmed_quotes > 0): ?>
												 <button    class="btn btn-primary mt-3" id="confirm_all_unconfirmed" name="confirm_all_quotes"  title="Confirm All Unconfirmed" >Confirm All Unconfirmed</button>
											  <?php endif; ?>
											</div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Order Number
														</a>
													</th>

													<th scope="col">
														Quote Id
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipped_ts");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/shipped_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Shipped Date
														</a>
													</th>


													<th scope="col">
														Origin Address
													</th>
													<th scope="col">
														Destination Address
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "consignee_name");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/consignee_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
														  Consignee Name
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "insured_value_gbp");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/insured_value_gbp/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
														  Insured Value
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "gross_premium_amount");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/gross_premium_amount/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Gross Premium Amount
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "quote_start_ts");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/quote_start_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Valid From
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "quote_end_ts");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/quote_end_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Valid To
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "bill_of_landing_number");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/bill_of_landing_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Bill Of Landing Number
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "reference_id");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/reference_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Reference
														</a>
													</th>


													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
														<a href="<?= base_url('admin/insurance_quote/index').'/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Status
														</a>
													</th>


													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>
													<tr>

		                        <td>
															<a target="_blank" href="<?=get_order_view_url().$record->order_id?>">
															<?=$record->order_id?>
															</a>

														</td>
														<td>

															<?=$record->quote_id?>

														</td>

														<td><?= $record->shipped_ts ? utc_to_london_formatted_dmyhi($record->shipped_ts): ''?></td>
														<td>
															<?= _get_foramtted_address($record->origin_address1, $record->origin_address2, $record->origin_city, $record->origin_state, $record->origin_country, $record->origin_postcode) ?>
														</td>
														<td>
															<?= _get_foramtted_address($record->destination_address1, $record->destination_address2, $record->destination_city, $record->destination_state, $record->destination_country, $record->destination_postcode) ?>
														</td>
														<td><?=$record->consignee_name?></td>
														<td><?=number_format($record->insured_value_gbp, 2, ".") ?></td>
														<td><?=number_format($record->gross_premium_amount, 2, ".") ?></td>
														<td><?=utc_to_london_formatted_dmyhi($record->quote_start_ts) ?></td>
														<td><?=utc_to_london_formatted_dmyhi($record->quote_end_ts) ?></td>
														<td><?=$record->bill_of_landing_number ?></td>
														<td><?=$record->reference_id ?></td>

														<td><?=ups_capital_get_insurance_quote_status_label($record->status_id) ?></td>


														<td>
															<?php if($record->status_id == Insurance_quotes :: STATUS_UNCONFIRMED): ?>
																<a href="#" title="confirm" class="btn btn-outline-primary btn-sm action_btn" data-action="CONFIRMED" data-id="<?=$record->id?>"> <i class="bi bi-check-circle"></i> CONFIRM</a>
																<a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>"><i  class="bi bi-trash ms-2 "></i></a>

															<?php endif; ?>

															<?php if($record->status_id == Insurance_quotes :: STATUS_CONFIRMED): ?>
																<a href="#" title="void" class="btn btn-outline-primary  action_btn" data-action="VOID" data-id="<?=$record->id?>"><i class="bi bi-dash-circle"></i> VOID</a>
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







				</div><!-- End of row -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
