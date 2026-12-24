<style>

.im-replying-message {
    width: 100%!important;

    background: lightgrey; /*lightgrey; try - EBE4D7, F7F4EF F3EFE7*/
    pointer-events: none;
    opacity: 1; /* Optional: adds a visual cue */
    height: 100px; border: 1px solid lightgrey;overflow: auto;
}



.im-replied-message-reference {
  background:lightgrey;   /*#D6C9AF #EBE4D7;*/
  /*pointer-events: none;*/
  opacity: 1; /* Optional: adds a visual cue */
  max-height: 100px; overflow: auto;

}



img{ max-width:100%;}


.im-light-grey-link {
    color: #777;
  }
.im-light-grey-link:hover {
    color: #dc3545;
}
.im-container {
  border: 0px solid #c4c4c4;
  clear: both;
  overflow: hidden;
}

.im-users-container {
  background: #f8f8f8 none repeat scroll 0 0;
  float: left;

  overflow: scroll;


  margin-bottom: 50px;
}
.im-messages-container {
  float: left;
  padding: 30px 15px 100px 25px;
  overflow: scroll;

}

<?php /*
.im-chat-img {
  float: left;
  width: 30px;
}
.im-incoming-message-img {
  display: inline-block;
  width: 30px;

}
*/ ?>

.im-chat-img {
  float: left;
  width:  3rem;
}
.im-incoming-message-img {
  display: inline-block;
  width:  3rem;

}
.im-emoji-icon {
  font-size: 3rem!important;
}
.im-message-reader-avatar {
  display: inline-block;
  width: 16px;

}
.im-group-icon {
  font-size: 1.7rem!important;
  color: red;
}


.im-latest-chat-block {
  float: left;
  padding: 0 0 0 15px;
  width: 88%;
}

