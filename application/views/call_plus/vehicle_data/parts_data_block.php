
<div class="row">
  <div class="col-12" >
      <?php if (empty($product_categories)): ?>
    <div class="card recent-sales overflow-auto" >
      <?php !$reg_followup_filter_make && !$reg_followup_filter_model  && !$reg_followup_filter_year   ? show_info("Select make, model and year.") :
      show_info("No records found. Input a valid VRM/VIN number or select a make, model and year.")
      ?>
    </div>
      <?php else: ?>

          <div class="card">
          <div class="card-body">
            <h5 class="card-title">CV Electronics Parts</h5>
            <?php if(empty($product_categories)): ?>
                 <p>None found or categories from excluded line items / parts are not shown.</p>
            <?php else: ?>
              <ul class="list-group">
                <?php foreach ($product_categories as $category): ?>
                  <li class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                      <a target="<?= isset($link_taget)? $link_taget : ''?>" href="<?=site_url('vehicle_data/cve_parts/'.fix_empty_arg($reg_followup_filter_make).'/'.fix_empty_arg($reg_followup_filter_model).'/'.fix_empty_arg($reg_followup_filter_year).'/'.fix_empty_arg($category).'/any')?>"><?=$category?> </a>

                      <div>
                        <?php if (isset($cat_subcat_assoc[$category])): ?>
                          <?php foreach ($cat_subcat_assoc[$category] as $subcategory): ?>
                            <a  target="<?= isset($link_taget)? $link_taget : ''?>"  href="<?=site_url('vehicle_data/cve_parts/'.fix_empty_arg($reg_followup_filter_make).'/'.fix_empty_arg($reg_followup_filter_model).'/'.fix_empty_arg($reg_followup_filter_year).'/'.fix_empty_arg($category).'/'.fix_empty_arg($subcategory))?>"><?=$subcategory?> </a>
                          <?php endforeach; ?>
                        <?php endif; ?>
                     </div>


                      <?php if (isset($category_popular_part_assoc[$category])): ?>
                        <?php
                        $code = $category_popular_part_assoc[$category]->part_number;
                        $count = $category_popular_part_assoc[$category]->total_quantity;
                        if(isset($part_number_product_assoc[$code])) {
                          $product = $part_number_product_assoc[$code];
                        }

                        ?>

                        <div>
                          <img alt="product" style="width:96px;" src="<?=get_product_image_url_for_product($product)?>" /><br/>
                          <small><?= $code.'&nbsp;&nbsp;' .'('.$count.')'?> </small>
                        </div>

                      <?php endif; ?>
                    </div>


                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div> <!-- end of card body -->
        </div> <!-- end of card -->






    <?php endif; ?>


  </div><!-- End Recent Sales col -->


</div> <!-- end of row -->
