<section class="section dashboard mt-4">

    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-12">
        <div class="row">
          <div class="col-12" >
            <div class="card recent-sales overflow-auto" >
              <?php if (empty($import_logs)): ?>
                  <?php show_info("No import log found.") ?>
              <?php else: ?>

              <div class="card-body sortable searchable fixed-columns" >
                <h5 class="card-title">Import Logs</h5>
                <div class="row">
                  <div class="col-6">
                    <h5 class="card-title"><span>Total: <?=$total_rows?></span></h5>
                  </div>

                </div>


                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th scope="col">File Name </th>
                      <th scope="col">Date </th>
                      <th scope="col">Status</th>

                      <th scope="col"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($import_logs as $import_log):?>
                      <tr>
                        <td><?=$import_log->file_name ?></td>
                        <td><?=get_message_date_formatted_dmy_his(mysql_date_to_utc($import_log->created, '+0')) ?></td>
                        <td>
                          <?php if($import_log->status_id == Import_logs::PENDING): ?>
                            Pending
                          <?php elseif($import_log->status_id == Import_logs::PROCESSING): ?>
                            Processing
                          <?php elseif($import_log->status_id == Import_logs::COMPLETED): ?>
                            Completed
                          <?php else: ?>
                            <a href="<?= site_url('marketing_lead/view_import_error/'.$import_log->id)?>" > Error </a>
                          <?php endif; ?>
                        </td>


                        <td>
                          <a href="#" title="Delete" class="delete_import_log_btn"    data-import_log_id="<?=$import_log->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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


      </div><!-- End Right side columns -->

  </section>
