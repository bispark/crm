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
						<i class="bi bi-card-image"></i>
					</div>
					<div class="ms-3">Proactive</div>
				</h5>

				<?php if(empty($proactive_agent_stats_assoc)): ?>
          <div >
            <p class="card-text">No records found.</p>
          </div>
        <?php else:?>

				<table class="table table-borderless datatable table-striped">
					<thead>
						<tr>
							<th scope="col">Agent</th>
							<th scope="col"  class="text-center">Catalogues Sent (Excluding Call Plus)</th>



						</tr>
					</thead>
					<tbody>

				<?php foreach ($proactive_agent_stats_assoc as $record): ?>

                <tr>
                  <td><?=ucwords_null($record->agent_first_name. " ".$record->agent_last_name)?></td>
									<td  class="text-center">
                    <?=isset($record->proactive_catalog_count) ? $record->proactive_catalog_count : '0'?>
                  </td>

                </tr>
				<?php endforeach; ?>
				<?php if(!empty($proactive_agent_stats_assoc)): ?>
					<tr class="fw-bold">
						<td>Total</td>
						<td  class="text-center">
							<?=array_sum(array_column($proactive_agent_stats_assoc, 'proactive_catalog_count'))?>
						</td>

					</tr>
				<?php endif; ?>

           </tbody>
        </table>

			<?php endif; ?>






	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
