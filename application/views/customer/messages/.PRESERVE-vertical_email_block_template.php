
<?php


?>


  <table   align="center"  width="100%"   cellpadding="0" border="0" cellspacing="0"  >
    <tbody>
      <?php if (!empty($email_blocks)): ?>
        <?php foreach ($email_blocks as $email_block): ?>
          <?php
          $email_block_img_width =  $email_block->image_width;
          if(!$email_block_img_width) {
            $email_block_img_width = $this->config->item('email_block_image_width');
          }
           ?>
          <tr>
            <td style="text-align: center;" >
                <a href="<?=$email_block->url ? $email_block->url : '#' ?>">
                  <img  style="width:<?=$email_block_img_width?>px; max-width:<?=$email_block_img_width?>px;"  src="<?=get_email_block_image_url_for_email_block($email_block)?>"  alt="<?=$email_block->name?>">
                </a>
            </td>
          </tr>
          <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
