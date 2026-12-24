<div class="card info-card revenue-card shadow">


                <div class="card-body">

                  <div class=" d-flex align-items-center">
                    <h5 class="card-title text-nowrap" >New Accounts <span>| Incomplete</span></h5>

                    <h1 class="ms-5 "><?=$incomplete_customers_count > 0 ? $incomplete_customers_count : '' ?></h1>
                  </div>

                    <?php if (empty($incomplete_customers)): ?>
                    <p class="card-text">No records found. </p>
                  <?php else: ?>

                  <div  style="max-height:200px;  overflow-y: scroll">
                    <table class="table table-borderless datatable table-striped">
                      <thead>
                      </thead>
                      <tbody>
                        <?php foreach ($incomplete_customers as $record):?>
                        <tr>
                          <td><a target="_blank" href="<?=get_customer_view_url()."?q=".$record->id?>"><?=$record->id?></a> </td>
                          <td><?=$record->first_name ? ucwords_null($record->first_name ." ". $record->last_name) : ''?></td>
                          <td><?=$record->company ? ucwords_null($record->company) : ''?></td>
                         <td><?=$record->account_ts > 0 ? utc_to_london_formatted_dmyhi($record->account_ts): '' ?></td> 
                          <td><a href="<?=site_url("customer/details/".$record->id)?>"><i  class="bi bi-arrow-up-right-square"></i></a></td>


                        </tr>
                        <?php endforeach; ?>

                      </tbody>
                    </table>
                  </div>
                  <?php endif; ?>

                </div> <!--end of card body -->

</div>
