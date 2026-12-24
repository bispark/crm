
<?php
$max_table_width = 735;
$spacing = 5;
$n_cols = count($email_blocks);

?>
<table cellpadding="0" width="100%;" border="0" cellspacing="0" style="min-width:100%;border-collapse:collapse;" >
<tbody><tr><td style="text-align: center;">


  <table   align="left"  width="<?=$max_table_width?>px;"   cellpadding="0" border="0" cellspacing="0" style="min-width:<?=$max_table_width?>px;border-collapse:collapse;" >
    <tbody>
      <tr>
        <?php if (!empty($email_blocks)): ?>
          <?php foreach ($email_blocks as $email_block): ?>
            <?php
            $email_block_img_width =  $email_block->image_width;
            if(!$email_block_img_width) {
              $email_block_img_width = $this->config->item('email_block_image_width');
            }
            $col_img_width = $email_block_img_width;
            if($n_cols > 1) {
              $col_img_width = intval( ($max_table_width - $spacing*$n_cols)/$n_cols);
            }
            ?>
            <td style="text-align: <?=$email_block->alignment?>;" >
                <a href="<?=$email_block->url ? $email_block->url : '#' ?>">
                  <img  style="width:<?=$col_img_width?>px; max-width:<?=$email_block_img_width?>px;"  src="<?=get_email_block_image_url_for_email_block($email_block)?>"  alt="<?=$email_block->name?>">
                </a>
            </td>
        <?php endforeach; ?>
        <?php endif; ?>

      </tr>
    </tbody>
  </table>



</td></tr></tbody></table>
