
<section class="section dashboard mt-4">

    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-12">
        <div class="row">
          <div class="col-12" >
            <div class="card recent-sales overflow-auto" >
              <?php if (empty($records)): ?>
                  <?php show_info("No collections found.") ?>
              <?php else: ?>

              <div class="card-body sortable searchable fixed-columns" >
                <div class="row">
                  <div class="col-6">
                    <h5 class="card-title"><span>Showing  <?=$total_rows?> records</span></h5>
                  </div>
                  <div class="col-6">
										<?php if (get_is_admin()): ?>

										<?php endif; ?>
									</div>

                </div>


                <table class="table table-borderless datatable table-striped">
                  <thead>
                    <tr>

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
                        <a href="<?= base_url('customer/details/'.$customer->id.'/collections').'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Job Number
                        </a>
                      </th>
                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "orders.internal_reference");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/collections').'/sort_col/orders.internal_reference/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Internal Reference
                          </a>
                        </th>


                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "shipments.tracking_number");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/collections').'/sort_col/shipments.tracking_number/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Tracking Number
                          </a>
                        </th>

                        <th scope="col">UPS Label</th>



                        <th scope="col">
                          Repair Request Form Sent
                        </th>
                        <th scope="col">
                           Sent Date (Recent)
                        </th>

                        <th scope="col">
                          Email Opened
                        </th>




                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "t_c_accepted");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/collections').'/sort_col/t_c_accepted/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            T&C Accepted
                          </a>
                        </th>

                        <th scope="col">
                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_form_already_completed");?>
                          <a href="<?= base_url('customer/details/'.$customer->id.'/collections').'/sort_col/is_form_already_completed/sort_order/'.$link_obj->next_order.'/'?>">
                            <?=$link_obj->img?>
                            Selected Repair Request Form Already Completed
                          </a>
                        </th>

                        <th scope="col">Completed Repair Request Form</th>


                      <th scope="col"> </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($records as $record):?>
                      <tr>



                        <td>
                          <a target="_blank" href="<?=get_order_view_url().$record->order_id?>">
                          <?=$record->order_id?>
                          </a>
                        </td>

                        <td>
                          <?= $record->internal_reference?>
                          <?php /*
                          <?=utc_to_london_formatted_dmyhi(strtotime($record->created)) ?>
                          */ ?>
                        </td>




                        <td>
                          <?=$record->tracking_number ?>


                            <button type="button" data-order_id="<?=$record->order_id?>" class="btn btn-outline-primary edit_send_repair_request_btn">
                              <?php if($record->campaign_message_id ):?>
                                Resend UPS Label
                              <?php else:?>
                                Send UPS Label
                              <?php endif; ?>
                            </button>

                        </td>

                        <td>

                            <a  href="<?=site_url('repair_request/download_ups_label/'.$record->tracking_number)?>"  class="btn btn-outline-secondary">
                                <i class="bi bi-upc"></i>
                            </a>

                        </td>




                        <td>
                          <?=$record->request_form_sent?>
                            <?php /*
                          <?=$record->message_status_id  == MESSAGE_STATUS_SENT? 'Yes' : 'No' ?>
                          <?php if($record->message_status_id): ?>
                            <p>
                              <?= get_campaign_message_status_label($record->message_status_id) ?> <a href="<?=site_url('customer/details/'.$record->customer_id."/messages") ?>"> <i class="bi bi-arrow-up-right-square"> </i></a> <br>
                              <?=$record->message_error?>
                            </p>
                          <?php endif; ?>
                          */ ?>
                        </td>
                        <td>
                          <?=$record->latest_sent_ts > 0 ? utc_to_london_formatted_dmyhi(strtotime($record->latest_sent_ts)) : ''?>

                        </td>
                        <td><?=$record->total_open_count  > 0 ? 'Yes' : 'No' ?></td>
                        <td><?=$record->t_c_accepted == VALUE_YES? 'Yes' : 'No' ?></td>
                        <td><?=$record->is_form_already_completed == VALUE_YES? 'Yes' : 'No' ?></td>
                        <td>
                          <?php if($record->repair_request_status_id): ?>
                            <?php if ($record->repair_request_status_id != Repair_requests:: COMPLETED): ?>
                            <?= get_repair_request_status_label($record->repair_request_status_id) ?>
                          <?php else: ?>
                              <?php if($record->completed_form_uploaded == VALUE_YES): ?>
                                <a class="btn btn-outline-secondary" href="<?=site_url('repair_request/download_completed_form/'.$record->uid)?>">
                                  <i class="bi bi-file-pdf-fill"></i>
                                </a>
                              <?php endif; ?>

                            <?php endif; ?>
                          <?php endif;?>
                        </td>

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
