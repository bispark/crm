

<?php
$img_width = $this->config->item("short_message_image_width");
$img_height = $this->config->item("short_message_image_height");
 ?>


<div class="container text-center">
  <div class="row align-items-start">
    <?php foreach ($short_message_attachments as $short_message_attachment):?>

      <?php if($short_message_attachment->file_name): ?>
        <div class="col">

          <?php $thumbnail_url = get_content_type_thumbnail_url($short_message_attachment->content_type);
            $max_width = isset($image_width) && $image_width > 0 ? $image_width."px" : $img_width."px";
            if(!$thumbnail_url) { //it is ah image
              $thumbnail_url = get_sm_attachment_url( $short_message_attachment);
              $max_width = '90%';
            }

            ?>
            <img  style="width:<?=$max_width?>;"
            src="<?=$thumbnail_url?>"
            alt ="file <?=$short_message_attachment->file_name?>" /> <br>

        </div> <!-- end of col -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <a href="<?=get_sm_attachment_url( $short_message_attachment)?>"><i class="bi bi-download"></i></a>
          <?php if($short_message_attachment->uploaded_order_id): ?>
            <a target="_blank" href="<?=get_order_view_url().$short_message_attachment->uploaded_order_id?>">
              <i class="bi bi-check"></i><?=$short_message_attachment->uploaded_order_id?>
            </a>
          <?php else: ?>
            <a data-short_message_attachment_id = "<?=$short_message_attachment->id?>" class="edit_uploaded_order_id_btn" href="#">Upload to Fixably</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
  <?php endforeach; ?>

  </div>
</div>
