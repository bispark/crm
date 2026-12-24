<div class="card info-card revenue-card shadow">


                <div class="card-body">

                  <div class=" d-flex align-items-center">
                    <h5 class="card-title text-nowrap" >Master Parts <span></span></h5>

                    <h1 class="ms-5 "><?=$master_parts_count > 0 ? $master_parts_count : '' ?></h1>
                  </div>


                  <?php if (empty($master_parts_count)): ?>
                    <p class="card-text">No master parts. </p>
                  <?php else: ?>
                    <div  style="max-height:200px;  overflow-y: scroll">
                      <table class="table table-borderless datatable table-striped">
                        <thead>
                        </thead>
                        <tbody>
                          <?php foreach ($master_parts as $record):?>
                          <tr>

                            <td><?=$record->name?></td>
                            <td><?=$record->part_number?></td>
                            <td><?=$record->master_part_number?></td>

                          </tr>
                          <?php endforeach; ?>

                        </tbody>
                      </table>

                    </div>

                      <div class="d-flex justify-content-end me-5 mt-2">
                        <a href="<?=site_url('order_item/list_master_parts')?>">More...</a>
                      </div>
                  <?php endif; ?>

                </div> <!--end of card body -->

</div>
