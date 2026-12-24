<?php if($user): ?>
<div class="im-chat-user">
  <div class="im-chat-img position-relative"> <img src="<?=get_profile_image_url($user->id, $user->avatar)?>" alt="avatar">
    <?php $display= $user->unread_count > 0 ? 'inline': 'none'; ?>
    <span style="display:<?=$display?>; position: absolute; top:0%; left:60%;" id="user_unread_count_<?=$user->id?>" class="badge bg-danger badge-number "><?=$user->unread_count?></span>

  </div>




  <div class="im-latest-chat-block">
    <h6><?=ucwords_null($user->first_name. " ".$user->last_name)?>
      <small class="text-muted" id="user_latest_im_ts_formatted_<?=$user->id?>">
        <?=$user->latest_im ? convert_ts_to_time_ago($user->latest_im->sent_ts): ''?>
      </small></h6>
    <p id="user_message_brief_<?=$user->id?>">
      <?php if($user->latest_im): ?>
        <?php if($user->latest_im->content): ?>
          <?=im_message_brief($user->latest_im->content)?>
        <?php else: ?>
          <?=$user->latest_im->original_file_names?>
        <?php endif; ?>
    <?php endif; ?>
    </p>
  </div>
</div>
<?php endif; ?>
