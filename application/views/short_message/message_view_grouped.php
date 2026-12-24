<div class="pagetitle"><h1>Messages</h1>
</div>

<?php show_errors($errors)?>

<section class="section">

    <div class="row  justify-content-center">

<?php /*
      <div class="col" style=" border: 2px solid red;">
      */ ?>

        <div class="card"  style="border-radius: 15px; ">



          <div class="card-body mt-4">

            <?php foreach ($short_messages as $short_message): ?>
              <?php
              $avatar_url = ($short_message->short_campaign && $short_message->short_campaign->user_id) ?
              get_profile_image_url($short_message->short_campaign->user_id) : get_profile_image_url('');

              ?>

              <?php if($short_message->status_id == MESSAGE_STATUS_SENT): ?>
                <div class="d-flex flex-row justify-content-start mb-4">
                  <img alt="avatar" style="width: 45px; height: 100%;" src="<?=$avatar_url?>" />
                  <div class="p-3 ms-3 border bg-body-tertiary" style="border-radius: 15px;">
                    <div class="small mb-0">
                        <?=nl2br($short_message->content)?>
                       <?=$short_message->attachments?>
                      <?php if($short_message->message_ts > 0 && $short_message->status_id == MESSAGE_STATUS_SENT) : ?>
                         <br>@<?=utc_to_london_formatted_dmyhi($short_message->message_ts)?>
                       <?php endif;?>
                       <?php /*
                      <?php if($short_message->status_id != MESSAGE_STATUS_SENT): ?>
                        <br><?=get_short_message_status_label($short_message->status_id)?>
                      <?php endif; ?>
                      */ ?>

                    </div>
                  </div>
                </div>

              <?php elseif ($short_message->status_id == MESSAGE_STATUS_RECEIVED): ?>
                <div class="d-flex flex-row justify-content-center mb-4">

                  <div class="p-3 me-3" style="border-radius: 15px; background-color: rgba(57, 192, 237,.2);">
                    <div class="small mb-0">
                      <?=nl2br($short_message->content)?>
                      <?=$short_message->attachments?>
                      <?php if($short_message->message_ts > 0) : ?>
                         <br>@<?=utc_to_london_formatted_dmyhi($short_message->message_ts)?>
                       <?php endif;?>
                    </div>

                  </div>
                  <img src="<?=$avatar_url?>" alt="avatar" style="width: 45px; height: 100%;">
                </div>

              <?php endif; ?>
            <?php endforeach; ?>



          </div> <!-- end of card  body-->
        </div> <!--end of card -->
        <?php /*
      </div> <!--end of col -->
      */ ?>

    </div> <!--end of ro -->

</section>

<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
  <span id="dlg" class="closeable_dlg"></span>
</form>
