<?php
/*
 * Created on June 10, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Notes List</h1></div>
<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('report/notes_history/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

                  <div class="row mb-3">
                      <label for="date_from_dmy" class="col-sm-2 col-form-label">Date Range:</label>
                      <div class="col-8 col-sm-3 ">
                        <input type="date" name="date_from_dmy" id="date_from_dmy"  value="<?=get_date_formatted_ymd($date_from_dmy)?>" class="my-2 my-sm-0 form-control"  >
                      </div>
                      <div class="col-8 col-sm-3 ">
                        <input type="date" name="date_to_dmy" id="date_to_dmy" value="<?=get_date_formatted_ymd($date_to_dmy)?>" class="my-2 my-sm-0 form-control"  >
                      </div>
                      <div class="col-sm-2">
                         <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                         <?php if($date_from_dmy || $date_to_dmy) :?>
                           <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                         <?php endif;?>
                      </div>
                  </div>

            </form>
            </div>
          </div>
      </div> <!--end of row-->
</section>

<section class="section dashboard">
	<h5 class="card-title mb-1"> </h5>

  <?php show_flash_message()?>
	<div class="row">

		<!-- Left side columns -->
		<div class="col-lg-12">
			<div class="row">
				<!-- Recent Sales -->
				<div class="col-12" >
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
									   <a  class="export-link"  href="<?=site_url("export/notes_history")?>" >Export</a>
                   <?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable">
									<thead>
										<tr>
                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                        <a href="<?= base_url('report/notes_history').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Company
                        </a>
                      </th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/notes_history').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact Name
												</a>
											</th>



                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('report/notes_history').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_email");?>
												<a href="<?= base_url('report/notes_history').'/sort_col/customer_email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
												<a href="<?= base_url('report/notes_history').'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
												<a href="<?= base_url('report/notes_history').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "text");?>
												<a href="<?= base_url('report/notes_history').'/sort_col/text/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Content
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
												<a href="<?= base_url('report/notes_history').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date
												</a>
											</th>


										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>
                        <td>
                          <a  href="<?=site_url('customer/details/'.$record->customer_id)?>">
                          <?=ucwords_null($record->customer_company) ?>
                        </a>
                        </td>
												<td><?=ucwords_null($record->customer_first_name ." ".$record->customer_last_name)?></td>

                        <td>
                          <a target="_blank" href="<?=$customer_view_url."?q=".$record->customer_id?>"><?=$record->customer_id?></a>

                        </td>
												<td><?=$record->customer_email ?></td>

                        <td><?=$record->customer_account_type?></td>
                        <?php $o = get_customer_grade($record->customer_account_type); ?>
                        <td><?=$o->label?></td>
                        <td><?=$record->text?></td>
                        <td><?=date('d/m/y', strtotime($record->created))?></td>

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
