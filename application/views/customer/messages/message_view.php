<div class="pagetitle"><h1>Message</h1>
  <?php if(isset($breadcrumb_items) && !empty($breadcrumb_items)): ?>
    <nav>
      <ol class="breadcrumb">
      <?php foreach ($breadcrumb_items as $item_arr): ?>
        <?php $name =array_keys($item_arr)[0];
              $link = $item_arr[$name];
          ?>
        <?php if(!$link): ?>
          <li class="breadcrumb-item active"><?=$name?></li>
        <?php else: ?>
          <li class="breadcrumb-item"><a href="<?=$link?>"><?=$name?></a></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ol>
  </nav>

  <?php endif; ?>


</div>

<?php show_errors($errors)?>

<section class="section">
  <div class="row"  >
    <div class="col-sm-12 col-md-12 col-lg-9">
      <div class="card">
      				<div class="card-header">
                <img style="width:32px;" src="<?=get_profile_image_url($campaign->user_id)?>" />
                <?= ucwords_null($campaign->from_name) ?> &nbsp;&lt;<?=$campaign->from_email?>&gt;
      					to <?php /*ucwords_null($message->to_name)*/?> &lt;<?=$message->to_email?>&gt;
                <p class="mt-2">
                  Reply To:
                  <?= ucwords_null($campaign->reply_to_name) ?> &nbsp;&lt;<?=$campaign->reply_to_email?>&gt;
                </p>
      				</div>
              <div class="card-header">
                <?php if (isset($schedule) && $schedule): ?>
                    Schedule: <?=$schedule?>
                <?php else: ?>
      					       Date: <?=get_message_date_formatted_dmy_his(mysql_date_to_utc($message->modified, $this->config->item('MYSQL_TZ_OFFSET')))?>
                <?php endif; ?>

                &nbsp; <?=get_campaign_message_status_label($message->status_id)?>
      				</div>


      				 <div class="card-header">
      					 Subject: <?=$message->subject?>
      				 </div>
      				 <div class="card-body text-wrap">
      					 <?=$message->content?>
      				 </div>
               <?php if($message->attachment_location):?>
               <div class="card-body text-start" >
      					 Attachments: <a style="border: 1px solid grey; padding:10px;" href="<?=$message->attachment_location?>"><i class="bi bi-paperclip"></i></a>
      				 </div>
             <?php endif; ?>
               <div class="card-footer">
                <?php if($message->status_id == MESSAGE_STATUS_ERROR): ?>
                  Error:
                  <pre>
                    <?=$message->error ?>
                  </pre>
                <?php endif; ?>
              </div>

				</div>
      </div>
      </div> <!-- end of row -->
</section>
