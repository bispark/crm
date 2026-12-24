<table class="table  datatable table-striped table-bordered" style="border: 1px solid grey;">
  <thead>
    <tr>

        <th scope="col" >
          <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_group_name");?>
          <a href="<?= base_url('admin/part_analysis_by_month/index/').$part_group_type_id.'/sort_col/part_group_name/sort_order/'.$link_obj->next_order.'/'?>">
            <?=$link_obj->img?>
            <?= get_part_group_type_label($part_group_type_id)?> Group
          </a>
        </th>
        <?php
        $year_week_dates_assoc = array_values(get_year_week_dates_assoc($filter_year, $current_month, 'd/m'));
        $n_weeks = count($year_week_dates_assoc);
        ?>
        <?php foreach ($month_names as $month_number=>$month_name): ?>

          <?php if(!$is_current_year_report ||  ($is_current_year_report && $month_number <= $current_month)): ?>

            <th scope="col" class="text-center">
              <?php if($is_current_year_report && $month_number == $current_month): ?>
                <?=$month_name?> - MTD
              <?php else:?>
                <?=$month_name?>
              <?php endif; ?>
            </th>
        <?php endif;?>


          <?php if($has_current_month_records && $month_number == $current_month) : ?>
            <th class="table-secondary text-center" scope="col">
            W1 <span class="text-muted">(<?=$year_week_dates_assoc[0]->start_date?> - <?=$year_week_dates_assoc[0]->end_date?>) </span>
            </th>
            <th class="table-secondary text-center" scope="col">
            W2 <span class="text-muted">(<?=$year_week_dates_assoc[1]->start_date?> - <?=$year_week_dates_assoc[1]->end_date?>) </span>
            </th>
            <th class="table-secondary text-center " scope="col">
            W3 <span class="text-muted">(<?=$year_week_dates_assoc[2]->start_date?> - <?=$year_week_dates_assoc[2]->end_date?>) </span>
            </th>
            <th class="table-secondary text-center" scope="col">
            W4 <span class="text-muted">(<?=$year_week_dates_assoc[3]->start_date?> - <?=$year_week_dates_assoc[3]->end_date?>) </span>
            </th>
            <?php if($n_weeks > 4): ?>
              <th class="table-secondary text-center" scope="col">
                W5 <span class="text-muted">(<?=$year_week_dates_assoc[4]->start_date?> - <?=$year_week_dates_assoc[4]->end_date?>) </span>
              </th>
            <?php endif;?>

            <?php break; ?>
          <?php endif; ?>



        <?php endforeach;?>
        <th scope="col" class="text-center">
          YTD
        </th>

    </tr>
  </thead>
  <tbody>

    <?php  foreach ($records as $record): $row_total = 0;?>
      <?php
       $group_name = !is_null($record->part_group_name) ? $record->part_group_name: '';
       if(!$group_name) {
         continue;
       }
       $arg = ($part_group_type_id == Part_groups:: TYPE_PRIMARY) ? "primary_group_name" : "secondary_group_name";
      ?>
      <tr>
        <td >
          <a href="<?=site_url("admin/part_analysis/list_part_analysis_parts/$arg/".safe_rawurlencode($group_name).'/'.Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE.'/'.$ts_from.'/'.$ts_to.'/'.safe_rawurlencode($filter_service_type))?>"><?=$group_name?></a>
        </td>
        <?php foreach ($month_names as $month_number=>$month_name): ?>
          <?php if(!$is_current_year_report ||  ($is_current_year_report && $month_number <= $current_month)): ?>
            <td class="text-center">
              <?php $cell_value = part_analysis_get_total_month_quantity($record, $month_number); ?>
            <?= $cell_value?>
            <?php  $row_total += $cell_value; ?>
           </td>
         <?php endif;?>

         <?php if($has_current_month_records && $month_number == $current_month) : ?>
           <?php $weekly_record = isset($part_group_name_weekly_records_assoc[$group_name]) ? $part_group_name_weekly_records_assoc[$group_name] : null; ?>
           <td class="table-secondary text-center">
            <?=$weekly_record ? part_analysis_get_total_week_quantity($weekly_record, 1) : 0?>
           </td>
            <td class="table-secondary text-center">
            <?=$weekly_record ? part_analysis_get_total_week_quantity($weekly_record,  2) : 0?>
           </td>
            <td class="table-secondary text-center">
            <?=$weekly_record ? part_analysis_get_total_week_quantity($weekly_record,  3) : 0?>
           </td>
           <td class="table-secondary text-center">
            <?=$weekly_record ? part_analysis_get_total_week_quantity($weekly_record,  4) : 0?>
           </td>
           <?php if($n_weeks > 4): ?>
             <td class="table-secondary text-center">
              <?=$weekly_record ? part_analysis_get_total_week_quantity($weekly_record,  5) : 0?>
             </td>
          <?php endif; ?>

           <?php break; ?>
          <?php endif; ?>

        <?php endforeach;?>
        <td class="text-center">
         <?=$row_total?>
        </td>


      </tr>
    <?php endforeach; ?>

  </tbody>
</table>
