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
					<div class="ms-3">Individual Phone Stats</div>
				</h5>
				<?php if(empty($agent_phone_calls_stats_assoc)): ?>
					<div >
						<p class="card-text">No call records.</p>
					</div>
				<?php else:?>

				<table class="table table-borderless datatable table-striped">
					<thead>
						<tr>
							<th scope="col">Agent</th>
							<th scope="col"  class="text-center">Total Calls</th>
							<th scope="col"  class="text-center">Incoming</th>
							<th scope="col"  class="text-center">Outgoing</th>
							<th scope="col"  class="text-center">Average Duration</th>


						</tr>
					</thead>
					<tbody>

				<?php foreach ($agent_phone_calls_stats_assoc as $record): ?>

                <tr>
                  <td><?=ucwords_null($record->full_name)?></td>
									<td  class="text-center">
                    <?=$record->total_calls?>
                  </td>
                  <td  class="text-center">
                    <?=$record->incoming?>
                  </td>
                  <td  class="text-center">
                    <?=$record->outgoing?>
                  </td>

									<td  class="text-center">
										<?php $average_durn = $record->total_calls > 0 ? intval($record->total_duration/$record->total_calls) : 0; ?>
                    <?=get_hms_formatted($average_durn) ?>
                  </td>



                </tr>
				<?php endforeach; ?>
				<?php if(!empty($agent_phone_calls_stats_assoc)): ?>
					<tr class="fw-bold">
						<td>Total</td>
						<td  class="text-center">
							<?=$total_agent_phone_calls_stats->sum_total_calls?>
						</td>
						<td  class="text-center">
							<?=$total_agent_phone_calls_stats->sum_incoming?>
						</td>
						<td  class="text-center">
							<?=$total_agent_phone_calls_stats->sum_outgoing?>
						</td>

						<td  class="text-center">
							<?php $average_durn = $total_agent_phone_calls_stats->sum_total_calls > 0 ? intval($total_agent_phone_calls_stats->sum_total_duration/$total_agent_phone_calls_stats->sum_total_calls) : 0; ?>
							<?=get_hms_formatted($average_durn) ?>
						</td>



					</tr>
				<?php endif; ?>

           </tbody>
        </table>
				<?php endif;?>



	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
