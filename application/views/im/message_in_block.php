<?php if ($im): ?>
<div class="im-incoming-message" id="im_incoming_message_id_<?=$im->id?>">
  <div class="im-incoming-message-img"> <img  src="<?=get_profile_image_url($im->user_id)?>" alt="avatar"/> </div>


  <div class="im-received-message">

    <div class="im-received-message-cont" >
      <?php if($im->reply_to_im): ?>
          <div class="im-replied-message-reference ps-3 pt-3 pb-3">
              @<?=$im->reply_to_im->sender_first_name?>  <br> >>
              <?=$this->load->view('im/content_attachments_partial', array('im'=>$im->reply_to_im), true)?>
          </div>
     <?php endif; ?>

      <p id="im_received_message_id_<?=$im->id?>">
        
          <?=$this->load->view('im/content_attachments_partial', array('im'=>$im), true)?>
      </p>


      <div class="d-flex align-items-center justify-content-between">
        <small class=" text-muted">  <?=im_get_date_time_formatted($im->sent_ts)?></small>
        <a data-id="<?=$im->id?>" data-user_name= "<?=$im->user_id?>" class="im-reply-btn" href="#"><i class="bi bi-reply im-light-grey-link"></i> </a>
        <a data-id="<?=$im->id?>" class="im-hide-btn" href="#"><i class="bi bi-eye-slash im-light-grey-link"></i> </a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
