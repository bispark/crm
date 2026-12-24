
					<div class="card recent-sales overflow-auto" >
						<?php if (empty($records)): ?>
                <?php show_info("No records found.")?>
						<?php else: ?>

							<div class="card-body sortable searchable fixed-columns" >
								<div class="row">
									<div class="col-6">
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
									</div>
                  <div class="col-6">
                    <?php if (get_is_admin()): ?>
									   <a  class="export-link"  href="<?=site_url("export/catalog_sent_dates/".$report_type)?>" >Export</a>
                   <?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable">
									<thead>
										<tr>
											<th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "sent_ts");?>
                        <a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/sent_ts/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Last Catalogue Sent Date
                        </a>
                      </th>
											<th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "template_name");?>
                        <a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/template_name/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Catalogue Template Sent
                        </a>
                      </th>
                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                        <a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Company
                        </a>
                      </th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact Name
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_country");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													<?=$link_obj->img?>
													Country
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "performance_score");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/performance_score/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Score
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "delay_percent");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/delay_percent/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Frequency
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_order_closed_ts");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/latest_order_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Latest Order Closed Date
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "total_spend");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/total_spend/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Total Spend
												</a>
											</th>
                      <th scope="col">

												Fleet
											</th>


										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>
												<td>
													<?php /* ID: <?=$record->id?> <br/> */ ?>
													<?=$record->sent_ts > 0 ? utc_to_london_formatted_dmyhi($record->sent_ts): ''?></td>
												<td><?=$record->template_name?></td>
                        <td>
													<?php if($record->customer_id): ?>
														<a href="<?=site_url("customer/details/".$record->customer_id)?>">
														<?=ucwords_null($record->company) ?>

														</a>

													<?php else: ?>
														<?=ucwords_null($record->company) ?>
													<?php endif; ?>
                        </td>

												<td>
													<?php if($record->customer_id): ?>
														<a target="_blank" href="<?=$customer_view_url."?q=".$record->customer_id?>"><?=$record->customer_id?></a>
													<?php endif; ?>
												</td>

												<td><?=$record->first_name ||  $record->last_name  ? ucwords_null($record->first_name." ", $record->last_name): '' ?></td>

												<td><?=get_customer_country($record)?></td>

                        <td><?=$record->customer_type?></td>

                        <?php $o = get_customer_grade($record->account_type); ?>
                        <td><?=$o->label?></td>
												<td><?=$record->performance_badge?></td>
												<td><?=$record->customer_score_badge?></td>
												<td><?=$record->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmy($record->latest_order_closed_ts): 'na'?></td>
												<td><?=$record->total_spend ? number_format($record->total_spend, 2): '0.00'?></td>
												<td> <?=@implode(", ", $record->customer_fleets) ?> </td>
											</tr>
											<?php endforeach; ?>

										</tbody>
									</table>

								</div> <!-- end of card body -->

							<?php endif; ?>

						</div>
