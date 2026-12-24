<?php if (empty($jobs_engineer_completed)): ?>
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
              <?php $link_obj =get_link_obj($sort_col_engineer_completed, $sort_order_engineer_completed, "full_name");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_engineer_completed/full_name/sort_order_engineer_completed/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                  Engineer
              </a>
            </th>



            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_engineer_completed, $sort_order_engineer_completed, "n_jobs");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_engineer_completed/n_jobs/sort_order_engineer_completed/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                  Jobs Completed
              </a>
            </th>



            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_engineer_completed, $sort_order_engineer_completed, "productive_time");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_engineer_completed/productive_time/sort_order_engineer_completed/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Productive Time
              </a>
            </th>


            <th scope="col">
              Products
            </th>




          </tr>

        </thead>
        <tbody>
          <?php foreach ($jobs_engineer_completed as $record):?>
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

            <td><?=$record->productive_time?></td>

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


          </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
  </div>
<?php endif; ?>
