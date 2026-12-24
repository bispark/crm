
<?php if($im): ?>
<style>
  #im_alert_cont img{width:50%;}
</style>
<div style="position:fixed; bottom:30px;right:30px;max-height: 300px; overflow:auto;"  >
  <div style="width:50vw; min-width:24rem;" class="alert alert-warning  alert-dismissible fade show" role="alert">

      <h6 >
        <img  style="width:30px;" src="<?=get_profile_image_url($im->user_id)?>" alt="avatar"/>
        <?=ucwords_null($im->sender_full_name)?>
      </h6>



      <div style="padding-left: 30px;">

          <p id="im_alert_cont" class="mt-3">
            <?php  $original_file_names_array = @explode(",", $im->original_file_names); ?>
            <?php for ($i =  0; $i < count($original_file_names_array); $i++):?>
              <?php $original_file_name =  $original_file_names_array[$i];
                $encoded_file_name = im_get_file_name_from_original($original_file_names_array, $im->id, $i);
              ?>
              <?=im_get_attachment_icon($encoded_file_name)?>


              <?php if($original_file_name): ?>

                <span class="mt-5"><?=$original_file_name?> </span>
                <a class="float-end" href="<?=site_url('auth/im_file/'.$im->id.'/'.$i)?>"><i class="bi bi-download "></i> </a>
                <br/>
                <br/>
              <?php endif; ?>


           <?php endfor;?>

            <?php if($im->content): ?>
              <?php if($im->original_file_names): ?>
                <hr>
              <?php endif;?>
              <?=substr(im_decode($im->content), 0, 80)?>...
            <?php endif; ?>
         </p>



      <p class="mb-0 text-end">
        <button   onclick="im_set_message_thumbs_up(<?=$im->id?>)"  name="thumbs_up_btn"  value="thumbs up" class="btn btn-sm btn-outline-primary"><i class="bi bi-hand-thumbs-up"></i></button>
        <?php $alert_redirect_url = $im->to_group_id ? 'group/'.$im->to_group_id : 'user/'.$im->user_id; ?>
        <button class="btn btn-sm btn-outline-primary"  onclick='window.location.href="<?=site_url("im/index/".$alert_redirect_url)?>"'><i  class="bi bi-arrow-up-right "></i></button>
      </p>

  </div>
    <button  onclick="im_set_message_read(<?=$im->id?>)" type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
<?php endif;?>
