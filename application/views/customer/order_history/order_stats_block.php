<div class="row ">

<div class="col-xl-12">
    <div class="row">
      <div class="col-lg-3">
        <div class="info-box card">
            <h3>Total Orders</h3>
          <p><?=$n_orders ?></p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Customer Score</h3>
          <p><?=$customer_score?></p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Performance</h3>
          <p><?=number_format($performance, 2) ?>%</p>
        </div>
      </div>
      <div class="col-lg-3">
          <div class="info-box card">
            <h3>Total Historical Spend</h3>
            <p>&#163; <?=number_format($spend,2)?></p>
          </div>
        </div>

    </div>



  </div> <!-- end of col -->
</div> <!--end of row -->
