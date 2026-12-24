<div class="card info-card revenue-card shadow show-if-customer" style="display:<?=$customer_id ? 'block': 'none'?>!important">
  <div class="card-body"  >
    <div class=" d-flex  justify-content-between align-items-center">
      <h5 class="card-title text-nowrap" >Campaigns </h5>
      <h5 class="card-title text-nowrap"><span >Confirm Received</span></h5>

    </div>

      <div class="row">
        <p class="crm-field-info-text">Select to confirm (or not confirm) the reach of campaigns.</p>
        <div class="col-lg-12">

          <table class="table table-borderless datatable table-striped">
            <thead>
              <tr>
                <th scope="col"></th>
                <th scope="col"></th>
                <th scope="col">Sent <br>since last spend</th>
                <th scope="col">Confirmed</th>
                <th scope="col">Not Confirmed</th>


              </tr>
            </thead>
            <tbody>
                <tr>
                  <td>Last Email</td>
                  <td>
                    <?= $latest_email_reference ? $latest_email_reference : 'None';?>
                  </td>
                  <td>
                    <?= $email_count_since_last_order?>
                  </td>

                  <td>
                    <input class="ms-4" type="checkbox" name="email_confirmed" id="email_confirmed"   value="1" <?=set_checkbox('email_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'email_confirmed'))?> />
                  </td>
                  <td>
                    <input class="ms-4" type="checkbox" name="email_not_confirmed" id="email_not_confirmed"   value="1" <?=set_checkbox('email_not_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'email_not_confirmed'))?> />
                  </td>

                </tr>
                <tr>
                  <td>Last Card</td>
                  <td>
                    <?=$latest_catalog_template ? $latest_catalog_template : 'None';?>
                  </td>
                  <td>
                    <?= $catalog_request_count_since_last_order?>
                  </td>

                  <td>
                    <input class="ms-4" type="checkbox" name="catalog_confirmed" id="catalog_confirmed"   value="1" <?=set_checkbox('catalog_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'catalog_confirmed'))?> />
                  </td>
                  <td>
                    <input class="ms-4" type="checkbox" name="catalog_not_confirmed" id="catalog_not_confirmed"   value="1" <?=set_checkbox('catalog_not_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'catalog_not_confirmed'))?> />
                  </td>
                </tr>
                <tr>
                  <td>Last SMS</td>
                  <td>
                    <?=$latest_short_message_reference ? $latest_short_message_reference : 'None';?>
                  </td>

                  <td>
                    <?= $short_message_count_since_last_order?>
                  </td>

                  <td>
                    <input class="ms-4" type="checkbox" name="short_message_confirmed" id="short_message_confirmed"   value="1" <?=set_checkbox('short_message_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'short_message_confirmed'))?> />
                  </td>
                  <td>
                    <input class="ms-4" type="checkbox" name="short_message_not_confirmed" id="short_message_not_confirmed"   value="1" <?=set_checkbox('short_message_not_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'short_message_not_confirmed'))?> />
                  </td>
                </tr>
                <tr>
                  <td>Last Review</td>
                  <td>
                    <?=$latest_review_reference ? $latest_review_reference : 'Never';?>
                  </td>

                  <td>
                    <?= $review_email_count_since_last_order?>
                  </td>

                  <td>
                    <input class="ms-4" type="checkbox" name="review_confirmed" id="review_confirmed"   value="1" <?=set_checkbox('review_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'review_confirmed'))?> />
                  </td>
                  <td>
                    <input class="ms-4" type="checkbox" name="review_not_confirmed" id="review_not_confirmed"   value="1" <?=set_checkbox('review_not_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'review_not_confirmed'))?> />
                  </td>
                </tr>
                <tr>
                  <td>Last Call</td>
                  <td>
                  <?=$latest_call_reference ? $latest_call_reference : 'Never';?>
                  </td>

                  <td>
                    <?= $calls_count_since_last_order?>
                  </td>

                  <td>
                    <input class="ms-4" type="checkbox" name="call_confirmed" id="call_confirmed"   value="1" <?=set_checkbox('call_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'call_confirmed'))?> />
                  </td>
                  <td>
                    <input class="ms-4" type="checkbox" name="call_not_confirmed" id="call_not_confirmed"   value="1" <?=set_checkbox('call_not_confirmed',1, $call_plus_form && str_contains($call_plus_form->campaigns_reached, 'call_not_confirmed'))?> />
                  </td>
                </tr>

           </tbody>
        </table>


      </div>


    </div> <!-- end of row -->

    <?php if (isset($last_campaign_update_ts) && $last_campaign_update_ts > 0 ): ?>
      <span class="badge text-bg-<?=$last_campaign_update_color?>" style="font-size: 1.1rem;">Last Updated: <?=utc_to_london_formatted_dmy($last_campaign_update_ts)?></span>
    <?php elseif($is_second_or_subsequent_call): ?>
      <span class="badge text-bg-danger" style="font-size: 1.1rem;">Never Confirmed</span>
    <?php endif; ?>
  </div> <!-- end of card body -->
</div>
