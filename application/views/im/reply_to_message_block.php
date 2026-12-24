<div style="border: 1px solid lightgrey;">
  <button id="reply_to_message_block_close_btn" name="clear" value="clear" class="btn  float-end">&times;</button>

  <div class="im-sent-message im-replying-message ps-3 pt-3 float-start ">
    <div >Replying to @<?=$im->sender_first_name?></div>
    <?=$this->load->view('im/content_attachments_partial', array('im'=>$im), true)?>
  </div>


</div>
