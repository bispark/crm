<?php
/*
 * Created on August 14, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Marketing Email Results</h1></div>

<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('report/marketing_call_results/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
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
                          <a  class="export-link"  href="<?=site_url("export/marketing_call_results")?>" >Export</a>
                        <?php endif; ?>
                      </div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "marketing_call_ts");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/marketing_call_ts/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Date
                            </a>
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              CVE Agent
                            </a>
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_company");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/customer_company/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Company
                            </a>
                          </th>
                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Customer Number
                            </a>
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Grade
                            </a>
                          </th>




													<th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "text");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/text/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Original Note
                            </a>
                          </th>

	                        <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "marketing_call_result_text");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/marketing_call_result_text/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Marketing Email Result Note
                            </a>
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "marketing_call_result_tag");?>
                            <a href="<?= base_url('report/marketing_call_results').'/sort_col/marketing_call_result_tag/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Marketing Email Result Tag
                            </a>
                          </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $note):?>
													<tr>
                            <td><?=$note->marketing_call_ts > 0 ? utc_to_london_formatted_dmyhi($note->marketing_call_ts): 'na'?></td>
                            <td><?=ucwords_null($note->first_name. " ".$note->last_name)?></td>

		                        <td>
                              <a  href="<?=site_url('customer/details/'.$note->customer_id)?>">
                              <?=ucwords_null($note->customer_company) ?>
                            </a>
                            </td>



                            <td><a target="_blank" href="<?=get_customer_view_url()."?q=".$note->customer_id?>"><?=$note->customer_id?></a> </td>

                            <?php $o = get_customer_grade($note->customer_account_type); ?>
                            <td><?=$o->label?></td>

                            <td><?=$note->text?></td>

                            <td><?=$note->marketing_call_result_text?></td>
                            <td><?=$note->marketing_call_result_tag?></td>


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
