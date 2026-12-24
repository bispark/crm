<style>
.scrollable-content {
     max-height: 350px; /* Set a maximum height */
     overflow-y: auto; /* Enable vertical scrolling */
 }
</style>
<?php if($n_recommendations > 0 || !empty($unused_subcategory_urls)): ?>

<div class="card info-card revenue-card shadow" >
  <div class="card-body scrollable-content"  >
      <h5 class="card-title text-nowrap" >Recommendations</h5>



      <div class="row">


          <div class="col-lg-12">
            <?php if(!empty($unused_subcategory_urls)): ?>
                  <h5 class="card-title">Never Used Product Groups</h5>
                  <div class="d-flex align-items-center">
                  <?php foreach ($unused_subcategory_urls as $subcategory_url): ?>
                    <a class="p-2" href="<?=$subcategory_url->url?>" target="_blank"><?=$subcategory_url->subcategory_name?></a>&nbsp;
                  <?php endforeach; ?>
                 </div>

            <?php endif; ?>
          <?php if($n_recommendations > 0): ?>
              <p class="crm-field-info-text mt-3 mb-0">Following are based on customer logged fleet information.</p>
              <?php foreach ($vehicle_type_product_assoc as $vehicle_type => $products): ?>
                <?php if(empty($products)): ?>
                  <?php continue; ?>
                <?php endif; ?>
                <h5 class="card-title"><?=$vehicle_type?></h5>

                <?php foreach ($products as $product):?>
                  <div class="card mb-3">
                    <div class="row g-0">
                      <div class="col-md-4">
                        <img src="<?=get_product_image_url_for_product($product)?>" class="img-fluid rounded-start" style="width:<?=$this->config->item('product_image_width')?>px;" alt="<?=$product->part_number?>">
                      </div>
                      <div class="col-md-8">
                        <div class="card-body">
                          <h5 class="card-title"><?= ucfirst_null($product->name)?> (<?=$product->part_number?>)</h5>
                          <p class="card-text"><?= ucfirst_null($product->description)?> </p>
                          <p class="card-text">Price: Price: <?= number_format($product->price, 2)?></p>
                          <p class="d-flex justify-content-start align-items-center">
                            <a href="<?=$product->url?>" target="_blank" >
                              <?=$product->url?>
                            </a>
                            <a href="#"  onclick="navigator.clipboard.writeText('<?=$product->url?>'); return false;">
                              <i style=" margin-left:10px" class="bi bi-clipboard"></i>
                            </a>
                         </p>

                        </div>
                      </div>
                    </div>
                  </div> <!--end of card -->

                <?php endforeach; ?>
              <?php endforeach; ?>
          <?php endif; ?>

          </div> <!--end of column -->

  </div> <!-- end of row -->
</div> <!-- end of card body -->
</div> <!-- end of card -->
<?php endif; ?>
