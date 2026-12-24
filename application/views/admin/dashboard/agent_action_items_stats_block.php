<?php
/*
 * Created on June 05, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
						<i class="bi bi-telephone-plus"></i>
					</div>
					<div class="ms-3">Call Plus - Updates / Action Items</div>
				</h5>
				<?php if(empty($call_plus_agent_action_items_stats_assoc)): ?>
					<div >
						<p class="card-text">No Call Plus action item updates.</p>
					</div>
				<?php else:?>

				<table class="table table-borderless datatable table-striped">
					<thead>
						<tr >
							<th scope="col">Agent</th>
							<th scope="col" class="text-center">Caller Detail</th>
							<th scope="col" class="text-center">Fleet</th>
							<th scope="col" class="text-center">Campaign Reach</th>
							<th scope="col" class="text-center">Emails Sent</th>
							<th scope="col" class="text-center">SMS Sent</th>
							<th scope="col" class="text-center">Card Requests</th>


						</tr>
					</thead>
					<tbody>

				<?php foreach ($call_plus_agent_action_items_stats_assoc as $record): ?>

                <tr >
                  <td ><?=ucwords_null($record->full_name)?></td>
									<td class="text-center">
                    <?=isset($record->caller_detail_count) ? $record->caller_detail_count : '0'?>
                  </td>
                  <td class="text-center">
                    <?=isset($record->fleet_count) ? $record->fleet_count : '0'?>
                  </td>
                  <td class="text-center">
                   <?=isset($record->campaign_confirmed_count) ? $record->campaign_confirmed_count : '0'?>
                  </td>
									<td class="text-center">
                    <?=isset($record->email_count) ? $record->email_count : '0'?>
                  </td>
									<td class="text-center">
                    <?=isset($record->sms_count) ? $record->sms_count : '0'?>
                  </td>
									<td class="text-center">
                    <?=isset($record->catalog_request_count) ? $record->catalog_request_count : '0'?>
                  </td>



                </tr>
				<?php endforeach; ?>


				<?php if(!empty($call_plus_agent_action_items_stats_assoc)): ?>
					<tr class="fw-bold">
						<td>Total</td>
						<td  class="text-center">
							<?=$call_plus_agent_total_action_items_stats->caller_detail_count?>
						</td>
						<td  class="text-center">
							<?=$call_plus_agent_total_action_items_stats->fleet_count?>
						</td>
						<td  class="text-center">
							<?=$call_plus_agent_total_action_items_stats->campaign_confirmed_count?>
						</td>
						<td  class="text-center">
							<?=$call_plus_agent_total_action_items_stats->email_count?>
						</td>
						<td  class="text-center">
							<?=$call_plus_agent_total_action_items_stats->sms_count?>
						</td>
						<td  class="text-center">
							<?=$call_plus_agent_total_action_items_stats->catalog_request_count?>
						</td>




					</tr>
				<?php endif; ?>


           </tbody>
        </table>

			<?php endif;?>






	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
