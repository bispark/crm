<section class="section">
      <div class="row">

        <div class="col-lg-12">
          <?php if (empty($brand_assoc)): ?>
            <div class="mt-4" >
              <?php show_info("No records found.") ?>
            </div>
          <?php endif; ?>
          <div class="card">
            <div class="card-body">

              <?php foreach ($brand_assoc as $brand=>$category_assoc): ?>
                <?php if (!empty($category_assoc)): ?>
                  <h5 class="card-title"><?=$brand?></h5>
                  <div class="list-group">
                  <?php foreach ($category_assoc as $product_category=>$part_assoc): ?>
                    <div class="list-group-item list-group-item-action">
                      <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-2"><?=$product_category?></h6>
                        <small><?=$brand_category_totals_assoc[$brand.$product_category]?></small>
                      </div>
                      <?php foreach ($part_assoc as $part=>$qty): ?>
                        <small class="text-muted"><?=$part?> (<?=$qty?>)</small><br>
                      <?php endforeach; ?>
                    </div>
                  <?php endforeach; ?>
                  <div class="list-group-item list-group-item-action " >
                    <div class="d-flex w-100 justify-content-between">
                      <small class="mb-1">Total</small>
                      <small><?=$brand_totals_assoc[$brand]?></small>

                    </div>
                  </div>

                </div>
                <?php endif;  ?>
              <?php endforeach; ?>


            </div>
          </div>


<?php /*
          <div class="card" >
            <div class="card-body">
              <h5 class="card-title">Volvo</h5>


              <div class="list-group">
                <div class="list-group-item list-group-item-action">
                  <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-2">ECU</h6>
                    <small>4</small>

                  </div>
                  <small class="text-muted">WAEC(11)</small><br>
                  <small class="text-muted">WAEC(11)</small>

              </div>
                <div class="list-group-item list-group-item-action " >

                <div class="d-flex w-100 justify-content-between">
                  <h6 class="mb-2">ICL</h6>
                  <small>4</small>

                </div>
                  <small class="text-muted">WAEC(11)</small><br>
                  <small class="text-muted">WAEC(11)</small>
                </div>

                <div class="list-group-item list-group-item-action " >
                  <div class="d-flex w-100 justify-content-between">
                    <small class="mb-1">Total</small>
                    <small>10</small>

                  </div>
                </div>

              </div><!-- End List group Advanced Content -->
            </div>
          </div> */ ?>





        </div>

      </div>
    </section>
