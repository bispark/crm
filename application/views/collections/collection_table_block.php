
<script>

  function generatePDF() {
    hide_table_column(6, "collection_table");
    hide_by_class_name('ups-pickup-img');
    const element = document.getElementById("collection_table");
    const element_width = element.offsetWidth;
    var options = {
      margin: 1,
      filename: 'collections.pdf',
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: {
        // Set the width of the canvas to the element's actual width
        width: element_width,
        scale: 1 // Adjust scale if necessary, higher quality means larger file
      },
      jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } //landscape, portrait
    };
          // Generate and save the PDF
          html2pdf().from(element).set(options).save();
  }

  function hide_by_class_name(class_name) {
    // Select all elements with the class 'item'
    const elements = document.getElementsByClassName(class_name);
    // Alternatively using querySelectorAll: const elements = document.querySelectorAll('.item');

    // Iterate over the elements and set the display style
    for (let i = 0; i < elements.length; i++) {
      elements[i].style.display = 'none';
    }
  }

  function hide_table_column(columnIndex, tableId) {
    const table = document.getElementById(tableId);
    const rows = table.rows; // Accesses all rows (including thead and tbody)

    for (let i = 0; i < rows.length; i++) {
        // cells property gets all cells (th and td) in a row
        const cell = rows[i].cells[columnIndex - 1]; // nth-child is 1-based, array index is 0-based
        if (cell) {
            cell.style.display = "none";
        }
    }
}


</script>

