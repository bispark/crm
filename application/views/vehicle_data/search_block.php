
<section class="section ">

        <div class="card mt-4" >
          <div class="card-body" style="padding-top:20px;">

            <form action="<?=site_url('vehicle_data/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

              <div class="row mb-3">
                <label for="search_text" class="col-sm-2 col-form-label"></label>
    						<div class="col-lg-6 col-12  d-flex align-items-center">
                  <input type="text" name="search_text" placeholder="Search by registration number or chassis number." class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>
                </div>
                <div class="col-sm-2">
                   <button type="submit" name="reg_lookup"  value="reg_lookup" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                   
                </div>

             </div> <!--end of row -->

              <div class="row ">
                  <label for="date_from_dmy" class="col-sm-2 col-form-label">Find Parts:</label>
                  <div class="col-8 col-sm-2 ">

                    <select name="filter_make" id="filter_make" class="form-select my-2 my-sm-0" aria-label="">
                      <?php if(!$filter_make): ?>
                        <option selected disabled >Make</option>
                      <?php endif; ?>
                      <?php foreach ($makes as $make): ?>
                        <option  value="<?=$make?>" <?=$filter_make == $make ? "selected" : ""?>><?=$make?></option>
                      <?php endforeach; ?>

                    </select>

                  </div>
                  <div class="col-8 col-sm-2 ">
                    <select name="filter_model" id="filter_model" class="form-select my-2 my-sm-0" aria-label="">
                      <?php if(!$filter_model): ?>
                        <option selected disabled>Model</option>
                      <?php endif; ?>
                      <?php foreach ($models as $model): ?>
                        <option  value="<?=$model?>" <?=$filter_model == $model ? "selected" : ""?>><?=$model?></option>
                      <?php endforeach; ?>

                    </select>
                  </div>
                  <div class="col-8 col-sm-2 ">
                    <select name="filter_year" id="filter_year" class="form-select my-2 my-sm-0" aria-label="">
                      <?php if(!$filter_year): ?>
                        <option selected disabled>Year</option>
                      <?php endif; ?>
                      <?php foreach ($years as $year): ?>
                        <option  value="<?=$year?>" <?=$filter_year == $year ? "selected" : ""?>><?=$year?></option>
                      <?php endforeach; ?>

                    </select>
                  </div>
                  <div class="col-sm-2">
                     <button type="submit" name="make_model_year" value="make_model_year" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if( $filter_make || $filter_model || $filter_year): ?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                      <?php endif; ?>
                  </div>
              </div>  <!--end of row -->



						</form>





          </div> <!-- end of card body -->
        </div> <!-- end of card -->

</section>
