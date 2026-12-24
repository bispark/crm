

<div class="card info-card revenue-card shadow">



            <div class="card-body" >
              <div class=" d-flex justify-content-between align-items-center">
                <h5 class="card-title">Jobs Open </h5>
                  <div class="col-6 col-sm-3 ">
                    <form action="<?=site_url('admin/workflow/jobs_open')?>"  novalidate method="post" accept-charset="utf-8">
                      <input type="hidden" name="form_name" value="technician_filter_form" />

                    <select onchange = "this.form.submit();" name="filter_technician_id" id= "filter_technician_id"  class="form-select" aria-label="" >
                      <option  value="" <?=!$filter_technician_id? "selected" : ""?>>All Technicians </option>
                     <?php foreach ($technician_assoc as $technician_id=>$technician_name): ?>
                       <option  value="<?=$technician_id?>" <?=$filter_technician_id == $technician_id ? "selected" : ""?>><?=$technician_name?> </option>
                     <?php endforeach; ?>

                    </select>
                  </form>
                </div>

                <div class="col-6 col-sm-3 ">
                  <form action="<?=site_url('admin/workflow/jobs_open')?>"  novalidate method="post" accept-charset="utf-8">
                    <input type="hidden" name="form_name" value="status_filter_form" />

                  <select onchange = "this.form.submit();" name="filter_job_status" id= "filter_job_status"  class="form-select" aria-label="" >
                    <option  value="" <?=!$filter_job_status? "selected" : ""?>>All Statuses</option>
                   <?php foreach ($status_names as $status): ?>
                     <option  value="<?=$status?>" <?=$filter_job_status == $status ? "selected" : ""?>><?=$status?> </option>
                   <?php endforeach; ?>

                  </select>
                </form>
              </div>

              </div>
              <?php if (empty($records)): ?>
                <p class="card-text">No records found. </p>
              <?php else: ?>

                <div class="row">
                  <div class="col-sm-12 col-md-3">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
                  </div>

                  <div class="col-sm-12 col-md-9">
                      <button class="btn btn-outline-primary refresh-all-open-jobs mt-2"  data-order_id="" > Refresh All Open Jobs</button>
                  </div>


                </div>
                <div style="max-height:100%;  overflow-y: scroll">

                    <table class="table table-borderless datatable table-striped" >
                      <thead>
                        <tr>
                          <th scope="col">
                          </th>
                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                            <a href="<?= base_url('admin/workflow/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Job Number
                            </a>
                          </th>

                          <th scope="col">
                            Products
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "inside_ts");?>
                            <a href="<?= base_url('admin/workflow/index').'/sort_col/inside_ts/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Date / Time Received
                            </a>
                          </th>
                          <th scope="col">
                            Repair / Warranty
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
                            <a href="<?= base_url('admin/workflow/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Engineer Assigned
                            </a>
                          </th>

                          <th scope="col">

                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_fixably_note_ts");?>
                            <a href="<?= base_url('admin/workflow/index').'/sort_col/latest_fixably_note_ts/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Last Note Date / Time
                            </a>
                          </th>

                          <th scope="col">

                            Note
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "status_name");?>
                            <a href="<?= base_url('admin/workflow/index').'/sort_col/status_name/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Status
                            </a>
                          </th>



                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "inside_ts");?>
                            <a href="<?= base_url('admin/workflow/index').'/sort_col/inside_ts/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Time Elapsed Since Arrival
                            </a>
                          </th>

                        </tr>

                      </thead>
                      <tbody>
                        <?php foreach ($records as $record):?>
                          <?php $text_clr = get_job_delay_color($record->inside_ts);

                          $text_clr_in_spares_shipment = $text_clr;

                          if($record->is_awaiting_parts) {
                              $text_clr_in_spares_shipment = $record->in_spares_shipment ? "green" : 'red';
                          }


                          ?>
                        <tr>
                          <td>
                            <button class="btn refresh-order" data-order_id="<?=$record->id?>" > <i class="bi bi-arrow-counterclockwise"></i></button>
                          </td>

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





                          <td style="color:<?=$text_clr?>;"><?= $record->latest_fixably_note_ts > 0 ? utc_to_london_formatted_dmyhi(intval($record->latest_fixably_note_ts)): ''?></td>

                          <td>

                            <?php $cnt = 0; foreach ($record->notes as $note): ?>
                              <?php
                                $is_expanded_note = workflow_get_is_expanded_note_id($note->id);
                                $more = "<span style=\"cursor: pointer;\" class=\"span-as-hyperlink\" onclick='expand_note_text(\"$note->id\")'> <i class=\"bi bi-chevron-down\"></i></span>";
                                $less = "<span style=\"cursor: pointer;\" class=\"span-as-hyperlink\" onclick='collapse_note_text(\"$note->id\")'> <i class=\"bi bi-chevron-up\"></i></span>";
                               ?>
                              <div style="display: <?=$is_expanded_note ? 'none' : 'block'?>;" id="<?=$note->id?>_brief_text"><?=$note->text? get_truncated_text_without_wordwrap($note->text, 80, $more): ''?> </div>
                              <div style="display: <?=$is_expanded_note ? 'block' : 'none'?>;" id="<?=$note->id?>_full_text"><?=$note->text?> <?=$less?></div>
                              <?php if($cnt < count($record->notes) - 1): ?>
                                <hr/>
                              <?php endif; ?>
                            <?php $cnt++; endforeach; ?>
                          </td>

                            <td style="color:<?=$text_clr_in_spares_shipment?>; "><?=$record->status_name?></td>


                          <td style="color:<?=$text_clr?>;">
                            <?= $record->inside_ts > 0 ? seconds_to_days_hours_label(time() - $record->inside_ts) : '' ?>

                          </td>
                        </tr>
                        <?php endforeach; ?>

                      </tbody>
                    </table>
                  </div>
                    <?php endif; ?>

                </div> <!--end of card body -->



          </div> <!--end of card -->
          <?php if (!empty($records)): ?>
          	<?php echo isset($pagination_block)? $pagination_block : ''?>
          <?php endif; ?>


          <script>


          setInterval(function(){
            if(!window.dlg_open) {

              window.location.reload(1);

            }
          }, 30000);



          </script>
