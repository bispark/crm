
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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiry_id");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/enquiry_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Enquiry Number
												</a>
											</th>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/catalog_sent_dates/'.$report_type).'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact Name
												</a>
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
													<?=ucwords_null($record->company) ?>
                        </td>

												<td>
													<?php if($record->enquiry_id): ?>
														<?=get_enquiry_number_formatted($record->enquiry_id)?>
													<?php endif; ?>
												</td>

												<td><?=$record->first_name ||  $record->last_name  ? ucwords_null($record->first_name." ", $record->last_name): '' ?></td>



											</tr>
											<?php endforeach; ?>

										</tbody>
									</table>

								</div> <!-- end of card body -->

							<?php endif; ?>

						</div>
