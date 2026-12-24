<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('core_product/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

                  <div class="row">
                      <label for="filter_core_product_group_id" class="col-sm-2 col-form-label">Core Product Group</label>
                      <div class="col-sm-3 ">
                        <select name="filter_core_product_group_id" id= "filter_core_product_group_id"  class="form-select" aria-label="" class="my-2 my-sm-0 form-control">
                          <option  value="" <?= !$filter_core_product_group_id ? "selected" : ""?>>All </option>
                          <?php foreach ($core_product_groups as $core_product_group): ?>
                            <option  value="<?=$core_product_group->id?>" <?=$filter_core_product_group_id == $core_product_group->id ? "selected" : ""?>><?=ucwords_null($core_product_group->name)?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div class="col-sm-3">
                        <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                        <?php if($filter_core_product_group_id) :?>
                          <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                        <?php endif;?>
                      </div>
                  </div> <!-- end of row -->

            </form>
            </div>
          </div>
      </div> <!--end of row-->
</section>
