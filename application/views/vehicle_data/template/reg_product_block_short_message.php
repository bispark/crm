
Vehicle Details:
<?php if (isset($make) && $make): ?>
    Make: <?=$make?>

<?php endif; ?>
<?php if (isset($model) && $model): ?>
    Model: <?=$model?>

<?php endif; ?>
<?php if (isset($vrm) && $vrm): ?>
    VRM: <?=$vrm?>

<?php endif; ?>
<?php if (isset($euro_status) && $euro_status): ?>
    Euro Status: <?=$euro_status?>

<?php endif; ?>

CV Electronics Product Information:

<?=$product->description?>

<?php if ($product->services): ?>
  <?=$product->services?>

<?php endif; ?>

<?php if ($product->url): ?>
  <?=$product->url ?>
  
<?php endif; ?>
