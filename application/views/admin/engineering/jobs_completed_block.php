<?php if (empty($jobs_completed)): ?>
  <p class="card-text">No records found. </p>
<?php else: ?>
  <div  style="max-height:100%;  overflow-y: scroll" >
      <table class="table table-borderless datatable table-striped" >
        <thead>
          <tr>
            <?php /*
            <th scope="col"> </th>
            */ ?>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_complete, $sort_order_complete, "full_name");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_complete/full_name/sort_order_complete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                  Engineer
              </a>
            </th>



            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_complete, $sort_order_complete, "n_jobs");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_complete/n_jobs/sort_order_complete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                  Jobs Completed
              </a>
            </th>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_complete, $sort_order_complete, "available_time");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_complete/available_time/sort_order_complete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                  Engineering Time Available
              </a>
            </th>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_complete, $sort_order_complete, "productive_time");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_complete/productive_time/sort_order_complete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Productive Time
              </a>
            </th>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_complete, $sort_order_complete, "warranty_score");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_complete/warranty_score/sort_order_complete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Warranty Score
              </a>
            </th>
            <th scope="col">
              Products
            </th>


            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_complete, $sort_order_complete, "overall_score");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_complete/overall_score/sort_order_complete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Overall Score
              </a>
            </th>

          </tr>

        </thead>
        <tbody>
          <?php foreach ($jobs_completed as $record):?>
          <tr>


            <td>
              <?php if($record->engineer_id > 0): ?>
                <a href="<?=site_url('admin/engineering/engineer_stats/'.$record->engineer_id.'/'.strtotime($dashboard_date_to)) ?>"><?=ucwords_null($record->full_name)?></a>
              <?php else: ?>
                <?=ucwords_null($record->full_name)?>
              <?php endif; ?>
            </td>

            <td>
              <?=$record->n_jobs?>
              <hr>
              <?php foreach ($record->engineer_order_ids as $order_id): ?>
                <a target="_blank" href="<?=get_order_view_url().$order_id?>"><?=$order_id?></a>
              <?php endforeach; ?>

            </td>
            <td><?=$record->available_time?>

              <a href="#" class="edit_availability_btn" title="Edit" data-default_date_ts=<?=strtotime($dashboard_date_to) ?> data-id="<?=get_availability_id($record->engineer_id, $dashboard_date_to)?>" data-user_id="<?=$record->engineer_id?>" ><i  class="bi bi-pencil-square ms-2"></i> </a>


            </td>
            <td><?=$record->productive_time?></td>
            <td><?=$record->warranty_score?></td>
            <td><?php foreach ($record->order_id_item_assoc as $order_id =>$items): ?>

                <?php foreach ($items as $item): ?>
                  <?php
                  if( get_exclude_this_item($item)) {
                    continue;
                  }

                  
                  ?>
                  <?= $item->part_number.' ('.$item->quantity.')' ?> ~ <a target="_blank" href="<?=get_order_view_url().$order_id?>"><?=$order_id?></a><br>
                  <span class="text-muted"><?=$item->name?> </span> <br>
                <?php endforeach; ?>

              <?php endforeach; ?>
            </td>

            <td><?=$record->overall_score?></td>
          </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
  </div>
<?php endif; ?>
