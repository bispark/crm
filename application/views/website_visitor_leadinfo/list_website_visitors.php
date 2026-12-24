<?php
/*
 * Created on August 03, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>
<?php
$selected_leadinfo_ids = get_selected_entity_ids($cbx_value_key);
$selected_leadinfo_ids_label = "";
if(count($selected_leadinfo_ids) > 0) {
	$selected_leadinfo_ids_label = count($selected_leadinfo_ids)." selected";
}
?>


<div class="pagetitle">
	<h1>Website Visitors (Leadinfo)</h1>
	<nav><ol class="breadcrumb"></ol></nav>
</div><!-- End Page Title -->

<?php show_flash_message()?>

<?=$filter_block?>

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

									<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span>
										<span class="badge bg-warning text-dark" id="selected_leadinfo_ids_label" ><?=$selected_leadinfo_ids_label?></span>
										<a href="#" style="display: <?=$selected_leadinfo_ids_label ? 'inline': 'none' ?>" title="Delete" id="delete_selected_leadinfo_ids_btn" ><i  class="bi bi-trash ms-2 "></i></a>


									</h5>
									<?php /*
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
									*/ ?>
							  </div>

              </div>

              <table class="table table-borderless datatable table-striped">
                <thead>
                  <tr>
										<th scope="col">
											<input type="checkbox"  name="select_all"   id="select_all" >
										</th>
										<th scope="col"></th>

										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "api_ts");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/api_ts/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Last Visited
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Company
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Country
                      </a>
                    </th>
										<?php /*
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "address");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/address/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Location
                      </a>
                    </th> */?>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "industry");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/industry/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Industry
                      </a>
                    </th>
                    <th scope="col">
											<?php /*
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "sales_volume");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/sales_volume/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Size
                      </a>
											*/ ?>
											Size
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Phone/Email
                      </a>
                    </th>

										<th scope="col">
											<?php $link_obj =get_link_obj($sort_col, $sort_order, "tags");?>
											<a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/tags/sort_order/'.$link_obj->next_order.'/'?>">
												<?=$link_obj->img?>
												Tags
											</a>
										</th>
										<th scope="col">Comments </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "catalog_note");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/catalog_note/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Catalogue
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Customer Number
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_potential");?>
                      <a href="<?= base_url('website_visitor_leadinfo/index').'/sort_col/is_potential/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Potential
                      </a>
                    </th>
										<th scope="col"></th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($records as $record):?>
                    <tr>
											<td>
												<input type="checkbox"  name="ids_leadinfo[]" class="leadinfo-id-cbx"  value="<?=$record->id?>" <?= in_array($record->id, get_selected_entity_ids($cbx_value_key)) ? "checked" : ""?> >
											</td>
											<td>
												<a href="<?=site_url("website_visitor_leadinfo/activities/".$record->id)?>"><i  class="bi bi-eye"></i>

											</td>

											<td>
													<?=$record->last_visit_ts > 0 ? date('d/m/Y', $record->last_visit_ts): 'na';?>
											</td>

											<td>
												<?php if (!$record->customer_id): ?>
													<?=ucwords_null($record->company)?>
												<?php else: ?>
													<a  href="<?=site_url('customer/details/'.$record->customer_id)?>">
														<?=ucwords_null($record->company)?>
													</a>
												<?php endif; ?>

											</td>
											<td>
												<?=ucwords_null($record->country)?>
													<?php /*get_lead_address_formatted($record)*/ ?>
											</td>
											<td>
													<?=ucwords_null($record->industry)?>
											</td>
											<td>
													<?=$record->sales_volume? $record->sales_volume : 'na'?>
											</td>
											<td>
												<?=get_lead_contact_formatted($record) ?>


											</td>

											<td><?=$record->tags ?></td>
											<td><?=$record->comments ?></td>
											<td>
											 <a href="#" class="edit_leadinfo_catalog_note_btn" title="Edit" data-leadinfo_id="<?=$record->id?>">
							           <i style="margin-left:10px" class="bi bi-pencil-square"></i>
							         </a>
											 <?php if ($record->catalog_note): ?>
												 <?=$record->catalog_note?>
											 <?php endif; ?>
											</td>


											<td>
											 <a href="#" class="edit_leadinfo_customer_id_btn" title="Edit" data-leadinfo_id="<?=$record->id?>">
							           <i style="margin-left:10px" class="bi bi-pencil-square"></i>
							         </a>
											 <?php if ($record->customer_id): ?>
												 <a target="_blank" href="<?=get_customer_view_url()."?q=".$record->customer_id?>"><?=$record->customer_id?></a>
											 <?php endif; ?>
											</td>





											<td>
												<?php /*
												 <span id="is_potential_label_<?=$record->id?>"><?= $record->is_potential == VALUE_YES ? ' Yes': 'No' ?> </span>
												 */ ?>
												 <input type="checkbox"  name="ids[]" class="crm_cbx"  value="<?=$record->id?>" <?= $record->is_potential == VALUE_YES ? "checked" : ""?> >
											</td>

											<td>

												<a href="<?=site_url("website_visitor_leadinfo/activities/".$record->id)?>"><i  class="bi bi-eye  ms-2"></i>

													<a href="#" title="Delete" class="delete_leadinfo_btn" data-leadinfo_id="<?=$record->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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
 <form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
   <span id="dlg" class="closeable_dlg"></span>
 </form>
