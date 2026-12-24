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
						<span class="fw-bold">Fixably</span>
					</div>
					<div class="ms-3">Fixably</div>
				</h5>

				<?php if(empty($fixably_agent_stats_assoc)): ?>
          <div >
            <p class="card-text">No Fixably updates.</p>
          </div>
        <?php else:?>

				<table class="table table-borderless datatable table-striped">
					<thead>
						<tr>
							<th scope="col">Agent</th>
							<th scope="col"  class="text-center">New Orders Created</th>
							<th scope="col"  class="text-center">Emails Sent</th>
							<th scope="col"  class="text-center">SMS Sent</th>
							<?php /*
							<th scope="col">Orders Invoiced</th>
							*/ ?>


						</tr>
					</thead>
					<tbody>

				<?php foreach ($fixably_agent_stats_assoc as $record): ?>

                <tr>
                  <td><?=ucwords_null($record->full_name)?></td>
									<td  class="text-center">
                    <?=isset($record->order_count) ? $record->order_count : '0'?>
                  </td>
                  <td  class="text-center">
                    <?=isset($record->email_count) ? $record->email_count : '0'?>
                  </td>
                  <td  class="text-center">
                   <?=isset($record->sms_count) ? $record->sms_count : '0'?>
                  </td>
									<?php /*
									<td>
                    <?=isset($record->invoice_count) ? $record->invoice_count : '0'?>
                  </td> */ ?>



                </tr>
				<?php endforeach; ?>


								<?php if(!empty($fixably_agent_stats_assoc)): ?>
									<tr class="fw-bold">
										<td>Total</td>
										<td  class="text-center">
											<?=$total_fixably_agent_stats->sum_orders?>
										</td>
										<td  class="text-center">
											<?=$total_fixably_agent_stats->sum_email?>
										</td>
										<td  class="text-center">
											<?=$total_fixably_agent_stats->sum_sms?>
										</td>



									</tr>
								<?php endif; ?>





           </tbody>
        </table>

			<?php endif; ?>






	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
