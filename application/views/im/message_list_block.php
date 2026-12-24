<div class="im-messages" id="im_messages"  style=" margin:0 auto; max-width1: 1200px;">
  <?php if($total_rows > count($messages)): ?>
    <p class="d-flex justify-content-center">
      <a class="btn btn-outline-secondary btn-sm" href="<?=site_url('im/load_more/'.$im_type."/".($selected_user_id ? $selected_user_id : $selected_group_id))?>">Load more... </a>
    </p>
  <?php endif; ?>
  <?php foreach (array_reverse($messages) as $im): ?>
    <?php if ($im->user_id == get_user_id()): ?>
      <?=$this->load->view('im/message_out_block', array('im'=>$im), true)?>

    <?php else: ?>
      <?php if(!im_is_hidden_message($im->id, get_user_id())): ?>
        <?=$this->load->view('im/message_in_block', array('im'=>$im), true)?>
      <?php endif;?>

    <?php endif;?>
  <?php endforeach; ?>

  <span id="messages_block_end"></span>
  <div id="reply_to_message_block" ></div>


</div>
