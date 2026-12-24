

<div class="card info-card revenue-card shadow">

            <div class="card-body">
              <h5 class="card-title text-nowrap" > Calendar </h5>




              <?php if (empty($availabilities)): ?>
                <p class="card-text">No records found. </p>
              <?php else: ?>



                    <table class="table table-borderless datatable table-striped" >
                      <thead>
                        <tr>
                          <th scope="col">Date </th>
                          <th scope="col">Hours Available </th>
                          <th scope="col">Status </th>

                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($availabilities as $record):?>
                        <tr>

                          <td> <?=date('d/m/Y', $record->default_date_ts)?>  </td>
                          <td> <?=$record->hrs?>  </td>
                          <td>
                            <?=$record->status_label?>
                            <?php if($record->reason): ?>
                              <br>
                              <span class="text-muted"><?=$record->reason?> </span>
                            <?php endif; ?>
                          </td>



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
