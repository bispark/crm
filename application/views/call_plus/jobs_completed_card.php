


      <div class="card info-card revenue-card shadow" >

          <div class="card-body table-responsive">
            <h5 class="card-title text-nowrap" >Last 3 Completed Jobs</h5>

            <table class="table table-borderless datatable">
              <thead>
                <tr>

                  <th scope="col">Job Number </th>

                  <th scope="col">Products </th>
                  <th scope="col">Registration Number </th>
                  <th scope="col">Service Type </th>
                  <th scope="col">Tracking Number </th>


                </tr>
              </thead>
              <tbody>
                <?php foreach ($jobs_completed_records as $record):?>

                <tr>

                  <td >
                    <a target="_blank" href="<?=get_order_view_url().$record->id?>">
                    <?=$record->id?>
                    </a>

                  </td>

                  <td >
                    <?php if(!empty($record->parts)): ?>
                      <?=implode("<br>", $record->parts) ?>
                    <?php endif;?>
                  </td>
                  <td> <?=$record->reg_number?></td>
                  <td> <?=$record->service_type?></td>
                  <td>
                    <a target="_blank" href="<?="https://www.aftership.com/track/".$record->tracking_number?>"> <?=$record->tracking_number?></a>

                  </td>


                </tr>
                <?php endforeach; ?>


              </tbody>
            </table>
        </div>
</div>
