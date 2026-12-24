<?php if ($im): ?>
<div class="im-outgoing-message" id="im_outgoing_message_id_<?=$im->id?>">
  <div class="im-sent-message">
    <?php if($im->reply_to_im): ?>
        <div class="im-replied-message-reference ps-3 pt-3 pb-3">
            @<?=$im->reply_to_im->sender_first_name?>  <br> >>
            <?=$this->load->view('im/content_attachments_partial', array('im'=>$im->reply_to_im), true)?>
        </div>
   <?php endif; ?>

    <p >
      <?php /*
      <?php  $original_file_names_array = @explode(",", $im->original_file_names); ?>
      <?php for ($i =  0; $i < count($original_file_names_array); $i++):?>
        <?php $original_file_name =  $original_file_names_array[$i];
          $encoded_file_name = im_get_file_name_from_original($original_file_names_array, $im->id, $i);
        ?>
        <?php if ($i == 0): ?>
          <?php if($original_file_name): ?>
            <br/>
          <?php endif;?>
        <?php endif; ?>

        <?=im_get_attachment_icon($encoded_file_name)?>
        <?php if($original_file_name): ?>

          <span class="mt-5"><?=$original_file_name?> </span>
          <a class="float-end" href="<?=site_url('auth/im_file/'.$im->id.'/'.$i)?>"><i class="bi bi-download text-white"></i> </a>
          <br/>
          <br/>

        <?php endif; ?>
      <?php endfor;?>


      <?php if($im->content): ?>
        <?php if($im->original_file_names): ?>
          <br/>
        <?php endif; ?>
        <?=nl2br(im_decode($im->content))?>
      <?php endif; ?>
      */?>
        <?=$this->load->view('im/content_attachments_partial', array('im'=>$im), true)?>
    </p>

    <div class="d-flex align-items-center justify-content-between">
      <div id="im_outgoing_message_read_block_<?=$im->id?>">
        <?=$this->load->view('im/read_status_block', array('to_group_id'=>$im->to_group_id, 'read_user_ids'=>$im->read_user_ids,'sent_ts'=>$im->sent_ts), true) ?>


      </div>

        <a data-id="<?=$im->id?>" class="im-delete-btn" href="#"><i class="bi bi-trash im-light-grey-link"></i> </a>

    </div>
  </div>
</div>
<?php endif; ?>
