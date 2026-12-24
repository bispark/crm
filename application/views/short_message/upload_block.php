

<?php
$img_width = $this->config->item("short_message_image_width");
$img_height = $this->config->item("short_message_image_height");
 ?>

<?php for ($index = 0; $index <=2; $index++): ?>

  <?php $has_sm_image = isset($short_message_attachments[$index]); ?>

  <div class="row mb-3">
    <label for="image_<?=$index?>" class="col-md-4 col-lg-3 col-form-label">Image (<?=$index?>):</label>
    <div class="col-md-8 col-lg-9">
      <?php if ($has_sm_image): ?>
        <img style="width:<?=$img_width?>px;"
        src="<?=get_sm_attachment_url( $short_message_attachments[$index])?>" alt="mms image (<?=$index?>)" >
        <div class="pt-2">
          <a href="#" class="btn btn-danger btn-sm delete_sm_attachment_btn"  data-short_message_attachment_id ="<?=$short_message_attachments[$index]->id?>"  title="Remove image"><i class="bi bi-trash"></i></a>
        </div>

      <?php else: ?>

        <input  name="image_<?=$index?>" id="image_<?=$index?>"  type="file" accept="image/gif, image/jpeg,image/png" />
        <?=info_box("info_image_$index", '') ?>
        <div class="help-block"><?=get_valid_short_message_attachment_instruction($img_width, $img_height)?></div>
      <?php endif; ?>

    </div>
  </div>
<?php endfor; ?>
