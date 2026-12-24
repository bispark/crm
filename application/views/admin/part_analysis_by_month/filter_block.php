
<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('admin/part_analysis_by_month/index/'.$part_group_type_id)?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

                  <div class="row">


                      <label for="filter_service_type" class="col-sm-1 col-form-label">Service Type</label>
                      <div class="col-8 col-sm-3 ">
                        <select name="filter_service_type" id= "filter_service_type"  class="form-select" aria-label="" class="my-2 my-sm-0 form-control">
                          <option  value="" <?= !$filter_service_type ? "selected" : ""?>> </option>
                          <?php foreach ($service_types as $service_type): ?>
                            <option  value="<?=$service_type?>" <?=$filter_service_type == $service_type ? "selected" : ""?>><?=ucwords_null($service_type)?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <label for="filter_year" class="col-sm-1 col-form-label">Year</label>
                      <div class="col-8 col-sm-2 ">
                        <select name="filter_year" id= "filter_year"  class="form-select" aria-label="" class="my-2 my-sm-0 form-control">
                          <option  value="" <?= !$filter_year ? "selected" : ""?>> </option>
                          <?php foreach ($years as $year): ?>
                            <option  value="<?=$year?>" <?=$filter_year == $year ? "selected" : ""?>><?=$year?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <label for="filter_month" class="col-sm-1 col-form-label">Month</label>
                      <div class="col-8 col-sm-2 ">
                        <select name="filter_month" id= "filter_month"  class="form-select" aria-label="" class="my-2 my-sm-0 form-control">
                          <option  value="" <?= !$filter_month ? "selected" : ""?>> All</option>
                          <?php foreach ($month_names_full as $month_number=>$month_name): ?>
                            <option  value="<?=$month_number?>" <?=$filter_month == $month_number ? "selected" : ""?>><?=$month_name?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>



                      <div class="col-8 col-sm-2">
                        <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                        <?php if($filter_service_type || $filter_year) :?>
                          <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                        <?php endif;?>
                      </div>


                 </div> <!-- end of row -->

            </form>
            </div>
          </div>
      </div> <!--end of row-->
</section>
