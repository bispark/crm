<?php
/*
 * Created on March 22, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>



<div class="pagetitle">
	<h1>Review Website Activities (Leadinfo)</h1>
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
                    <h5 class="card-title" style=" float: right "><span ><?= $leadinfo_detail->company?></span></h5>
                </div>

              </div>

              <table class="table table-borderless datatable table-striped">
                <thead>
                  <tr>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "visit_ts");?>
                      <a href="<?= base_url('website_visitor_leadinfo/activities/'.$leadinfo_detail->id).'/sort_col/visit_ts/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Date
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "url");?>
                      <a href="<?= base_url('website_visitor_leadinfo/activities/'.$leadinfo_detail->id).'/sort_col/url/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        URL's Viewed
                      </a>
                    </th>

										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "page_title");?>
                      <a href="<?= base_url('website_visitor_leadinfo/activities/'.$leadinfo_detail->id).'/sort_col/page_title/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Page Title
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "duration");?>
                      <a href="<?= base_url('website_visitor_leadinfo/activities/'.$leadinfo_detail->id).'/sort_col/duration/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Duration (secs)
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "referrer");?>
                      <a href="<?= base_url('website_visitor_leadinfo/activities/'.$leadinfo_detail->id).'/sort_col/referrer/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Source Medium
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_reviewed");?>
                      <a href="<?= base_url('website_visitor_leadinfo/activities/'.$leadinfo_detail->id).'/sort_col/is_reviewed/sort_order/'.$link_obj->next_order.'/'?>">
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
												<?=$record->visit_ts > 0 ? date("d/m/Y", $record->visit_ts): ''?>
											</td>
											<td>
													<?= $record->url?>
											</td>
											<td>
													<?= $record->page_title?>
											</td>
											<td>
													<?=$record->duration?>
											</td>
											<td>
													<?=$record->referrer?>
											</td>
											<td>
												<input type="checkbox"  name="ids[]" class="activity_cbx"  value="<?=$record->id?>" <?= $record->is_reviewed == VALUE_YES ? "checked" : ""?> >

											</td>



											<td>
													<a href="#" title="Delete" class="delete_page_view_btn" data-page_view_id="<?=$record->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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
