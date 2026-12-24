<?php if (!empty($spares_shipment_records)): ?>
<div class="card border" >
          <div class="card-header">Core Spares</div>
          <div class="card-body table-responsive">
            <?php /* <h5 class="card-title">Card with header and footer</h5> */ ?>
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">Job Number </th>
                  <th scope="col">Collection Type </th>
                  <th scope="col">Tracking Number </th>
                  <th scope="col">Completed </th>
                  <th scope="col">Reference Date </th>
                  <th scope="col">Parcel Status </th>
                  <th scope="col">Estimated Delivery Date </th>
                  <th scope="col">Last Updated </th>

                </tr>
              </thead>
              <tbody>
                <?php foreach ($spares_shipment_records as $record):?>
                  <?php $parcel_status_label = get_parcel_status_label($record->tracking_tag); ?>
                  <tr>

                    <td style="color:orange; border: 1px solid orange;">
                      <a target="_blank" href="<?=get_order_view_url().$record->order_id?>">
                      <?=$record->order_id ? $record->order_id : 'NA'?>
                      </a>
                    </td>
                    <td style="color:red; border: 1px solid red;">
                        <?=get_collection_type_label($record->collection_type_id)?>
                    </td>



                    <td style="color:green; border: 1px solid green;">
                      <?=$record->tracking_number?>
                    </td>

                    <td><?=$record->is_completed == VALUE_YES ? 'Yes': 'No' ?></td>

                    <td >
                      <?=get_date_formatted_dmy($record->reference_date)?>
                    </td>

                    <td>
                      <a target="_blank" href="<?="https://www.aftership.com/track/".$record->tracking_number?>"> <?=$parcel_status_label?> </a>
                    </td>
                    <td>
                      <?php if (strtolower($parcel_status_label) != 'delivered'): ?>
                        <?=$record->estimated_delivery_ts ? utc_to_london_formatted_dmyhi( $record->estimated_delivery_ts ) : ''?>

                      <?php endif; ?>
                    </td>
                    <td>
                      <?=$record->tracking_api_ts ? utc_to_london_formatted_dmyhi( $record->tracking_api_ts ) : ''?>
                    </td>


                  </tr>
                <?php endforeach; ?>

              </tbody>
            </table>
        </div>
</div>
<?php endif; ?>
