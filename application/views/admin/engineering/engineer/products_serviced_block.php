

<div class="card info-card revenue-card shadow">

            <div class="card-body">




              <div class=" d-flex justify-content-between  align-items-center">
                <h5 class="card-title text-nowrap" > Products Serviced </h5>


                <form action="<?=site_url('admin/engineering/engineer_stats/'.$engineer->id)?>" class="d-flex align-items-center" novalidate method="post" accept-charset="utf-8">
                  <input type="date"   name="engineer_date_from" id="engineer_date_from" class="form-control me-3"  style="width:140px;" value="<?= $engineer_date_from ? get_date_formatted_ymd($engineer_date_from) : date('Y-m-d')?>" />
                  <input type="date" name="engineer_date_to" id="engineer_date_to" class="form-control "  style="width:140px;" value="<?= $engineer_date_to ? get_date_formatted_ymd($engineer_date_to) : date('Y-m-d')?>" />

                </form>

                <a  class="export-link"  href="<?=site_url("admin/engineering/export_products_serviced/".$engineer->id)?>" >Export</a>
              </div>






              <?php if (empty($products_serviced)): ?>
                <p class="card-text">No records found. </p>
              <?php else: ?>



                    <table class="table table-borderless datatable table-striped" >
                      <thead>
                        <tr>
                          <th scope="col">Part Number </th>
                          <th scope="col">Description </th>
                          <th scope="col">Repairs </th>
                          <th scope="col">Warranties </th>
                          <th scope="col">Success Rate </th>
                          <th scope="col">Average Time (Hours: Minutes) </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($products_serviced as $record):?>
                        <tr>

                          <td> <?=$record->part_number?>  </td>
                          <td> <?=$record->name?>  </td>
                          <td> <?=$record->repair_count?>  </td>
                          <td> <?=$record->warranty_count?>  </td>
                          <td> <?=$record->success_rate?> % </td>
                          <td> <?=gmdate("H: i", intval($record->part_average_time))?>  </td>

                        </tr>
                        <?php endforeach; ?>

                      </tbody>
                    </table>

              <?php endif; ?>
              </div>


          </div>

          <script >
          (function() {


            var datePicker_from = document.getElementById('engineer_date_from');
              if(datePicker_from) {
                datePicker_from.addEventListener('change', function (e) {
            			this.form.submit();
                });
              }

              var datePicker_to = document.getElementById('engineer_date_to');
                if(datePicker_to) {
                  datePicker_to.addEventListener('change', function (e) {
                    this.form.submit();
                  });
                }


          })();


          </script>
