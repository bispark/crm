<div class="card info-card revenue-card shadow">


                <div class="card-body">
                  <div class=" d-flex align-items-center">
                    <h5 class="card-title text-nowrap" >Enquiries <span>| Incomplete</span></h5>

                    <h1 class="ms-5 "><?=$incomplete_enquiries_count > 0 ? $incomplete_enquiries_count : '' ?></h1>
                  </div>

                  <?php if (empty($incomplete_enquiries)): ?>
                    <p class="card-text">No records found. </p>
                  <?php else: ?>
                    <div  style="max-height:200px;  overflow-y: scroll">
                      <table class="table table-borderless datatable table-striped">
                        <thead>
                        </thead>
                        <tbody>
                          <?php foreach ($incomplete_enquiries as $record):?>

                          <tr>
                            <td><a href="<?=site_url("enquiry/list_id/".$record->id)?>" ><?=get_enquiry_number_formatted($record->id)?></a> </td>
                            <td><?=$record->contact_name ? ucwords_null($record->contact_name ) : ''?></td>
                            <td><?=$record->phone ? $record->phone : ''?></td>
                            <?php /* <td><?=$record->email ? $record->email : '' ?></td> */ ?>
                            <td>
                              <?= $record->api_ts > 0 ? utc_to_london_formatted_dmyhi($record->api_ts): utc_to_london_formatted_dmyhi(strtotime($record->created)) ?>
                            </td>
                            <td>
                              <?php if ($allow_edit): ?>
                                <a href="#" class="edit_enquiry_btn" title="Edit" data-id="<?=$record->id?>" ><i  class="bi bi-pencil-square"></i></a>
                              <?php endif; ?>
                            </td>


                          </tr>
                          <?php endforeach; ?>

                        </tbody>
                      </table>
                    </div>
                  <?php endif; ?>

                </div> <!--end of card body -->

</div>
