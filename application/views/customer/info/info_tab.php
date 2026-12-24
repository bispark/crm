
<?php show_flash_message()?>
<div class="row gy-4">

  <div class="col-xl-12">

    <div class="row">
      <div class="col-lg-3">
        <div class="info-box card">
          <i class="bi bi-geo-alt"></i>
            <h3>Address</h3>
          <p><?=get_customer_address_formatted($customer)?></p>

          <br/>
          <i class="bi bi-card-image"></i>
          <h3>Catalogue Requests</h3>
          <?php if($latest_catalog_request): ?>
            <p>
              Template: <?=$latest_catalog_request->template_name?>

              <?php if($latest_catalog_request->reason): ?>
                <br>Reason: <?=$latest_catalog_request->reason?>
              <?php endif; ?>
             <?php if($latest_catalog_request->sent_ts > 0): ?>
                <br>Sent: <?=utc_to_london_formatted_dmyhi($latest_catalog_request->sent_ts)?>
              <?php else: ?>
                <br><span class="ms-1"><?=catalog_request_status_label($latest_catalog_request->status_id, false)?></span>
              <?php endif; ?>


            </p>
          <?php endif; ?>
          <div class="mt-2 d-flex justify-content-left align-items-center">
            <button type="button" class="btn btn-primary edit_single_catalog_request_btn" data-customer_id="<?=$customer->id?>" data-id="">+ New Catalogue Request</button>
          </div>

        </div>
        <?php /*
        <div class="info-box card" >
            <i class="bi bi-card-image"></i>
            <h3>Catalogue Requests</h3>
            <?php foreach ($catalog_requests as $catalog_request): ?>
              <p>
                Template: <?=$catalog_request->template_name?>

                <?php if($catalog_request->reason): ?>
                  <br>Reason: <?=$catalog_request->reason?>
                <?php endif; ?>
               <?php if($catalog_request->sent_ts > 0): ?>
                  <br>Sent: <?=utc_to_london_formatted_dmyhi($catalog_request->sent_ts)?>
                <?php else: ?>
                  <br><span class="ms-1"><?=catalog_request_status_label($catalog_request->status_id, false)?></span>
                <?php endif; ?>


              </p>
            <?php endforeach; ?>
            <div class="mt-2 d-flex justify-content-left align-items-center">
              <button type="button" class="btn btn-primary edit_catalog_request_btn" data-customer_id="<?=$customer->id?>" data-id="">+ New Catalogue Request</button>
            </div>

        </div> */ ?>

      </div>


      <div class="col-lg-3">
        <div class="info-box card">
          <i class="bi bi-link"></i>
          <h3>Contact</h3>
          <p>
            <div class="d-flex align-items-center" >
              <i class="bi bi-telephone me-2" style="font-size:16px;color: #899bbd;"></i>
              <?=$customer->phone?>
              <a href="tel:<?=$customer->phone?>"><i class="bi bi-telephone-outbound ms-3" style="font-size:18px;"></i></a>
              <a href="#" title="sms" class="edit_short_message_btn"  data-message-type-id = "<?=MESSAGE_TYPE_MMS?>" data-compose-to-phone ="<?=$customer->phone?>" ><i  class="bi bi-chat-left-text ms-3 " style="font-size:18px;"></i></a>
            </div>

            <?php /*

            <div class="d-flex align-items-center" >
              <i  class="bi bi-chat-left-text me-2 " style="font-size:16px;"></i>
              <a href="#" title="sms" class="edit_short_message_btn"  data-message-type-id = "<?=MESSAGE_TYPE_MMS?>" data-compose-to-phone ="<?=$customer->phone?>" ><?=$customer->phone?></a>
            </div>
            */ ?>

            <?php if($customer->phone2): ?>

              <div class="d-flex align-items-center" >
                <i class="bi bi-telephone me-2" style="font-size:16px;color: #899bbd;"></i>
                <?=$customer->phone2?>
                <a href="tel:<?=$customer->phone2?>"><i class="bi bi-telephone-outbound ms-3" style="font-size:18px;"></i></a>
                <a href="#" title="sms" class="edit_short_message_btn"  data-message-type-id = "<?=MESSAGE_TYPE_MMS?>" data-compose-to-phone ="<?=$customer->phone2?>" ><i  class="bi bi-chat-left-text ms-3 " style="font-size:18px;"></i></a>
              </div>
              <?php /*
            <div class="d-flex align-items-center" >
              <i class="bi bi-telephone  me-2" style="font-size:16px;color: #899bbd;"></i>
              <a href="tel:<?=$customer->phone2?>"><?=$customer->phone2?></a>
            </div>

            <div class="d-flex align-items-center" >
              <i  class="bi bi-chat-left-text me-2" style="font-size:16px;"></i>
              <a href="#" title="sms" class="edit_short_message_btn"  data-message-type-id = "<?=MESSAGE_TYPE_MMS?>" data-compose-to-phone ="<?=$customer->phone2?>" ><?=$customer->phone?></a>
            </div>
            */ ?>



            <?php endif;?>
          </p>

          <p><i class="bi bi-envelope me-2" style="font-size:16px;color: #899bbd;"></i>
            <?=$customer->email?>
            <?php /* <a href="mailto:<?=$customer->email?>"><?=$customer->email?></a> */?>
          </p>
        </div>
      </div>


      <div class="col-lg-3">
        <div class="info-box card">
          <i class="bi bi-person" style="line-height:1"></i>
          <h3>Customer #</h3>
          <p>
            <a target="_blank" href="<?=$customer_view_url."?q=".$customer->id?>"><?=$customer->id?></a>
          </p>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="info-box card" style=" text-align: center;">
          <i class="bi bi-check2-circle"></i>
          <h3>Score</h3>
          <div class="row">
            <span>Performance - <?=number_format($performance, 2)?> </span>
              <?php if ($performance_light):  ?>
                <img    src="<?=IMAGE_URL?><?=$performance_light?>" alt="performance score"/>
              <?php endif; ?>
          </div>
          <div class="row">
            <span>Frequency - <?=$customer_score?> </span>
              <?php if ($traffic_light):  ?>
                <img     src="<?=IMAGE_URL?><?=$traffic_light?>" alt="customer score"/>
              <?php endif; ?>
          </div>
        </div>
      </div>

    </div>

  </div>
