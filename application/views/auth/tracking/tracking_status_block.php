<div class="card info-card revenue-card shadow">

                    <div class="card-body">

                      <table class="table table-borderless datatable ">

                        <tbody>

                          <tr>
                            <td><i class="bi bi-cart"></i> <span class="ms-3">Order Number</span></td>
                            <td class="fw-bold">20001234</td>
                            <td><i class="bi bi-upc"></i> <span class="ms-3">Tracking Number</span></td>
                            <td class="fw-bold"><?=$tracking->tracking_number?></td>
                          </tr>
                          <tr>
                            <td><i class="bi bi-calendar"></i> <span class="ms-3">Delivery Date</span></td>
                            <td class="fw-bold"><?=utc_to_london_formatted_dmy($tracking->delivery_ts)?></td>
                            <td><i class="bi bi-clock"></i> <span class="ms-3">Delivery Time</span></td>
                            <td class="fw-bold"><?=utc_to_london_formatted_hi($tracking->delivery_ts)?></td>
                          </tr>
                          <tr>
                            <td><i class="bi bi-geo-alt"></i> <span class="ms-3">Delivered To</span></td>
                            <td class="fw-bold"><?=$tracking->received_address?></td>
                            <td></td>
                            <td></td>
                          </tr>


                        </tbody>
                      </table>
                    </div>


                </div> <!--end of card body -->

                
