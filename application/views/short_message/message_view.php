<div class="pagetitle"><h1>Message</h1>
</div>

<?php show_errors($errors)?>

<section class="section">
      <div class="card">
      				<div class="card-header">
                <?php if(isset($short_campaign) && $short_campaign): ?>
                  <img style="width:32px;" src="<?=get_profile_image_url($short_campaign->user_id)?>" />
                <?php endif; ?>
                <?php if($short_message->status_id == MESSAGE_STATUS_RECEIVED): ?>
                  From  <?=$short_message->from_phone?>
                <?php else: ?>
                  To  <?=$short_message->to_phone?>
                <?php endif; ?>



      				</div>
              <div class="card-header">
                <?php if (isset($schedule) && $schedule): ?>
                    Schedule: <?=$schedule?>
                <?php else: ?>
      					       Date: <?=get_message_date_formatted_dmy_his(mysql_date_to_utc($short_message->modified, $this->config->item('MYSQL_TZ_OFFSET')))?>
                <?php endif; ?>

                &nbsp; <?=get_short_message_status_label($short_message->status_id)?>
      				</div>



      				 <div class="card-body text-wrap">
      					 <?=nl2br($short_message->content)?>
      				 </div>
               <div class="card-body text-wrap">
      					 <?=$attachments?>
      				 </div>


               <div class="card-footer">
                <?php if($short_message->status_id == MESSAGE_STATUS_ERROR): ?>
                  Error:
                  <pre>
                    <?=$short_message->error ?>
                  </pre>
                <?php endif; ?>
              </div>

				</div>
</section>

<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
  <span id="dlg" class="closeable_dlg"></span>
</form>
