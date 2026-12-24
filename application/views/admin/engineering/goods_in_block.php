<?php if(count($goods_in_repairs) > 0 || count($goods_in_warranty) > 0): ?>
<div class="card info-card revenue-card shadow">


  <div class="card-body">
    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title">Products Received Today </h5>
    </div>



    <?php if (count($goods_in_repairs) > 0): ?>
      <h5 class="card-subtitle mb-2 text-muted">Repairs</h5>
      <ul class="list-group">
        <?php  foreach ($goods_in_repairs as $part_number=>$arr): ?>
          <?php  $part_name =$arr[0];?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <?=$part_number. " (". $part_name .")"?>
            <span><?= $arr[1] ?></span>

          </li>
        <?php endforeach; ?>
      </ul>

    <?php endif; ?>

    <?php if (count($goods_in_warranty) > 0): ?>
      <h5 class="card-subtitle mb-2 mt-2 text-muted">Warranty</h5>
      <ul class="list-group">
        <?php foreach ($goods_in_warranty as $part_number=>$arr): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <?=$part_number. " (". $arr[0] .")"?>
            <span><?= $arr[1] ?></span>

          </li>
        <?php endforeach; ?>
      </ul>

    <?php endif; ?>



  </div> <!--end of card body -->

</div>
<?php endif; ?>
