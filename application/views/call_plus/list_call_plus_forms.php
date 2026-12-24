
<script>
var ORDER_VIEW_URL = "<?=get_order_view_url()?>";
var CUSTOMER_VIEW_URL = "<?=get_customer_view_url()?>";
var load_fixably_order_id = "<?=$load_fixably_order_id?>";
var load_fixably_customer_id = "<?=$load_fixably_customer_id?>";

window.onload = function() {
	if(load_fixably_order_id) {
		window.open(ORDER_VIEW_URL+load_fixably_order_id);
	}
	else if(load_fixably_customer_id) {
		window.open(CUSTOMER_VIEW_URL+'?q='+load_fixably_customer_id);
	}
};

function expand_call_summary(cell_id_prefix) {
	var brief_sumamry_elem = document.getElementById(cell_id_prefix+"_brief_summary");
	brief_sumamry_elem.style.display = 'none';

	var full_sumamry_elem = document.getElementById(cell_id_prefix+"_full_summary");
	full_sumamry_elem.style.display = 'block';
}
function collapse_call_summary(cell_id_prefix) {
	var brief_sumamry_elem = document.getElementById(cell_id_prefix+"_brief_summary");
	brief_sumamry_elem.style.display = 'block';

	var full_sumamry_elem = document.getElementById(cell_id_prefix+"_full_summary");
	full_sumamry_elem.style.display = 'none';
}

</script>

<style>
.span-as-hyperlink {
	color: blue;
	text-decoration: underline; /* Adds the traditional hyperlink underline */
  cursor: pointer;
}
</style>
<?php

function _get_styled($label, $val) {

$txt = "";
if($val == VALUE_YES) {
	$txt = '<strong class=" me-2">'.$label.'</strong>';
	$txt .= '<span class="badge text-bg-success">Yes </span>' ;
}


	return $txt;
}
function get_action_cell ($record) {
	$arr = array();
 if(get_can_edit_call_plus_form($record)) {
	 $arr[] = '<a href="'.site_url('call_plus/edit/'.$record->call_uuid).'" class="edit_call_plus_btn" title="Edit" ><i  class="bi bi-pencil-square ms-2"></i></a>';
 }
 else if (get_can_force_edit_call_plus_form($record)) {
	 $force_edit = VALUE_YES;
	  $arr[] = '<a href="'.site_url('call_plus/edit/'.$record->call_uuid.'/'.$force_edit).'" class="edit_call_plus_btn" title="Edit" ><i  class="bi bi-pencil-square ms-2"></i></a>';
 }
 if(get_can_view_call_plus_form($record)) {
	 $arr[] = '<a href="'.site_url('call_plus/edit/'.$record->call_uuid).'" ><i  class="bi bi-arrow-up-right-square"></i></a>';
 }
 if(get_can_delete_call_plus_form($record)) {
	 $arr[] = '<a href="#" title="Delete" class="delete_call_plus_btn" data-id="'.$record->id.'"><i  class="bi bi-trash ms-2 "></i></a>';
 }

 return @implode (" ", $arr);
}

?>

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Call Plus</h1>
	</div>

</div>

