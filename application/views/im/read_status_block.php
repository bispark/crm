<small class=" text-muted ">  <?=im_get_date_time_formatted($sent_ts)?></small>
<?php if(!empty($read_user_ids)): ?>
  <i  class="bi bi-check-all"></i>

  <?php if($to_group_id) :?>
    <?php foreach ($read_user_ids as $read_user_id): ?>
      <div class="im-message-reader-avatar"> <img  src="<?=get_profile_image_url($read_user_id)?>" alt="avatar"/> </div>
    <?php endforeach ?>
  <?php endif; ?>
<?php endif;?>