</div> <!--end of row -->


<div class="row">
 <?=$jobs_open_card?>
</div> <!-- end of row -->

<div class="row">
 <?=$spares_shipment_card?>
</div> <!-- end of row -->

<div class="row">
 <?=$note_card?>
</div> <!-- end of row -->


<div class="row">
  <div class="col-lg-6">
    <div class="card">

      <div class="card-body">
          <div class=" d-flex justify-content-between align-items-center">
            <h5 class="card-title">Customer Details </h5>
            <a href="#" class="edit_btn" title="Edit" data-customer_id="<?=$customer->id?>">
              <i style=" margin-left:10px" class="bi bi-pencil-square"></i>
            </a>

          </div>


        <!-- Default List group -->
        <ul class="list-group">
          <li class="list-group-item d-flex justify-content-between align-items-center">
            Contact Name
            <span><?=$customer ? ucwords_null($customer->first_name. " ".$customer->last_name): "na" ?></span>
          </li>

          <?php $bg_clr = !$customer || !$customer->job_title ? 'bg-danger' : ''; ?>

          <li class="list-group-item d-flex justify-content-between align-items-center <?=$bg_clr?>">
            Job Title
            <span><?=$customer ? $customer->job_title : "na" ?></span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            Account Open Date
             <span>
               <?=  $customer ? date("d/m/Y", $customer->account_ts) : "" ?>
             </span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center">
            Last Order Closed Date
             <span>
               <?=  $latest_order_closed_ts > 0 ? date("d/m/Y", $latest_order_closed_ts) : "" ?>
             </span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            Account Manager
            <span><?=$customer ? $customer->account_manager : "" ?></span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center">

            <a  target="_blank" href="<?=get_customer_linkedin_profile_href($customer)?>"> <img src="<?=IMAGE_URL?>linkedin-logo-100.png" style="width:100px"/> </a>

            <span>
              <?php if($customer): ?>
                <?php  if($customer->has_linkedin_profile == VALUE_YES):?>
                  Yes
                <?php endif; ?>
                <?php  if($customer->has_linkedin_profile == VALUE_NO):?>
                  No
                <?php endif; ?>
                <?php  if($customer->has_linkedin_profile == VALUE_MAYBE):?>
                  Invited
                <?php endif; ?>

              <?php endif; ?>

              <?php if ($customer->has_linkedin_profile == VALUE_YES || $customer->has_linkedin_profile == VALUE_MAYBE): ?>
                <a class="ms-3" target="_blank" href="<?=get_customer_linkedin_profile_href($customer)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
              <?php endif; ?>

            </span>
          </li>

          <div class=" d-flex justify-content-between align-items-center">
            <h5 class="card-title">Feedback </h5>
            <a href="#" class="edit_btn" title="Edit" data-customer_id="<?=$customer->id?>">
              <i style=" margin-left:10px" class="bi bi-pencil-square"></i>
            </a>

          </div>

          <li class="list-group-item d-flex justify-content-between align-items-center">
            Feedback Obtained By
            <span ><?= $customer ? $customer->feedback_obtainer : "" ?></span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            Feedback Date
            <span><?= $customer ? get_date_formatted_dmy($customer->feedback_date) : "" ?></span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center">
            Product Review
            <span ><?= $customer ? $customer->product_review : "" ?></span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center">
            Review Platform
            <span><?= $customer ? $customer->platform : "" ?></span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            Review Received Date
            <span><?= $customer ? get_date_formatted_dmy($customer->review_received_date) : "" ?></span>
          </li>


        </ul><!-- End Default List group -->


          <?=$marketing_card?>

      </div>

    </div>
  </div> <!-- end of col -->

  <div class="col-lg-6">
    <?=$collection_block?>
    <?=$fleet_card?>
    <?=$linked_accounts?>
  </div> <!-- end of col -->
