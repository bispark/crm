<p>Vehicle Details</p>
<p>
  <?php if (isset($make) && $make): ?>
      <b>Make:</b> <?=$make?> <br>
  <?php endif; ?>
  <?php if (isset($model) && $model): ?>
      <b>Model:</b> <?=$model?> <br>
  <?php endif; ?>
  <?php if (isset($vrm) && $vrm): ?>
      <b>Reg (VRM):</b> <?=$vrm?> <br>
  <?php endif; ?>
  <?php if (isset($euro_status) && $euro_status): ?>
      <b>Euro Status:</b> <?=$euro_status?> <br>
  <?php endif; ?>
</p>



<table   align="center"  width="100%"  style=""  cellpadding="50" border="0" cellspacing="0"  >
  <tr>
    <td style="text-align: left; width:200px;" >
        <a href="<?=$product->url ? $product->url : '#' ?>">
          <img  src="<?=get_large_product_image_url_for_product($product)?>" />
        </a>
        <?php /*
        <?=$product->description?>
        */ ?>
    </td>
    <td style="text-align: left;">

      <table border="1" cellpadding="20"><tr><td >

        <b>
          <p>CV Electronics Product Information</p>
          <?php /*
          <?=$product->name?>
          */ ?>
            <?=$product->description?>
          <br><br>
          <?php if ($product->services): ?>
            <?=$product->services?> <br><br>
          <?php endif; ?>
          <?php if ($product->url): ?>
            <a href="<?=$product->url ? $product->url : '#' ?>"><?=$product->url?> </a><br>
          <?php endif; ?>
        </b>
     </td></tr></table>

    </td>
  </tr>

</table>
