<?php if($group): ?>
<div class="im-chat-user">

  <div class="im-chat-img position-relative">
    <?=im_get_group_icon($group->id, 'font-size: 1.7rem;')?>
    <?php $display= $group->unread_count > 0 ? 'inline': 'none'; ?>
    <span style="display:<?=$display?>; position: absolute; top:0%; left:60%;" id="group_unread_count_<?=$group->id?>" class="badge bg-danger badge-number "><?=$group->unread_count?></span>

  </div>




  <div class="im-latest-chat-block">
    <h6 style="margin-top: 0.7rem;"><?=ucwords_null($group->name)?>
      <small class="text-muted" id="group_latest_im_ts_formatted_<?=$group->id?>">
        <?=$group->latest_im ? convert_ts_to_time_ago($group->latest_im->sent_ts): ''?>
      </small>
    </h6>
    <p id="group_message_brief_<?=$group->id?>">

      <?php if($group->latest_im): ?>
        <?php if($group->latest_im->content): ?>

          <?=im_message_brief($group->latest_im->content)?> 
        <?php else: ?>
          <?=$group->latest_im->original_file_names?>
        <?php endif; ?>
    <?php endif; ?>
    </p>
  </div>

</div>
<?php endif; ?>