</div> <!-- end of row -->




<div class="row gy-4">

  <div class="col-xl-12">

    <div class="row">
      <div class="col-lg-4">
        <div class="info-box card">
          <h6 class="card-subtitle mb-2 text-muted">Grade</h6>
          <?php if($customer->account_type):
             $o = get_customer_grade($customer->account_type);
            ?>

            <?php if($o->label): ?>
                <div class="d-flex justify-content-center" >
                  <i class="bi bi-award" style="color:<?=$o->color?>;"></i>
                </div>
                <h3 class="d-flex justify-content-center mt-3"><?=$o->label?></h3>
            <?php endif; ?>

          <?php else: ?>
            <div class="d-flex justify-content-center bg-danger mt-3">No details found. </div>
          <?php endif; ?>
          </div>
        </div>


      <div class="col-lg-4">
        <div class="info-box card">
          <h6 class="card-subtitle mb-2 text-muted">Type</h6>
          <?php if($customer->customer_type):
             $img = get_customer_type_icon($customer->customer_type);
            ?>
            <?php if($img): ?>
              <div class="d-flex justify-content-center" >
                <img src="<?=IMAGE_URL. $img?>" alt=""  class="rounded-circle" style="width:70px;">
              </div>
            <?php endif; ?>
        <?php else: ?>
          <div style="margin-top2:30px;" class="d-flex justify-content-center bg-danger mt-3">No details found. </div>
        <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="info-box card">
          <h6 class="card-subtitle mb-2 text-muted ">Lead</h6>
          <?php if($customer->lead):
            $leads = @explode(",", $customer->lead);
            ?>
            <?php if(!empty($leads)): ?>
              <?php /*
              <div class="d-flex justify-content-center" > */ ?>
              <div class="row">

                <?php
                $leads = array_map('trim', $leads);
                $images = array();
                foreach($leads as $lead): ?>
                  <?php  $img = get_lead_icon($lead); ?>
                  <?php if ($img):
                    if(in_array($img, $images)) {
                      continue;
                    }
                    $images[] = $img;

                    ?>
                    <div class="col-lg-4" >
                    <img src="<?=IMAGE_URL. $img?>" alt=""  class="rounded-circle mb-4"  >
                    </div>
                  <?php endif; ?>
                <?php endforeach; ?>
               </div>
            <?php endif; ?>
          <?php else: ?>
            <div class="d-flex justify-content-center bg-danger mt-3">No details found. </div>
          <?php endif; ?>




        </div>
      </div>
    </div>

  </div>
</div> <!--end of row -->

<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
  <span id="dlg" class="closeable_dlg"></span>
</form>
