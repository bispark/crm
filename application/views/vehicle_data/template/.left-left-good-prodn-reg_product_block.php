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

<table   align="center"  width="100%"  style=""  cellpadding="10" border="0" cellspacing="0"  >
  <tr>
    <td style="text-align: left; " >
        <a href="<?=$product->url ? $product->url : '#' ?>">
          <img  style="max-width: 100%; min-width:130px;" src="<?=get_large_product_image_url_for_product($product)?>" />
        </a>

    </td>
    <td style=" width: 60%;  text-align: left;"> <!-- 70% -->
      <div style="border:1px solid grey; padding:20px;font-weight:bold;">
        <p>CV Electronics Product Information</p>

          <?=$product->description?>
        <br><br>
        <?php if ($product->services): ?>
          <?=$product->services?> <br><br>
        <?php endif; ?>
        <?php if ($product->url): ?>
          <a href="<?=$product->url ? $product->url : '#' ?>"><?=$product->url?> </a><br>
        <?php endif; ?>
      </div>
    </td>
  </tr>
</table>

<?php /*
<div  style="display: flex; flex-wrap: wrap;">
  <div style="text-align: center; width:300px;">
    <a href="<?=$product->url ? $product->url : '#' ?>">
      <img  style="width:200px;" src="<?=get_large_product_image_url_for_product($product)?>" />
    </a>
  </div>
  <div style="text-align: left; width:400px; margin-left: 30px; border:1px solid black; padding:20px;">
    <b>
      <p>CV Electronics Product Information</p>

        <?=$product->description?>
      <br><br>
      <?php if ($product->services): ?>
        <?=$product->services?> <br><br>
      <?php endif; ?>
      <?php if ($product->url): ?>
        <a href="<?=$product->url ? $product->url : '#' ?>"><?=$product->url?> </a><br>
      <?php endif; ?>
    </b>

  </div>
</div>

<table   align="center"  width="100%"  style=""  cellpadding="50" border="0" cellspacing="0"  >
  <tr>
    <td style="text-align: left; width:200px;" >
        <a href="<?=$product->url ? $product->url : '#' ?>">
          <img  style="width:200px;" src="<?=get_large_product_image_url_for_product($product)?>" />
        </a>

    </td>
    <td style="text-align: left; width:400px;">

      <table border="1" cellpadding="20"><tr><td >

        <b>
          <p>CV Electronics Product Information</p>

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
*/ ?>
