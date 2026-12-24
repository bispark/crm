<div class="card info-card revenue-card shadow" >

  <div class="card-body"  >
    <div class=" d-flex align-items-center">
      <h5 class="card-title text-nowrap" >Phone Calls <span>| Last 5 Days</span></h5>

      <h1 class="ms-5 "><?=$call_logs_count > 0 ? $call_logs_count : '' ?></h1>
    </div>
    <?php if (empty($call_logs)): ?>
      <p class="card-text">No records found. </p>
    <?php else: ?>
      <div  style="max-height:450px;  overflow-y: scroll">
          <table class="table table-borderless datatable table-striped" >
            <thead>

            </thead>
            <tbody>
              <?php foreach ($call_logs as $record):?>
              <tr>
                <td><?= utc_to_london_formatted_dmy($record->api_ts) ?></td>
                <td><?=utc_to_london_formatted_hi($record->api_ts)?></td>
                <td >
                  <a  href="<?=site_url('customer/details/'.$record->customer_id)?>">
                  <?=ucwords_null($record->customer_company) ?>
                  </a>
                </td>
                <td><?=$record->contact_name?> <br>
                  <?=$record->summary?>
                  <?=$record->tags ? " - ".$record->tags : ''?>
                </td>

                <td>
                  <?php if($record->note_id && $allow_edit) :?>
                  <a href="#" class="edit_note_btn"   title="Edit" data-customer_id="<?=$record->customer_id?>"  data-note_id="<?=$record->note_id?>" ><i  class="bi bi-pencil-square"></i></a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>

            </tbody>
          </table>
      </div>
    <?php endif; ?>


  </div> <!--end of card body -->
</div>
