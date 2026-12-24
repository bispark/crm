<?php
/*
 * Created on June 05, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<?php function _get_call_type_count($call_type_count_assoc, $call_type_id) {
 foreach ($call_type_count_assoc as $id_call_type=>$count) {
	 if($id_call_type == $call_type_id) {
		 return $count;
	 }
 }
 return 0;
}
?>

<div class="card info-card revenue-card shadow" >
		<div class="card-body">

				<h5 class="card-title d-flex align-items-center">

					<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
					<i class="bi bi-telephone-plus"></i>
					</div>
					<div class="ms-3">Call Plus - Call Types</div>
				</h5>

        <?php if(empty($call_plus_agent_call_type_stats_assoc)): ?>
          <div >
            <p class="card-text">No Call Plus call type updates.</p>
          </div>
        <?php else:?>

				<table class="table table-borderless datatable table-striped">
					<thead>
						<tr >
							<th scope="col">Agent</th>
							<th scope="col" class="text-center">Collection Repair</th>
							<th scope="col" class="text-center">Collection Warranty</th>
              <th scope="col" class="text-center">Customer Drop Off</th>
							<th scope="col" class="text-center">Enquiry 12V</th>
							<th scope="col" class="text-center">Enquiry 24V</th>
              <th scope="col" class="text-center">Call Backs</th>
							<th scope="col" class="text-center">Current Job</th>
              <th scope="col" class="text-center">Previous Job</th>
							<th scope="col" class="text-center">Missed Opportunity</th>
              <th scope="col" class="text-center">Chasing Credit</th>
              <th scope="col" class="text-center">Transfer</th>
							<th scope="col" class="text-center">Other</th>

						</tr>
					</thead>
					<tbody>
            <?php $total_callbacks_count = 0; ?>

				<?php foreach ($call_plus_agent_call_type_stats_assoc as $record): ?>
              <?php
                $total_callbacks_count += $record->callback_yes_count;
                ?>

                <tr>
                  <td><?=ucwords_null($record->full_name)?></td>
									<td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR)?>
                  </td>
                  <td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY)?>
                  </td>
                  <td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF)?>
                  </td  class="text-center">
                  <td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_ENQUIRY_12V)?>
                  </td>

									<td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_ENQUIRY_24V)?>
                  </td>
                  <td class="text-center">
                    <?=$record->callback_yes_count?>
                  </td>
									<td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_CURRENT_JOB)?>
                  </td>
                  <td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_PREVIOUS_JOB)?>
                  </td>
									<td class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY)?>
                  </td>
                  <td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_CHASING_CREDIT)?>
                  </td>
                  <td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_TRANSFER)?>
                  </td>
									<td  class="text-center">
                    <?=_get_call_type_count($record->call_type_stats, Call_plus_forms::CALL_TYPE_OTHER)?>
                  </td>



                </tr>
				<?php endforeach; ?>

        <?php if(!empty($total_call_type_count_assoc)): ?>
					<tr class="fw-bold">
						<td>Total</td>
						<td  class="text-center">
							<?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR] : 0 ?>
						</td>
						<td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY] : 0 ?>
						</td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF] : 0 ?>
						</td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_ENQUIRY_12V]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_ENQUIRY_12V] : 0 ?>
						</td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_ENQUIRY_24V]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_ENQUIRY_24V] : 0 ?>
						</td>
            <td  class="text-center">
              <?=$total_callbacks_count?>
            </td>

            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_CURRENT_JOB]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_CURRENT_JOB] : 0 ?>
						</td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_PREVIOUS_JOB]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_PREVIOUS_JOB] : 0 ?>
						</td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY] : 0 ?>
						</td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_CHASING_CREDIT]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_CHASING_CREDIT] : 0 ?>
						</td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_TRANSFER]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_TRANSFER] : 0 ?>
            </td>
            <td  class="text-center">
              <?= isset($total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_OTHER]) ? $total_call_type_count_assoc[Call_plus_forms::CALL_TYPE_OTHER] : 0 ?>
						</td>




					</tr>
				<?php endif; ?>



           </tbody>
        </table>
      <?php endif; ?>


	</div> <!--end of card body -->
</div><!-- End Revenue Card -->
