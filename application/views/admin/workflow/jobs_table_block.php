
  <?php $my_user_id = ($crm_engineer_id != 'none') ? $crm_engineer_id : get_user_id(); ?>
  <div style="max-height:100%;  overflow-y: scroll">

      <table class="table table-borderless datatable table-striped" >
        <thead>
          <tr>
            <th scope="col">
            </th>
            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
              <a href="<?= base_url('admin/workflow/index/'.$job_location_arg.'/'.$crm_engineer_id).'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Job Number
              </a>
            </th>

            <th scope="col">
              Products
            </th>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col, $sort_order, "inside_ts");?>
              <a href="<?= base_url('admin/workflow/index/'.$job_location_arg.'/'.$crm_engineer_id).'/sort_col/inside_ts/sort_order/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Date / Time Received
              </a>
            </th>
            <th scope="col">
              Repair / Warranty
            </th>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
              <a href="<?= base_url('admin/workflow/index/'.$job_location_arg.'/'.$crm_engineer_id).'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Engineer Assigned
              </a>
            </th>

            <th scope="col">

              <?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_fixably_note_ts");?>
              <a href="<?= base_url('admin/workflow/index/'.$job_location_arg.'/'.$crm_engineer_id).'/sort_col/latest_fixably_note_ts/sort_order/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Last Note Date / Time
              </a>
            </th>

            <th scope="col">

              Note
            </th>

            <th scope="col" class="text-center">
              Diagnosis Note
            </th>


          <th scope="col">
            <?php $link_obj =get_link_obj($sort_col, $sort_order, "status_name");?>
            <a href="<?= base_url('admin/workflow/index/'.$job_location_arg.'/'.$crm_engineer_id).'/sort_col/status_name/sort_order/'.$link_obj->next_order.'/'?>">
              <?=$link_obj->img?>
              Status
            </a>
          </th>



            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col, $sort_order, "inside_ts");?>
              <a href="<?= base_url('admin/workflow/index/'.$job_location_arg.'/'.$crm_engineer_id).'/sort_col/inside_ts/sort_order/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Time Elapsed Since Arrival
              </a>
            </th>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col, $sort_order, "priority_score");?>
              <a href="<?= base_url('admin/workflow/index/'.$job_location_arg.'/'.$crm_engineer_id).'/sort_col/priority_score/sort_order/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Score
              </a>
            </th>

          </tr>

        </thead>
        <tbody>
          <?php foreach ($records as $record):?>
          <?php

              if($is_upstairs_or_downstairs) {

                if (isset($block_name) && $block_name == 'top') {
                 //if(get_is_engineer() || get_is_senior_engineer() || ($crm_engineer_id != 'none') ) {
                 if(!$view_complete_dashboard) {
                   //show only in progress jobs
                   if(!engineering_get_is_inprogress_status($record->status_name)) {
                      continue;
                   }

                 }
                 else {
                   //show only unassigned jobs
                   if($record->engineer_id || $record->engineer2_id) {
                     continue;
                   }

                 }
                }

                if (isset($block_name) && $block_name == 'bottom') {
                  //if(get_is_engineer() ||  get_is_senior_engineer() || ($crm_engineer_id != 'none')) {
                  if( !$view_complete_dashboard) {
                    //show only other status (no in progress) jobs
                    if(engineering_get_is_inprogress_status($record->status_name)) {
                       continue;
                    }
                  }
                  else {
                    //show only assigned jobs
                    if(!$record->engineer_id && !$record->engineer2_id) {
                      continue;
                    }

                  }

                }

              }
            ?>


            <?php $text_clr = get_job_delay_color($record->inside_ts);

            $text_clr_in_spares_shipment = $text_clr;

            if($record->is_awaiting_parts) {
                $text_clr_in_spares_shipment = $record->in_spares_shipment ? "green" : 'red';
            }
            $bg_clr = "";
            if($record->has_priority_part) {
              $bg_clr = "LightBlue";
            }


            ?>
          <tr>
            <td>
              <button class="btn refresh-order" data-order_id="<?=$record->id?>" > <i class="bi bi-arrow-counterclockwise"></i></button>
            </td>

            <td style="background:<?=$bg_clr?>;">
              <a target="_blank" href="<?=get_order_view_url().$record->id?>">
              <?=$record->id?>
              </a>
              <?php /*strtolower($record->status_name)== "in progress" */ ?>
              <?php if(!$is_upstairs_or_downstairs && engineering_get_is_inprogress_status($record->status_name) ): ?>
                <?php $disabled = (get_allow_goods_inward() == VALUE_YES) ? '': 'disabled'; ?>

                  <?php /*if(get_is_non_engineer() && ($crm_engineer_id == 'none')):*/
                   if($view_complete_dashboard):
                   ?>
                    <form>
                      <div class="row mb-3">
                          <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
                             <input <?=$disabled?> onclick="assign_job_location( <?=$record->id?>, <?=Orders::JOB_LOCATION_NONE?>)" type="radio" class="btn-check" name="job_location"  value="<?=Orders::JOB_LOCATION_NONE?>" id="location_none-<?=$record->id?>" autocomplete="off" <?= ($record->job_location == Orders::JOB_LOCATION_NONE)?  'checked' : ''?>>
                            <label class="btn btn-outline-primary" for="location_none-<?=$record->id?>"><i class="bi bi-circle"></i></label>

                              <input <?=$disabled?> onclick="assign_job_location( <?=$record->id?>, <?=Orders::JOB_LOCATION_UPSTAIRS?>)" type="radio" class="btn-check" name="job_location" value="<?=Orders::JOB_LOCATION_UPSTAIRS?>" id="location_upstairs-<?=$record->id?>" autocomplete="off" <?= ($record->job_location == Orders::JOB_LOCATION_UPSTAIRS) ?  'checked' : ''?>>
                              <label class="btn btn-outline-primary" for="location_upstairs-<?=$record->id?>"><i class="bi bi-arrow-up-right"></i></label>

                              <input <?=$disabled?> onclick="assign_job_location( <?=$record->id?>, <?=Orders::JOB_LOCATION_DOWNSTAIRS?>)" type="radio" class="btn-check" name="job_location"  value="<?=Orders::JOB_LOCATION_DOWNSTAIRS?>" id="location_downstairs-<?=$record->id?>" autocomplete="off" <?= ($record->job_location == Orders::JOB_LOCATION_DOWNSTAIRS) ?  'checked' : ''?>>
                              <label class="btn btn-outline-primary" for="location_downstairs-<?=$record->id?>"><i class="bi bi-arrow-down-right"></i></label>
                          </div>
                     </div>
                  </form>
                <?php endif; ?> <!-- end of non-engineer nav -->

            <?php endif; ?>

            </td>

            <td  style="color:<?=$text_clr?>; background:<?=$bg_clr?>;">
              <?php if(!empty($record->parts)): ?>
                <?=implode("<br>", $record->parts) ?>
              <?php endif;?>
              </td>

            <td style="background:<?=$bg_clr?>; color:<?=$text_clr?>;"><?=$record->inside_ts > 0? utc_to_london_formatted_dmyhi($record->inside_ts): ''?></td>
            <td style="background:<?=$bg_clr?>; color:<?=$text_clr?>;"><?= $record->warranty_reference_1 == 0  &&  $record->warranty_reference_2 == 0 ? 'Repair' : 'Warranty'?></td>

            <td style="background:<?=$bg_clr?>;">
              <?php
              $can_show_engineer_stats_page = false;
              $can_show_engineer2_stats_page = false;
              //if( (get_is_non_engineer() || get_is_senior_engineer()) && ($crm_engineer_id == 'none')) {
              if($view_complete_dashboard) {
                $can_show_engineer_stats_page = true;
                $can_show_engineer2_stats_page = true;
              }
              //if(get_is_engineer() || get_is_senior_engineer() || ($crm_engineer_id != 'none')) {
              if(!$view_complete_dashboard) {
                if($my_user_id == $record->engineer_id) {
                  $can_show_engineer_stats_page = true;
                }
                if($my_user_id == $record->engineer2_id) {
                  $can_show_engineer2_stats_page = true;
                }
              }
              ?>

              <?php if($can_show_engineer_stats_page): ?>
                <a href="<?=site_url('admin/engineering/engineer_stats/'.$record->engineer_id) ?>"><?=ucwords_null($record->first_name. " ".$record->last_name)?></a>
              <?php else:?>
                <?=ucwords_null($record->first_name. " ".$record->last_name)?>
              <?php endif;?>



                <?php if ($record->engineer_id && $record->engineer_is_working): ?>
                  <!-- <span>*</span> -->
                  <div class="spinner-border text-success crm-tiny-loader"  role="status"></div>
                  <?php if($my_user_id == $record->engineer_id): ?>

                    <button type="button" class="btn btn-danger pause_resume_btn"  data-order_id = "<?=$record->id?>"  data-action_name= "pause_engineer">
                      <i class="bi-pause-fill "></i>
                    </button>
                  <?php endif; ?>
                <?php endif; ?>

                <?php if( ($my_user_id == $record->engineer_id) && engineering_get_is_inprogress_status($record->status_name) && !$record->engineer_is_working): ?>
                  <button type="button" class="btn btn-primary pause_resume_btn"  data-order_id = "<?=$record->id?>"  data-action_name= "resume_engineer">
                    <i class="bi-play-fill " ></i>
                  </button>
                <?php endif; ?>

                <?php if ( $record->engineer_on_job_duration > 0): ?>
                    <div>
                      <span class="badge bg-light text-secondary border border-secondary ">
                        <i class="bi bi-clock"></i>
                        <?=seconds_to_days_hours_minutes_label($record->engineer_on_job_duration)?>
                      </span>
                   </div>
                <?php endif;?>


                <?php /*
                <?php if ($record->engineer_id && ($record->engineer_paused_since > 0 || $record->engineer_working_since > 0)): ?>
                    <div>
                      <span class="badge bg-light text-secondary border border-secondary ">

                        <?php if($record->engineer_paused_since > 0): ?>
                          <i class="bi bi-clock" style="color:red;"></i>
                          <?=seconds_to_days_hours_minutes_label($record->engineer_paused_since)?>
                        <?php endif; ?>
                        <?php if($record->engineer_working_since > 0): ?>
                          <i class="bi bi-clock" style="color:green;"></i>
                          <?=seconds_to_days_hours_minutes_label($record->engineer_working_since)?>
                        <?php endif; ?>
                      </span>
                   </div>
                <?php endif;?>
                */ ?>

                <?php if($record->engineer2_id): ?>
                  |
                  <?php if($can_show_engineer2_stats_page): ?>
                    <a href="<?=site_url('admin/engineering/engineer_stats/'.$record->engineer2_id) ?>"><?=ucwords_null($record->engineer2_full_name)?></a>
                  <?php else: ?>
                    <?=ucwords_null($record->engineer2_full_name)?>
                  <?php endif;?>
                  <?php if ($record->engineer2_is_working): ?>
                  <!--  <span>*</span> -->
                    <div class="spinner-border text-success crm-tiny-loader " role="status"></div>
                    <?php if($my_user_id == $record->engineer2_id): ?>
                      <button type="button" class="btn btn-danger pause_resume_btn"  data-order_id = "<?=$record->id?>"  data-action_name= "pause_engineer2">
                        <i class="bi-pause-fill "></i>
                      </button>
                    <?php endif; ?>
                  <?php endif;?>
                  <?php if( ($my_user_id == $record->engineer2_id) && engineering_get_is_inprogress_status($record->status_name) && !$record->engineer2_is_working): ?>
                    <button type="button" class="btn btn-primary pause_resume_btn"  data-order_id = "<?=$record->id?>"  data-action_name= "resume_engineer2">
                      <i class="bi-play-fill " ></i>
                    </button>
                  <?php endif; ?>

                  <?php if($record->engineer2_on_job_duration > 0): ?>
                    <div>
                      <span class="badge bg-light text-secondary border border-secondary ">
                      <i class="bi bi-clock"></i>
                      <?=seconds_to_days_hours_minutes_label($record->engineer2_on_job_duration)?>
                    </span>
                  </div>
                  <?php endif; ?>

                  <?php /*


                  <?php if($record->engineer2_id ): ?>
                    <div>
                      <span class="badge bg-light text-secondary border border-secondary ">

                      <?php if($record->engineer2_paused_since > 0): ?>
                        <i class="bi bi-clock" style="color:red;"></i>
                        <?=seconds_to_days_hours_minutes_label($record->engineer2_paused_since)?>
                      <?php endif; ?>
                      <?php if($record->engineer2_working_since > 0): ?>
                        <i class="bi bi-clock" style="color:green;"></i>
                        <?=seconds_to_days_hours_minutes_label($record->engineer2_working_since)?>
                      <?php endif; ?>
                    </span>
                  </div>
                  <?php endif; ?>

                  */ ?>

                <?php endif;?>


            </td>





            <td style="background:<?=$bg_clr?>; color:<?=$text_clr?>;"><?= $record->latest_fixably_note_ts > 0 ? utc_to_london_formatted_dmyhi(intval($record->latest_fixably_note_ts)): ''?></td>

            <td style="background:<?=$bg_clr?>;">

              <?php $cnt = 0; foreach ($record->notes as $note): ?>
                <?php
                  $is_expanded_note = workflow_get_is_expanded_note_id($note->id);
                  $more = "<span style=\"cursor: pointer;\" class=\"span-as-hyperlink\" onclick='expand_note_text(\"$note->id\")'> <i class=\"bi bi-chevron-down\"></i></span>";
                  $less = "<span style=\"cursor: pointer;\" class=\"span-as-hyperlink\" onclick='collapse_note_text(\"$note->id\")'> <i class=\"bi bi-chevron-up\"></i></span>";
                 ?>
                <div style="display: <?=$is_expanded_note ? 'none' : 'block'?>;" id="<?=$note->id?>_brief_text"><?=$note->text? get_note_team_prefix($note->team_id, $note->created_by_user_id).get_truncated_text_without_wordwrap($note->text, 80, $more): ''?> </div>
                <div style="display: <?=$is_expanded_note ? 'block' : 'none'?>;" id="<?=$note->id?>_full_text"><?=get_note_team_prefix($note->team_id, $note->created_by_user_id).$note->text?> <?=$less?></div>
                <?php if($cnt < count($record->notes) - 1): ?>
                  <hr/>
                <?php endif; ?>
              <?php $cnt++; endforeach; ?>
            </td>

            <td class="text-center" style="background:<?=$bg_clr?>; color:<?=$text_clr_in_spares_shipment?>; "><?=$record->diagnosis_note_count > 0 ? '<i class="bi bi-check fs-2"></i>' : ''?></td>

            <?php /*
            <?php if(!$is_upstairs_or_downstairs): ?>

                <td style="background:<?=$bg_clr?>; color:<?=$text_clr_in_spares_shipment?>; "><?=$record->status_name?></td>
            <?php endif; ?>
            */ ?>

            <td style="background:<?=$bg_clr?>; color:<?=$text_clr_in_spares_shipment?>; "><?=$record->status_name?></td>



            <td style="background:<?=$bg_clr?>; color:<?=$text_clr?>;">
<?=date('Y-m-d H:i A', $record->inside_ts)?>
              	<?=get_time_elapsed_dh($record->inside_ts, time() - 24*60*60)?>
            </td>
            <td style="background:<?=$bg_clr?>; color:<?=$text_clr?>;">

              	<?=number_format($record->priority_score, 2)?>
            </td>
          </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
    </div>
