

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle">
		<h1>AI Call Summaries</h1>
	</div>


		<button  name="run" class="btn btn-primary mb-3 refresh-call-logs" >
			<i class="bi bi-bootstrap-reboot"></i>
		</button>

		<span id="refresh_ids" style="display:none"> <?=@implode(",", $refresh_ids)?></span>

</div>
<?=$search_block?>

    <?php show_flash_message()?>
		<h6 id="response-text"></h6>

		<section class="section dashboard mt-4">
			<?=$legend_block?>

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >


	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-sm-10">
													<?php if (!empty($records)): ?>
	                      	<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
												<?php endif;?>
											</div>

											<div class="col-sm-2" style="padding: 20px 0 15px 0;">

												<form action="<?=site_url('call_log/index/'.$call_id_arg.'/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
													<input onchange = "this.form.submit();" style="width: 90%;" type="date" name="filter_dmy" id="filter_dmy"  value="<?=$filter_dmy ? get_date_formatted_ymd($filter_dmy): ''?>" class="form-control" >
													<input type="hidden" name="form_name" value="filter_dmy_form" />
												</form>

											</div>
	                	</div>

										<?php if (empty($records)): ?>
	                      <?php show_info("No AI call summaries found.") ?>
										<?php else: ?>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col"></th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "row_id");?>
														<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/row_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															#
														</a>
													</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "api_ts");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/api_ts/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Date
															</a>
														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "api_ts");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/api_ts/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Time
															</a>
														</th>


														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_company");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/customer_company/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Company
															</a>
														</th>


														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Contact Name
															</a>
														</th>

														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_phone");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/contact_phone/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Contact Phone
															</a>
														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "type");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/type/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Type
															</a>
														</th>


														<th scope="col">
																AI Summary

														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "agent_first_name");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/agent_first_name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Agent
															</a>
														</th>



														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "tags");?>
															<a href="<?= base_url('call_log/index/'.$call_id_arg).'/sort_col/tags/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Tags
															</a>
														</th>
														<th scope="col">Products</th>
														<th scope="col"></th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>
													  <?php
														$text_clr_summary = get_summary_highlight_color($record->api_ts, $record->customer_id, $record->contact_phone);
														$text_clr_tags = get_tags_highlight_color( @explode(",", $record->tags));
													?>
													<tr>


														<td>
															<?php if($record->note_id) :?>
															<a href="#" class="edit_note_btn"   title="Edit" data-customer_id="<?=$record->customer_id?>"  data-note_id="<?=$record->note_id?>" ><i  class="bi bi-pencil-square"></i></a>
														  <?php endif; ?>
															<a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>"><i  class="bi bi-trash  "></i></a>

														</td>
														<td ><?=$record->row_id?> <br>
															<?php $call_uuid = get_submitted_form_call_uuid($record->id);
																if($call_uuid):?>
																	<span style="color: red"> <?=$record->id?> </span>
																  <a target="_blank"  href="<?=site_url('call_plus/edit/'.$call_uuid)?>" ><span class="badge bg-secondary">Call Plus <i  class="bi bi-arrow-up-right-square"></i></span> </a>
																<?php endif; ?>
														</td>

														<td >

														<?= utc_to_london_formatted_dmy($record->api_ts) ?>
														</td>

														<td >
															<?=utc_to_london_formatted_hi($record->api_ts)?>
														</td>
														<td >
															<a  href="<?=site_url('customer/details/'.$record->customer_id)?>">
															<?=ucwords_null($record->customer_company) ?>
															</a>
														</td>
														<td >
															<?=$record->contact_name?>
														</td>
														<td >
															<?=$record->contact_phone?>
														</td>
														<td >
															<?=ucwords_null($record->type)?>
														</td>
														<td style="color:<?=$text_clr_summary?>;">
															<?=$record->summary?>
														</td>
														<td >
															<?=ucfirst_null($record->agent_first_name). " ".ucfirst_null($record->agent_last_name)?>
														</td>

														<td style="color:<?=$text_clr_tags?>;">
															<?=$record->tags?>
														</td>

														<td>
															<?php if(!empty($record->products)): ?>
																<?php foreach ($record->products as $product): ?>
																	 <img style="width:32px;" src="<?=get_product_image_url_for_product($product)?>" /><br>
																	 <a href="<?=site_url("admin/product/details/".$product->part_number)?>" ><?= $product->name?> </a> <br><br>
																<?php endforeach; ?>
															<?php endif; ?>
														</td>
														<td>
															<?php if($record->note_id) :?>
															<a href="#" class="edit_note_btn"   title="Edit" data-customer_id="<?=$record->customer_id?>"  data-note_id="<?=$record->note_id?>" ><i  class="bi bi-pencil-square"></i></a>
														 <?php endif; ?>


															 <a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>"><i  class="bi bi-trash"></i></a>

														</td>

		                      </tr>
												<?php endforeach; ?>

	                    </tbody>
	                  </table>

										<?php endif; ?>

	                </div> <!-- end of card body -->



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
