
<?php
/*
$btn_cont = '<a style="background-color: green;
color: white;
padding: 15px 25px;
font-size: 19px;
text-align: center;
text-decoration: none;
display: inline-block;" href="'.($product->url ? $product->url : '#').'" target="_blank" >Know More »</a>';

*/
 ?>
<table role="presentation" style="border:2px solid  lightgrey; padding: 15px;"  width="99%" cellpadding="0" border="0" cellspacing="0" style="border-collapse:collapse;" >
  <tbody>
    <tr >
      <td style="color: green; text-align: center; font-size: 38px; text-decoration: underline;font-style: italic;">
        <?=$product->name?>
      </td>
      <td style="font-weight:bold; padding-left: 20px; ">

        <?=isset($product_description_passage)? $product_description_passage: '' ?>

      </td>

    </tr>

    <tr>
      <td width="30%" style="text-align: center;">
        <a href="<?=$product->url ? $product->url : '#' ?>">
        <img src="<?=site_url('auth/product_large/'.$product->part_number)?>"  style="border-radius: 10%;" alt="<?=$product->name?>">
       </a>
      </td>
      <td width="70%" style="color: red; padding-left: 20px;">
        <br>
        <?= isset($product_faults) ? $product_faults : '' ?>

        <br><br>
          <a href="<?=$product->url ? $product->url : '#'?>" ><img src="<?=IMAGE_URL.'learn-more-150.png'?>" alt="learn more"/></a>
        <br><br>
      </td>
    </tr>

    <tr>
      <td colspan="2" style="color: white; background:green; padding:10px; text-align:center;">
        <span style="font-size: 19px;">Fully Remanufactured.  &#163; <?=number_format($product->price, 2)?> + VAT. 24 Months Warranty.</span>

        </td>

      </tr>
    </tbody>
  </table>
