<div class="im-users" id="im_users">
  <?php foreach ($users_and_groups as $obj): ?>
    <?php if($obj->im_type == "user"): ?>
        <?php $active_chat = ($selected_user_id == $obj->id )? 'im-active-chat': ''; ?>
        <div class="im-chat-list <?=$active_chat?>" onclick="window.location.href = '<?=site_url("im/index/user/".$obj->id)?>'">

          <?=$this->load->view('im/user_block', array('user'=>$obj), true)?>
        </div>
    <?php else: ?>
        <?php $active_chat = ($selected_group_id == $obj->id )? 'im-active-chat': ''; ?>
      <div class="im-chat-list <?=$active_chat?>" onclick="window.location.href = '<?=site_url("im/index/group/".$obj->id)?>'">

        <?=$this->load->view('im/group_block', array('group'=>$obj), true)?>
      </div>
    <?php endif; ?>

  <?php endforeach; ?>

</div>