<section>
  <div class="row">
    <div class="card ">
      <div class="card-body">
        <h5 class="card-title"></h5>
         <form action="<?=site_url('collections/index')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
           <div class="row mb-3">




                   <label for="filter_tracking_tag" class="col-sm-1 col-form-label">Parcel Status</label>

                   <div class="col-12 col-sm-2 ">
                     <select name="filter_tracking_tag" id= "filter_tracking_tag"  class="form-select" aria-label=""  onchange="$j('.apply_filter_btn').click()">
                        <option  value="all" <?=!$filter_tracking_tag? "selected" : ""?>>All </option>
                       <?php foreach ($tracking_tags as $tag=>$count): ?>
                         <option  value="<?=$tag?>" <?=$filter_tracking_tag == $tag ? "selected" : ""?>><?=get_parcel_status_label($tag)?> (<?=$count?>)</option>
                       <?php endforeach; ?>
                     </select>
                   </div>


                   <label for="filter_status_name" class="col-sm-1 col-form-label">Queue Status</label>

                   <div class="col-12 col-sm-3 ">
                     <select size = "5" multiple name="filter_status_names[]" id= "filter_status_names"  class="form-select" aria-label="" <?php /*onchange="set_selected_tracking_filters(this)" */ ?> onblur="$j('.apply_filter_btn').click()">
                        <option  value="all" <?=in_array('all', $filter_status_names) ? "selected" : ""?>>All </option>
                       <?php foreach ($status_names as $status_name=>$count): ?>
                         <option  value="<?=$status_name?>" <?=in_array($status_name, $filter_status_names) ? "selected" : ""?>><?=ucwords_null($status_name)?> (<?=$count?>)</option>
                       <?php endforeach; ?>
                     </select>
                   </div>

                    <label for="filter_internal_reference" class="col-sm-2 col-form-label">Internal Reference</label>

                   <div class="col-12 col-sm-2 ">
                     <select name="filter_internal_reference" id= "filter_internal_reference"  class="form-select" aria-label="" onchange="$j('.apply_filter_btn').click()">
                        <option  value="all" <?=$filter_internal_reference == 'all' ? "selected" : ""?>>All </option>
                       <?php foreach ($internal_references as $internal_reference): ?>
                         <option  value="<?=$internal_reference?>" <?=$filter_internal_reference == $internal_reference ? "selected" : ""?>><?=$internal_reference?></option>
                       <?php endforeach; ?>
                     </select>
                   </div>
                   <?php /*



                   <?php $is_all_status_names_selected =  empty($filter_status_names) || (count($filter_status_names) == 1 && in_array('all', $filter_status_names)); ?>
                   <div class="col-sm-1">
                      <button style="display:none" type="submit" class="btn btn-outline-primary apply_filter_btn my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if( !$is_all_status_names_selected || $filter_tracking_tag != 'all' || $filter_internal_reference != 'all') :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
                      <?php endif;?>
                   </div>
                   */ ?>



           </div>

           <div class="row mb-3">






                   <div class="col-12 col-sm-4 ">
                        	<input type="text" name="filter_search_text" placeholder="Search by job number, tracking number, company..." class="crm-search-input apply_filter_btn" title="Enter search keyword" value="<?=$filter_search_text?>" onchange="$j('.apply_filter_btn').click()"/>
                          <?php /*
                          <div>Click <span class="fw-bold">enter </span> key after typing in search term.</div>
                          */ ?>
                   </div>




                   <?php $is_all_status_names_selected =  empty($filter_status_names) || (count($filter_status_names) == 1 && in_array('all', $filter_status_names)); ?>
                   <div class="col-4 col-sm-8  justify-content-end">
                      <button style="display:none" type="submit" class="btn btn-outline-primary apply_filter_btn my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if( $filter_search_text || !$is_all_status_names_selected || $filter_tracking_tag != 'all' || $filter_internal_reference != 'all'  ) :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
                      <?php endif;?>
                   </div>



           </div>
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
                <div class="col-sm-4">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
                </div>

                <div class="col-sm-2">
                  <a  class="export-link "  href="<?=site_url("collections/list_sent_repair_requests")?>" >UPS Labels Sent</a>
                </div>
                <div class="col-sm-6 ">
                  <div class="d-flex justify-content-end align-items-center">

                    <span  class="export-link hyper-link me-3"   onclick="generatePDF()"> <i class="bi bi-printer"></i> </span>
                    <?php if (get_is_admin()): ?>
                      <a  class="export-link "  href="<?=site_url("collections/export_collections/")?>" >Export</a>
                    <?php endif; ?>
                  </div>
                </div>



              </div>

              <table class="table table-borderless datatable table-striped" id="collection_table">
                <thead>
                  <tr>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
                      <a href="<?= base_url('collections/index').'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Job Number
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_status_id");?>
                      <a href="<?= base_url('collections/index').'/sort_col/order_status_id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Collection Type
                      </a>
                    </th>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_status_name");?>
                      <a href="<?= base_url('collections/index').'/sort_col/order_status_name/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Queue Status
                      </a>
                    </th>
                    <th scope="col">
                      Issue Note
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                      <a href="<?= base_url('collections/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Company
                      </a>
                    </th>
										<th scope="col">
                        Frequency
                    </th>
										<th scope="col">
											<?php $link_obj =get_link_obj($sort_col, $sort_order, "email_reference_90");?>
											<a href="<?= base_url('collections/index').'/sort_col/email_reference_90/sort_order/'.$link_obj->next_order.'/'?>">
												<?=$link_obj->img?>
												Email Ref. Last 90 Days
											</a>
										</th>
                    <th scope="col">
                        Catalogue Ref. Last 90 Days
                    </th>

                    <th scope="col">
                        Auto Catalogue
                    </th>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "shipment_tracking_number");?>
                      <a href="<?= base_url('collections/index').'/sort_col/shipment_tracking_number/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Tracking Number
                      </a>
                    </th>
                    <th scope="col" >
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "collection_arranged");?>
                      <a href="<?= base_url('collections/index').'/sort_col/collection_arranged/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Collection Arranged
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_internal_reference");?>
                      <a href="<?= base_url('collections/index').'/sort_col/order_internal_reference/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Internal Reference
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "tracking_tag");?>
                      <a href="<?= base_url('collections/index').'/sort_col/tracking_tag/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Parcel Status
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "tracking_api_ts");?>
                      <a href="<?= base_url('collections/index').'/sort_col/tracking_api_ts/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Last Updated
                      </a>
                    </th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($records as $record):?>
                    <tr>
											<td style="color:orange; border: 1px solid orange;">
												<a target="_blank" href="<?=get_order_view_url().$record->order_id?>">
												<?=$record->order_id?>
												</a>
											</td>
											<td style="color:red; border: 1px solid red;">
													<?=get_collection_type_label($record->order_status_id)?>
											</td>

                      <td>
													<?=$record->order_status_name?>
											</td>
                      <td>
													<?=$record->issue_note ? $record->issue_note : ""?>
											</td>
											<td style="color:grey; border-top: 1px solid yellow;">
												<?php if($record->company):?>
													<a  href="<?=site_url('customer/details/'.$record->customer_id)?>"><?=ucwords_null($record->company)?> </a><br>
												<?php endif;?>
												Customer # <a target="_blank" href="<?=get_customer_view_url()."?q=".$record->customer_id?>"><?=$record->customer_id?></a><br><br>

												<?php if($record->first_name || $record->last_name): ?>
													<?= ucwords_null($record->first_name. " ". $record->last_name) ?> <br>
												<?php endif; ?>

												<?=get_customer_address_formatted($record)?>
											</td>
											<td style="text-align: center;">
												<span>Frequency - <?=$record->customer_score?> </span>
													<?php if ($record->traffic_light):  ?>
                            <br>
														<img   src="<?=IMAGE_URL?><?=$record->traffic_light?>" alt="customer score"/>
													<?php endif; ?>
											</td>
											<td><?=$record->email_reference_90 ?> </td>

                      <td><?=$record->catalog_reference_90 ?> </td>
                      <td><?=$record->leaflets ?> </td>

											<td style="color:green; border: 1px solid green; text-align: center;">
												<?=$record->shipment_tracking_number?> <br>

                          <img class="ups-pickup-img edit_btn_pickup" src="<?=IMAGE_URL?>collections/ups-pickup.png" style="cursor: pointer;"  alt="schedule a collection on UPS"  data-id="" data-order_id="<?=$record->order_id?>"/>

                          <?php if($record->shipment_tracking_number): ?>

                            <button type="button" data-order_id="<?=$record->order_id?>" class="btn btn-outline-primary edit_send_repair_request_btn mt-2">
                              <?php if($record->resend_ups_label): ?>
                                Resend UPS Label
                              <?php else: ?>
                                Send UPS Label
                              <?php endif; ?>
                            </button>
                          <?php endif;?>
                      </td>

                      <td style=" text-align: center;"><input type="checkbox"   class="checkbox-lg crm_order_cbx"  value="<?=$record->order_id?>" <?= $record->collection_arranged == VALUE_YES ? "checked" : ""?> ></td>


											<td >
												<?=$record->order_internal_reference?>

                        <a href="#" class="edit_internal_reference_btn" title="Edit" data-order_id="<?=$record->order_id?>"><i  class="bi bi-pencil-square ms-2"></i></a>

											</td>

											<td>
												<a target="_blank" href="<?="https://www.aftership.com/track/".$record->shipment_tracking_number?>"> <?=get_parcel_status_label($record->tracking_tag)?> </a>
											</td>
											<td>
												<?=$record->tracking_api_ts ? utc_to_london_formatted_dmyhi( $record->tracking_api_ts ) : ''?>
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
