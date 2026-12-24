<?php if (!empty($jobs_open_records)): ?>
<div class="card border " >
          <div class="card-header">Jobs Open</div>
          <div class="card-body table-responsive">
            <?php /* <h5 class="card-title">Card with header and footer</h5> */ ?>
            <table class="table table-borderless datatable">
              <thead>
                <tr>

                  <th scope="col">Job Number </th>

                  <th scope="col">Products </th>
                  <th scope="col">Date / Time Received </th>
                  <th scope="col">Repair / Warranty </th>
                  <th scope="col">Engineer Assigned </th>
                  <th scope="col">Last Note Date / Time </th>
                  <th scope="col">Status </th>
                  <th scope="col">Time Elapsed Since Arrival </th>

                </tr>
              </thead>
              <tbody>
                <?php foreach ($jobs_open_records as $record):?>
                  <?php $text_clr = get_job_delay_color($record->inside_ts); ?>
                <tr>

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
                    <?php /*
                    <?=ucwords_null($record->first_name. " ".$record->last_name)?>
                    */ ?>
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





                  <td style="color:<?=$text_clr?>;"><?= $record->latest_fixably_note_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_fixably_note_ts): ''?></td>
                  <td style="color:<?=$text_clr?>;"><?=$record->status_name?></td>


                  <td style="color:<?=$text_clr?>;">
                    <?= $record->inside_ts > 0 ? seconds_to_days_hours_label(time() - $record->inside_ts) : '' ?>

                  </td>
                </tr>
                <?php endforeach; ?>


              </tbody>
            </table>
        </div>
</div>
<?php endif; ?>
