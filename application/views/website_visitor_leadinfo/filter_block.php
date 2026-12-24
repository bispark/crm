<section class="section ">
    <?php /*  <div class="row"> */ ?>
        <div class="card ">
          <div class="card-body">
						<form action="<?=site_url('website_visitor_leadinfo/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						<div class="row  mt-4">

  							<div class="col-lg-8 col-12  d-flex align-items-center">

  								<input type="text" name="search_text" placeholder="Search by company, industry, customer number, country, phone, email..." class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>


  						</div>

						</div>
            <div class="row mt-4">
                <label for="filter_country" class="col-sm-2 col-form-label">Filter By Country:</label>
                <div class="col-lg-6 col-12 ">
                  <select name="filter_country" id= "filter_country"  class="form-select" aria-label="" >
                     <option  value="" <?=!$filter_country? "selected" : ""?>>All (<?=$all_count?>)</option>
                    <?php foreach ($countries as $country=>$count): ?>
                      <option  value="<?=$country?>" <?=$filter_country == $country ? "selected" : ""?>><?=$country?> (<?=$count?>)</option>
                    <?php endforeach; ?>
                  </select>
                </div>

            </div>
            <div class="row mt-4">
                <label for="date_from_dmy" class="col-sm-2 col-form-label">Date Range:</label>
                <div class="col-8 col-sm-3 ">
                  <input type="date" name="date_from_dmy" id="date_from_dmy"  value="<?=get_date_formatted_ymd($date_from_dmy)?>" class="my-2 my-sm-0 form-control"  >
                </div>
                <div class="col-8 col-sm-3 ">
                  <input type="date" name="date_to_dmy" id="date_to_dmy" value="<?=get_date_formatted_ymd($date_to_dmy)?>" class="my-2 my-sm-0 form-control"  >
                </div>
                <div class="col-sm-2">
                   <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                   <?php if($date_from_dmy || $date_to_dmy || $search_text || $filter_country) :?>
                     <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                   <?php endif;?>
                </div>
            </div>


						</form>
</div> <!-- end of card body -->
</div> <!-- end of card -->

<?php /*
</div> <!--end of row-->
*/ ?>


</section>