<?php if(get_is_admin() || get_is_manager()): ?>
<?=$filter_block?>
<?php endif; ?>


    <?php show_flash_message()?>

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
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col">

												  </th>
													<th scope="col">
 														<?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
 														<a href="<?= base_url('call_plus/index').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
 															<?=$link_obj->img?>
 															Date
 														</a>
 													</th>

													<th scope="col">
 														<?php $link_obj =get_link_obj($sort_col, $sort_order, "call_type_id");?>
 														<a href="<?= base_url('call_plus/index').'/sort_col/call_type_id/sort_order/'.$link_obj->next_order.'/'?>">
 															<?=$link_obj->img?>
 															Call Type
 														</a>
 													</th>

													<th scope="col">
 													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "call_id");?>
 													 <a href="<?= base_url('call_plus/index').'/sort_col/call_id/sort_order/'.$link_obj->next_order.'/'?>">
 														 <?=$link_obj->img?>
 														 Call ID
 													 </a>
 												 </th>



													<th scope="col">
 													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "agent_first_name");?>
 													 <a href="<?= base_url('call_plus/index').'/sort_col/agent_first_name/sort_order/'.$link_obj->next_order.'/'?>">
 														 <?=$link_obj->img?>
 														 Agent
 													 </a>
 												 </th>

													<th scope="col">
 													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
 													 <a href="<?= base_url('call_plus/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
 														 <?=$link_obj->img?>
 														 phone
 													 </a>
 												 </th>

												 <th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
													 <a href="<?= base_url('call_plus/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Company
													 </a>
												 </th>
												 <th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
													<a href="<?= base_url('call_plus/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Contact Name
													</a>
												</th>
												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "job_title");?>
												 <a href="<?= base_url('call_plus/index').'/sort_col/job_title/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 Job Title
												 </a>
											 </th>
												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												 <a href="<?= base_url('call_plus/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 Email
												 </a>
											 </th>

											 <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "is_new_customer");?>
												<a href="<?= base_url('call_plus/index').'/sort_col/is_new_customer/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													New Customer
												</a>
											 </th>

											<th scope="col">
											 <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_pending");?>
											 <a href="<?= base_url('call_plus/index').'/sort_col/is_pending/sort_order/'.$link_obj->next_order.'/'?>">
												 <?=$link_obj->img?>
												 Status
											 </a>
										  </th>
											<th scope="col">

											</th>

											<th scope="col">

										  </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>

													<tr>
														<td> <?=get_action_cell($record)?> </td>
														<td>
															<?=get_message_date_formatted_dmy_his(mysql_date_to_utc($record->created, '+0')) ?>
														</td>
														<td>
															<?php
																$cell_id_prefix = $record->id;
																$more = "<span style=\"cursor: pointer;\" class=\"span-as-hyperlink\" onclick='expand_call_summary(\"$cell_id_prefix\")'> <i class=\"bi bi-chevron-down\"></i></span>";
																$less = "<span style=\"cursor: pointer;\" class=\"span-as-hyperlink\" onclick='collapse_call_summary(\"$cell_id_prefix\")'> <i class=\"bi bi-chevron-up\"></i></span>";
															?>
															<mark><?=get_call_type_label($record->call_type_id)?></mark> <br>
															<div id="<?=$cell_id_prefix?>_brief_summary"><?=$record->call_summary ? get_truncated_text($record->call_summary, 60, $more): ''?> </div>
															<div style="display: none;" id="<?=$cell_id_prefix?>_full_summary"><?=$record->call_summary?> <?=$less?></div>

														</td>
														<td>
															<?=$record->call_id?>
														</td>
														<td>
															<?=ucwords_null($record->agent_first_name." ".$record->agent_last_name)?>
														</td>
														<td>
															<?=$record->phone?>
														</td>
														<td>
															<?=$record->company?>
														</td>
														<td>
															<?=ucwords_null($record->first_name. " ".$record->last_name)?>
														</td>
														<td>
															<?=$record->job_title?>
														</td>
														<td>
															<?=$record->email?>
														</td>

														<td>
															<?=$record->is_new_customer == VALUE_YES ? 'Yes' : 'No'?>
														</td>
														<td>
															<?=$record->is_pending == VALUE_YES ? 'Pending' : 'Submitted'?>
														</td>
														<td></td>

		                        <td>

																<?=get_action_cell($record)?>


		                        </td>
		                      </tr>
													<tr>
														<td colspan="1"> </td>
														<td colspan="2">
															<?=_get_styled('Caller Details', $record->caller_details_modified)?>

														</td>
														<td colspan="2">
															<?=_get_styled('Customer Details', $record->customer_details_modified)?>

														</td>
														<td colspan="2">
																<?=_get_styled('Fleet', $record->fleets_modified)?>

														</td>
														<td colspan="2">
															<?=_get_styled('Campaigns', $record->campaigns_confimed)?>

														</td>
														<td colspan="2">

															<?=_get_styled('Action Items', $record->action_items_completed)?>
														</td>
														<td colspan="2">
															<?=_get_styled('Vehicle Data', $record->reg_followup_done)?>

														</td>
														<td colspan="1"> </td>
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







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
