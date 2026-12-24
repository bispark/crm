<table class="table  datatable table-striped table-bordered" style="border: 1px solid grey;">
  <thead>
    <tr>

        <th scope="col">
          <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_group_name");?>
          <a href="<?= base_url('admin/part_analysis_by_month/index/'.$part_group_type_id).'/sort_col/part_group_name/sort_order/'.$link_obj->next_order.'/'?>">
            <?=$link_obj->img?>
            <?= get_part_group_type_label($part_group_type_id)?> Group
          </a>
        </th>
          <?php
          //using array_values to ignore year_week numbers
          $year_week_dates_assoc = array_values(get_year_week_dates_assoc($filter_year, $filter_month, 'd/m'));
          $n_weeks = count($year_week_dates_assoc);
          ?>
        <th scope="col" class="text-center">
        W1 <span class="text-muted">(<?=$year_week_dates_assoc[0]->start_date?> - <?=$year_week_dates_assoc[0]->end_date?>) </span>
        </th>
        <th scope="col" class="text-center">
        W2 <span class="text-muted">(<?=$year_week_dates_assoc[1]->start_date?> - <?=$year_week_dates_assoc[1]->end_date?>) </span>
        </th>
        <th scope="col" class="text-center">
        W3 <span class="text-muted">(<?=$year_week_dates_assoc[2]->start_date?> - <?=$year_week_dates_assoc[2]->end_date?>) </span>
        </th>
        <th scope="col" class="text-center">
        W4 <span class="text-muted">(<?=$year_week_dates_assoc[3]->start_date?> - <?=$year_week_dates_assoc[3]->end_date?>) </span>
        </th>
        <?php if($n_weeks > 4): ?>
          <th scope="col" class="text-center">
          W5 <span class="text-muted">(<?=$year_week_dates_assoc[4]->start_date?> - <?=$year_week_dates_assoc[4]->end_date?>) </span>
          </th>
        <?php endif;?>

    </tr>
  </thead>
  <tbody>


    <?php foreach ($records as $record):?>
      <tr>
        <td >
          <?php
           $primary_group_name = !is_null($record->part_group_name) ? $record->part_group_name: 'None';
          ?>
          <a href="<?=site_url('admin/part_analysis/list_part_analysis_parts/primary_group_name/'.safe_rawurlencode($primary_group_name).'/'.Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE.'/'.$ts_from.'/'.$ts_to.'/'.safe_rawurlencode($filter_service_type))?>"><?=$primary_group_name?></a>
        </td>
        <td class="text-center">
         <?=part_analysis_get_total_week_quantity($record, 1)?>
        </td>
         <td class="text-center">
         <?=part_analysis_get_total_week_quantity($record, 2)?>
        </td>
         <td class="text-center">
         <?=part_analysis_get_total_week_quantity($record, 3)?>
        </td>
        <td class="text-center">
        <?=part_analysis_get_total_week_quantity($record, 4)?>
        </td>
        <?php if($n_weeks > 4): ?>
          <td class="text-center">
          <?=part_analysis_get_total_week_quantity($record, 5)?>
          </td>
       <?php endif;?>

      </tr>
    <?php  endforeach; ?>

  </tbody>
</table>