.im-latest-chat-block h6{  color:#464646; margin:0 0 8px 0;}
.im-latest-chat-block h6 small{  float:right;}
.im-latest-chat-block p{  color:#989898; margin:auto}






.im-received-message {
  display: inline-block;
  padding: 0 0 0 10px;
  vertical-align: top;
  width: 92%;
  margin:26px 0 26px;
 }



 .im-received-message-cont p {
  background: #ebebeb none repeat scroll 0 0;
  border-radius: 3px;
  color: #646464;
  margin: 0;
  padding: 5px 10px 5px 12px;
  width: 100%;
}



 .im-sent-message p {
  /*background: #05728f none repeat scroll 0 0;*/
  background: #007bff none repeat scroll 0 0;
  border-radius: 3px;
  margin: 0; color:#fff;
  padding: 5px 10px 5px 12px;
  width:100%;
}
.im-outgoing-message{ overflow:hidden; margin:26px 0 26px;}

.im-error-message {
  color: #842029!important;
  background-color: #f8d7da!important;
}

.im-active-chat{ background:#ebebeb;}
.im-chat-user{ overflow:hidden; clear:both;}
.im-chat-list {
  border-bottom: 1px solid #c4c4c4;
  margin: 0;
  padding: 18px 16px 10px;
}
.im-users>div:hover{
  background:#ebebeb;
  cursor:pointer
}

.im-input-capture input {
  background: rgba(0, 0, 0, 0) none repeat scroll 0 0;
  border: medium none;
  color: #4c4c4c;
  min-height: 48px;
  width: 100%;
  margin-top:30px;
}

.im-input-container {border-top: 1px solid #c4c4c4;position: relative;}


@media (min-width: 576px)  {


.im-container {
  border: 0px solid #c4c4c4;
  clear: both;
  overflow: hidden;
  min-height: 100%;
  height: 100%;
  position: absolute;
  width:100%;
}


.im-users-container {
  overflow: hidden;
  width: 30%;
  height-old: 100%;
  height: 85%;
}
.im-messages-container {
  float: left;
  padding: 0px 15px 100px 25px;
  overflow: hidden;
  width: 70%;



  height: 100%;
}


.im-users {
  height: 90%;
  overflow-y: auto;
  border-top:1px solid lightgrey;
  padding-top:10px;
  padding-bottom:30px;
}

.im-messages {
  height: 100%;
  overflow-y: auto;
  border-top:1px solid lightgrey;
  padding-top:10px;
  padding-bottom:10px;
}



.im-sent-message {
  float: right;
  margin-right: 10%; /*extra*/
  width: 60%; /*46% before*/
}
.im-received-message-cont { width: 57%;}

.im-input-capture input {

  width: 100%;
}




.im-messaging {
  padding: 0 0 50px 0;
  position: relative;
  height:80vh;
  }
}

</style>

<div class="im-messaging">
      <div class="im-container ">

        <div class="im-messages-container">
          <?php if($im_type == 'user'): ?>
            <h6 class="mb-3 card-subtitle" ><?=$selected_title?></h6>
          <?php elseif($selected_group): ?>
            <h6 class="mb-1 card-subtitle d-flex  align-items-center" ><?=im_get_group_icon($selected_group->id, "font-size: 1.7rem; margin-right: 1rem;")?><span><?=$selected_title?></span></h6>
          <?php endif; ?>

          <?=$message_list_block?>



          <div id="upload_status_block" class="d-flex align-items-center" style="display:none!important;">
            <p id="file_name"></p>
            <progress id="progress_bar" value="0" max="100" style="width: 200px;"></progress>

          </div>
          <div class="im-input-container" >



            <div class="im-input-capture d-flex align-items-center" id="im_input_capture">


              <input type="hidden" name="redirect_im_alert" id="redirect_im_alert" value="<?=get_redirect_im_alert()?>">

              <input type="hidden" name="selected_user_id" id="selected_user_id" value="<?=$selected_user_id?>">
              <input type="hidden" name="selected_group_id" id="selected_group_id" value="<?=$selected_group_id?>">
              <input type="hidden" name="reply_to_message_id" id="reply_to_message_id" value="">

              <input multiple type="file" name="files[]" id="files_to_upload" accept="<?=@implode(",",im_get_allowed_attachment_types())?>" style="display:none;">

              <button   name="file_upload_btn" id="file_upload_btn"   class="btn  mt-2  ms-1 "><i class="bi bi-paperclip"></i></button>
              <input type="text"  id="content_fld" name="content_fld"  placeholder="Type a message"  class="mt-2"/>
              <button   id="thumbs_up_btn" name="thumbs_up_btn"  value="thumbs up" class="btn btn-outline-primary mt-2  ms-1 "><i class="bi bi-hand-thumbs-up"></i></button>

              <?php
              $emojis = im_get_emojis();
              $emoji_names = array_keys($emojis);
              ?>


              <div class="dropdown dropup">
                <button id="emoji_btn" name="emoji_btn"  value="emoji" class="btn btn-outline-primary mt-2  ms-1 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="bi bi-emoji-expressionless"></i>
                </button>
                <ul class="dropdown-menu">
                  <?php  $emojis = im_get_emojis();
                  $emoji_names = array_keys($emojis);
                  for ($cnt = 0; $cnt < count($emoji_names); $cnt= $cnt+2): ?>
                    <?php
                      $emoji_name1 = isset($emoji_names[$cnt]) ? $emoji_names[$cnt] : '';
                      $emoji_value1 = $emoji_name1 ? $emojis[$emoji_name1] : '';

                      $emoji_name2 = isset($emoji_names[$cnt+1]) ? $emoji_names[$cnt+1] : '';
                      $emoji_value2 = $emoji_name2 ? $emojis[$emoji_name2] : '';
                    ?>
                    <li>
                      <div style="display: flex; justify-content: space-around;">
                        <?php if($emoji_name1): ?>
                          <a title="<?=im_get_emoji_title($emoji_name1)?>" class="dropdown-item link-primary emoji-item" href="#" data-emoji="<?=$emoji_value1?>"><i  class="bi bi-<?=$emoji_name1?> im-emoji-icon"></i></a>
                        <?php endif; ?>
                        <?php if($emoji_name2): ?>
                          <a title="<?=im_get_emoji_title($emoji_name2)?>" class="dropdown-item link-primary  emoji-item" href="#" data-emoji="<?=$emoji_value2?>"><i  class="bi bi-<?=$emoji_name2?> im-emoji-icon"></i></a>
                        <?php endif; ?>

                      </div>
                    </li>

                  <?php endfor;?>
                </ul>
              </div>


              <button   id="send_message_btn" name="send_message_btn"  value="send message" class="btn btn-outline-primary mt-2  ms-1 "><i class="bi bi-arrow-right"></i></button>

            </div>


          </div>


        </div>
<!-- desktop only -->
        <div class="im-users-container d-none d-sm-block"  >
          <h6 class="mb-3   card-subtitle" >Recent Chats</h6>
          <?=$user_and_group_list_block?>



          <div  style=" position: absolute; right:0px; bottom:0px; width: 30%; min-height: 65px;  ">
            <input class="mt-4 ms-4 me-2" type="checkbox" name="redirect_im_alert" id="redirect_im_alert"   value="1"   <?=get_redirect_im_alert() == VALUE_YES ? 'checked': '' ?>  /> Select sender when a message arrives
          </div>

        </div>



      </div>
    </div>
