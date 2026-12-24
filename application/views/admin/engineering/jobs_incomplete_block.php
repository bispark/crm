<?php if (empty($jobs_incomplete)): ?>
  <p class="card-text">No records found. </p>
<?php else: ?>
  <?php /* if (get_is_admin()): ?>
    <a  class="export-link"  href="<?=site_url("admin/engineering/export_jobs_incomplete")?>" >Export</a>
  <?php  endif; */ ?>
  <div  style="max-height:100%;  overflow-y: scroll">
      <table class="table table-borderless datatable table-striped" >
        <thead>
          <tr>
            <th scope="col">
            </th>

            <?php /*
            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_incomplete, $sort_order_incomplete, "customer_first_name");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_incomplete/customer_first_name/sort_order_incomplete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Customer Name
              </a>
            </th>
            */ ?>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_incomplete, $sort_order_incomplete, "company");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_incomplete/company/sort_order_incomplete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Company
              </a>
            </th>


            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_incomplete, $sort_order_incomplete, "id");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_incomplete/id/sort_order_incomplete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Job Number
              </a>
            </th>

            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_incomplete, $sort_order_incomplete, "inside_ts");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_incomplete/inside_ts/sort_order_incomplete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Date / Time Received
              </a>
            </th>


            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_incomplete, $sort_order_incomplete, "status_name");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_incomplete/status_name/sort_order_incomplete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Status
              </a>
            </th>

            <th scope="col">
              Products
            </th>



            <th scope="col">
              <?php $link_obj =get_link_obj($sort_col_incomplete, $sort_order_incomplete, "engineer_first_name");?>
              <a href="<?= base_url('admin/engineering/jobs').'/sort_col_incomplete/engineer_first_name/sort_order_incomplete/'.$link_obj->next_order.'/'?>">
                <?=$link_obj->img?>
                Engineer Assigned
              </a>
            </th>


          </tr>

        </thead>
        <tbody>
          <?php foreach ($jobs_incomplete as $order):?>
              <?php $text_clr = get_job_delay_color($order->inside_ts);
              $text_clr_in_spares_shipment = $order->in_spares_shipment ? "green" : 'red';
              ?>


          <tr>
            <td>
              <button class="btn refresh-order" data-order_id="<?=$order->id?>" > <i class="bi bi-arrow-counterclockwise"></i></button>
            </td>

            <td>
              <?php if($order->company): ?>

              <a  href="<?=site_url('customer/details/'.$order->customer_id)?>"><?=ucwords_null($order->company)?> </a>
            <?php endif; ?>

            </td>

            <td>
              <a target="_blank" href="<?=get_order_view_url().$order->id?>">
              <?=$order->id?>

              </a>

            </td>
            <td  style="color:<?=$text_clr?>; "><?=$order->inside_ts > 0 ? utc_to_london_formatted_dmyhi($order->inside_ts): ''?></td>
            <td style="color:<?=$text_clr_in_spares_shipment?>; "><?=$order->status_name?></td>

            <td style="color:<?=$text_clr?>; "><?php foreach ($order->items as $item): ?>

            
              <?= $item->part_number.' ('.$item->total_quantity.')' ?><br>
              <span class="text-muted"><?=$item->name?> </span><br>
              <?php endforeach; ?>
            </td>

            <td style="color:<?=$text_clr?>; "> <?=ucwords_null($order->engineer_first_name. " ".$order->engineer_last_name)?>
            <?php if($order->engineer2_id): ?>
              <?php if ($order->engineer_is_working): ?>
                  <div class="spinner-border text-success crm-tiny-loader"  role="status"></div>
              <?php endif; ?>
              | <?=ucwords_null($order->engineer2_full_name)?>
              <?php if ($order->engineer2_is_working): ?>
                  <div class="spinner-border text-success crm-tiny-loader"  role="status"></div>
              <?php endif;?>

            <?php endif; ?>
            </td>

          </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
  </div>
<?php endif; ?>
