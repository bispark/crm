<section class="section">
      <div class="row">


        <div class="col-lg-12">
          <?php if (empty($products)): ?>
            <div class="mt-4" >
            <?php show_info("No recommendations for now!") ?>
            </div>
          <?php endif; ?>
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
                      <p class="card-text">Price: <?= number_format($product->price, 2)?></p>
                      <?php if($product->is_repair == VALUE_YES):?>
                          <?php if($product->url): ?>
                            <a href="<?=$product->url?>" target="_blank">Repair &nbsp;</a>
                          <?php else: ?>
                          Repair &nbsp;
                         <?php endif ?>
                      <?php endif; ?>
                      <?php if($product->is_exchange == VALUE_YES):?>

                        <?php if($product->url): ?>
                          <a href="<?=$product->url?>" target="_blank">Exchange &nbsp;</a>
                        <?php else: ?>
                        Exchange &nbsp;
                       <?php endif ?>

                      <?php endif; ?>
                      <?php if($product->is_new == VALUE_YES):?>
                        <?php if($product->url): ?>
                          <a href="<?=$product->url?>" target="_blank">New</a>
                        <?php else: ?>
                          New
                       <?php endif ?>
                      <?php endif; ?>


                    </div>
                  </div>
                </div>
              </div>
        <?php endforeach; ?>



        </div> <!--end of column -->

      </div>
</section>
