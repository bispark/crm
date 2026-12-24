<?php
/*
 * Created on August 03, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>



<div class="pagetitle">
	<h1>Review Website Activities</h1>
	<nav><ol class="breadcrumb"></ol></nav>
</div><!-- End Page Title -->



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

                <?php show_info("No records found.") ?>
            <?php else: ?>

            <div class="card-body sortable searchable fixed-columns" >
              <div class="row">
                <div class="col-6">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
                </div>
								<div class="col-6" >
                    <h5 class="card-title" style=" float: right "><span ><?= $vq_lead->company?></span></h5>
                </div>

              </div>

              <table class="table table-borderless datatable table-striped">
                <thead>
                  <tr>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "date");?>
                      <a href="<?= base_url('website_visitor_vq/activities/'.$vq_lead->id).'/sort_col/date/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Date
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "page_path");?>
                      <a href="<?= base_url('website_visitor_vq/activities/'.$vq_lead->id).'/sort_col/page_path/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        URL's Viewed
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "page_duration");?>
                      <a href="<?= base_url('website_visitor_vq/activities/'.$vq_lead->id).'/sort_col/page_duration/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Duration (secs)
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "source");?>
                      <a href="<?= base_url('website_visitor_vq/activities/'.$vq_lead->id).'/sort_col/source/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Source Medium
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_reviewed");?>
                      <a href="<?= base_url('website_visitor_vq/activities/'.$vq_lead->id).'/sort_col/is_reviewed/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Reviewed
                      </a>
                    </th>

										<th scope="col"></th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($records as $record):?>
                    <tr>

											<td >
												<?=date("d/m/Y", $record->api_ts)?>
											</td>
											<td>
													<?= $record->page_path?>
											</td>
											<td>
													<?=$record->page_duration?>
											</td>
											<td>
													<?=$record->source?>
											</td>
											<td>
												<input type="checkbox"  name="ids[]" class="activity_cbx"  value="<?=$record->page_id?>" <?= $record->is_reviewed == VALUE_YES ? "checked" : ""?> >

											</td>



											<td>
													<a href="#" title="Delete" class="delete_session_page_btn" data-session_page_id="<?=$record->page_id?>"><i  class="bi bi-trash ms-2 "></i></a>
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


	</div><!-- End of  row -->

 </section>

 <?php echo isset($pagination_block)? $pagination_block : ''?>
 <form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
   <span id="dlg" class="closeable_dlg"></span>
 </form>
