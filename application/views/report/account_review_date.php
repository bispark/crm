<?php
/*
 * Created on July 12, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Account Review Date</h1></div>

<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('report/account_review_date/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
               <div class="row mb-3">
                   <label for="filter_dmy" class="col-sm-2 col-form-label">Date:</label>
                   <div class="col-8 col-sm-3 ">
                     <input type="date" name="filter_dmy" id="filter_dmy"  value="<?=get_date_formatted_ymd($filter_dmy)?>" class="my-2 my-sm-0 form-control" >
                   </div>
                   <div class="col-sm-2">
                      <button type="submit" class="btn btn-outline-primary my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if($filter_dmy) :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
                      <?php endif;?>
                   </div>

               </div>
             </form>

          </div> <!-- end of card body -->
        </div> <!-- end of card -->


      </div> <!--end of row-->


</section>


    <section class="section dashboard mt-4">
        <?php show_flash_message()?>

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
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
                      <div class="col-6">
                        <?php if (get_is_admin()): ?>
                          <a  class="export-link"  href="<?=site_url("export/account_review_date")?>" >Export</a>
                        <?php endif; ?>
                      </div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                            <a href="<?= base_url('report/account_review_date').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Company
                            </a>
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
                            <a href="<?= base_url('report/account_review_date').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Grade
                            </a>
                          </th>
													<th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                            <a href="<?= base_url('report/account_review_date').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Customer Number
                            </a>
                          </th>

	                        <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "account_review_ts");?>
                            <a href="<?= base_url('report/account_review_date').'/sort_col/account_review_ts/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Account Review Date
                            </a>
                          </th>
                          <th scope="col">

                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "total_closed");?>
                            <a href="<?= base_url('report/account_review_date').'/sort_col/total_closed/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Closed Order Total
                            </a>
                          </th>
                          <th scope="col">
                            Overdue
                          </th>

	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $customer):?>
													<tr>
		                        <td>
                              <a  href="<?=site_url('customer/details/'.$customer->id)?>">
                              <?=ucwords_null($customer->company) ?>
                            </a>
                            </td>
                            <?php $o = get_customer_grade($customer->account_type); ?>
                            <td><?=$o->label?></td>
                            <td><a target="_blank" href="<?=$customer_view_url."?q=".$customer->id?>"><?=$customer->id?></a> </td>


														<td><?=$customer->account_review_ts > 0 ? date('d/m/Y', $customer->account_review_ts): 'na' ?></td>

                            <td><?=$customer->total_closed?></td>
                            <td>
                              <?= is_ts_overdue($customer->account_review_ts ) ? 'Yes' : 'No' ?>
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
