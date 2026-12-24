
<section class="section dashboard mt-4">

    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-12">
        <div class="row">
          <div class="col-12" >
            <div class="card recent-sales overflow-auto" >
              <?php if (empty($records)): ?>
                  <?php show_info("No line items found.") ?>
              <?php else: ?>

              <div class="card-body sortable searchable fixed-columns" >
                <div class="row">
                  <div class="col-6">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
                  </div>
                  <div class="col-6">
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("export/order_history/".$customer->id)?>" >Export</a>
										<?php endif; ?>
									</div>

                </div>


                <table class="table table-borderless datatable table-striped">
                  <thead>
                    <tr>

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "closed_ts");?>
                        <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Order Closed Date
                        </a>
                      </th>
                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                        <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Line Item Id
                        </a>
                      </th>
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Order Number
                          </a>
                        </th>
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Part Number
                          </a>
                        </th>




                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "description");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/description/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Description
                          </a>
                        </th>
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "service_type");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/service_type/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Service Type
                          </a>
                        </th>


<?php /*
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "vin");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/vin/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Chassis Number
                          </a>
                        </th>
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "vrm");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/vrm/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Reg Number
                          </a>
                        </th>

                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "make");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/make/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Make
                          </a>
                        </th>
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "model");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/model/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Model
                          </a>
                        </th>
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "year");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/order_history').'/sort_col/year/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Year
                          </a>
                        </th>
                        */ ?>
                      <th scope="col"> </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($records as $order_item):?>
                      <tr>
                        <td>
                          <?=$order_item->closed_ts > 0 ? utc_to_london_formatted_dmyhi($order_item->closed_ts): 'na'?>
                        </td>

                        <td>
                          <?=$order_item->id?>
                        </td>



                        <td>
                          <a target="_blank" href="<?=get_order_view_url().$order_item->order_id?>">
                          <?=$order_item->order_id?>
                          </a>

                        </td>

                        <td><?=$order_item->part_number ?>
                        </td>

                        <td><?=$order_item->description ?></td>
                        <td> <?=$order_item->service_type?></td>
                          <?php /*



                        <td><?=$order_item->vin ?></td>
                        <td><?=$order_item->vrm ?></td>

                        <td><?=$order_item->make ?></td>
                        <td><?=$order_item->model ?></td>
                        <td><?=$order_item->year ?></td>
                        */  ?>


                      </tr>
                    <?php endforeach; ?>

                  </tbody>
                </table>

              </div> <!-- end of card body -->

            <?php endif; ?>

            </div>
          </div><!-- End Recent Sales -->



        </div>
      </div><!-- End Left side columns -->


      </div>

  </section>
    <?php echo isset($pagination_block)? $pagination_block : ''?>
