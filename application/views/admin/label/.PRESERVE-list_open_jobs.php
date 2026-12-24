
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>

<?php
$selected_order_ids = get_selected_entity_ids($cbx_value_key);
$selected_order_ids_label = "";
if(count($selected_order_ids) > 0) {
	$selected_order_ids_label = count($selected_order_ids)." selected";
}
?>
<style>
      .custom-checkbox .form-check-input:checked {
        background-color: red;
        border-color: red;
      }
</style>
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Labels</h1>
	</div>
	<button type="button" class="btn btn-primary print_label_btn" data-id="">Print Label</button>

</div>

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

                  <?php show_info("No records found") ?>
              <?php else: ?>

              <div class="card-body sortable searchable fixed-columns" >
                <div class="row">
                  <div class="col-6">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
										<span class="badge bg-warning text-dark" id="selected_order_ids_label" ><?=$selected_order_ids_label?></span>
										<button onclick='$j("#print_labels").trigger("click");'  style="display:<?=$selected_order_ids_label ? 'inline' : 'none'?>;"  class="btn btn-primary ms-5 " id="print_labels_top" title="print labels" >Print Labels</button>
									</div>

                </div>

                <table class="table table-borderless datatable table-striped" >
                  <thead>
                    <tr>
                      <th scope="col">
													<input type="checkbox"  name="select_all"   id="select_all" >
                      </th>
                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                        <a href="<?= base_url('admin/label/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Job Number
                        </a>
                      </th>

                      <th scope="col">
                        Products
                      </th>

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "inside_ts");?>
                        <a href="<?= base_url('admin/label/index').'/sort_col/inside_ts/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Date / Time Received
                        </a>
                      </th>
                      <th scope="col">
                        Repair / Warranty
                      </th>

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
                        <a href="<?= base_url('admin/label/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Engineer Assigned
                        </a>
                      </th>
<?php /*
                      <th scope="col">
                        Last Note Date / Time
                      </th>
                      */ ?>

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "status_name");?>
                        <a href="<?= base_url('admin/label/index').'/sort_col/status_name/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Status
                        </a>
                      </th>

<?php /*

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "inside_ts");?>
                        <a href="<?= base_url('admin/label/index').'/sort_col/inside_ts/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Time Elapsed Since Arrival
                        </a>
                      </th>
                      */ ?>

											<th scope="col">
													Template
											</th>

                    </tr>

                  </thead>
                  <tbody>
                    <?php foreach ($records as $record):?>
                      <?php $text_clr = get_job_delay_color($record->inside_ts); ?>
                    <tr>
                      <td>
												<input  type="checkbox"  name="ids[]" class="order-id-cbx"  value="<?=$cbx_value_key?>|<?=$record->id?>" <?= in_array($record->id, $selected_order_ids) ? "checked" : ""?> >
												<?php /* if($customer->message_template_name && $customer->schedule_ts > 0): ?>
													<i class="bi bi-square-fill" style="color:purple;"></i>
												<?php endif; */?>
                      </td>

                      <td >
                        <a target="_blank" href="<?=get_order_view_url().$record->id?>">
                        <?=$record->id?>
                        </a>

                      </td>

                      <td  style="color:<?=$text_clr?>;">
                        <?php if(!empty($record->parts)): ?>
                          <?=implode("<br>", $record->parts) ?>
                        <?php endif;?>
                        </td>

                      <td style="color:<?=$text_clr?>;"><?=$record->inside_ts > 0? utc_to_london_formatted_dmyhi($record->inside_ts): ''?></td>
                      <td style="color:<?=$text_clr?>;"><?= $record->warranty_reference_1 == 0  &&  $record->warranty_reference_2 == 0 ? 'Repair' : 'Warranty'?></td>

                      <td >

                        <a href="<?=site_url('admin/engineering/engineer_stats/'.$record->engineer_id) ?>"><?=ucwords_null($record->first_name. " ".$record->last_name)?></a>

                          <?php if ($record->engineer_id && $record->engineer_is_working): ?>
                            <!-- <span>*</span> -->
                            <div class="spinner-border text-success crm-tiny-loader"  role="status"></div>

                          <?php endif; ?>
                          <?php if($record->engineer2_id): ?>
                            | <a href="<?=site_url('admin/engineering/engineer_stats/'.$record->engineer2_id) ?>"><?=ucwords_null($record->engineer2_full_name)?></a>
                            <?php if ($record->engineer2_is_working): ?>
                            <!--  <span>*</span> -->
                              <div class="spinner-border text-success crm-tiny-loader " role="status"></div>
                            <?php endif;?>
                          <?php endif;?>


                      </td>




<?php /*
                      <td style="color:<?=$text_clr?>;"><?= $record->latest_fixably_note_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_fixably_note_ts): ''?></td>
*/?>
                      <td style="color:<?=$text_clr?>;"><?=$record->status_name?></td>

<?php /*
                      <td style="color:<?=$text_clr?>;">
                        <?= $record->inside_ts > 0 ? seconds_to_days_hours_label(time() - $record->inside_ts) : '' ?>

                      </td>
                      */ ?>

											<td>
												<select name="label_template"  data-order_id="<?=$record->id?>"  class="form-select" aria-label="" >
													<option value=""></option>
                          <?php foreach ($label_templates as $label_template): ?>
                            <option   value="<?=$label_template->id?>" <?=$record->label_template_id == $label_template->id ? "selected" : ""?>><?=ucwords_null($label_template->name)?></option>
                          <?php endforeach; ?>
                        </select>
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







    </div><!-- End of row -->

    </div>
  </section>

  <?php echo isset($pagination_block)? $pagination_block : ''?>
	<?php if (!empty($records)): ?>
				<section class="section ">
						 <div class="row">
								<div class="card ">
									<div class="card-body">

										 <form action="<?=site_url('admin/label/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
											 <div class="row pt-3">
												 		<input type="hidden" name="form_name" value="print_selected_labels_form" />
														<input type="hidden" name="selected_order_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >
														<div class="col-12 col-sm-4">
														 <button type="submit"  class="btn btn-primary mt-2 mt-sm-0" id="print_labels"  name="print_labels" value="print_labels" title="print labels" >Print Labels</button>
													</div>
												</div> <!--end of row -->
											 </form>
										 </div>
									</div>
							</div>
				</section>
		<?php endif; ?>

  <form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
    <span id="dlg" class="closeable_dlg"></span>
  </form>
