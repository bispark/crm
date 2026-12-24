<div class="card">
  <div class="card-body">
    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title">Collections </h5>
      <?php /*
        <a type="button" target="_blank" href="<?=$order_view_url."new?user=".$customer->id?>" class="btn btn-primary">+ New Order</a>


        <a type="button" target="_blank" href="<?=$order_view_url?>" class="btn btn-primary">+ New Order</a>
        */ ?>
          <a type="button"  href="#" class="btn btn-primary create_new_order_btn" data-customer_id="<?=$customer->id?>">+ New Order</a>
    </div>
    <div class=" d-flex justify-content-between align-items-center mb-3 ">
      <div class="text-muted me-3">It may take about 60 seconds for the collection stats to refresh  after you create a new order. </div>
      <a  href="<?=site_url('customer/details/'.$customer->id)?>" class="btn btn-outline-primary " ><i class="bi bi-bootstrap-reboot"></i></a>
    </div>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between align-items-center">
          <a target="_blank" href="<?=$order_view_url."?open&notdraft&user=".$customer->id?>">Open Orders</a>
          <span class="small pt-2 ps-1"><?=$open_collections?></span>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center">
          <a target="_blank" href="<?=$order_view_url."?user=".$customer->id?>">All Orders</a>
          <span class="small pt-2 ps-1"><?=$open_collections + $closed_collections?></span>
      </li>

    </ul>
  </div>
</div>
