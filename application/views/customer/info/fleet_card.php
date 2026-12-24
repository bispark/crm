<div class="card">
  <div class="card-body">

    <h5 class="card-title">Fleet </h5>

    <ul class="list-group">
      <?php
       $total_fleet_types = count($brand_and_fleets);
      ?>
      <?php foreach ($brand_and_fleets as $arr): ?>

          <li class="list-group-item d-flex justify-content-between align-items-center">
              <img src="<?=IMAGE_URL?>vehicles/<?=strtolower( $arr['brand'])?>-50.png" alt="" >
              <span class="small pt-2" style="padding-left:5rem!important"><?=$arr['fleet']?></span>
          </li>

      <?php endforeach;?>

      <?php if ( $total_fleet_types == 0): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center bg-danger">
            No fleets found.
        </li>
      <?php endif; ?>


    </ul>

  </div>
</div>
