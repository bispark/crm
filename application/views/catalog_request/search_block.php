


<section class="section ">

        <div class="card ">
          <div class="card-body">

						<form action="<?=site_url('catalog_request/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
    						<div class="row  mt-4 mb-2">
        							<div class="col-lg-6 col-12  d-flex align-items-center">

        								<input type="text" name="search_text" placeholder="Search" class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>
                        <?php /*

                        <button type="submit" name="search_btn" title="Search" class="crm-search-button"><i class="bi bi-search"></i></button>
        						    <?php if($search_text || $date_from_dmy || $date_to_dmy) :?>
        						      <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
        						    <?php endif;?>
                        */ ?>
        						</div>
                    <?php /*

                    <div class="col-lg-6 col-12 form-check mt-1 ">
                       <input class="form-check-input" type="checkbox" id="hide_non_stannp_catalog_requests" value="<?=Settings::CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS?>"  <?=$hide_non_stannp_catalog_requests == VALUE_YES ? 'checked': ''?> >
                       <label class="form-check-label" for="hide_non_stannp_catalog_requests">
                         Hide Non-Stannp catalogue requests.
                       </label>
                     </div>
                     */ ?>

        						<div class="  mt-2 text-muted">Search by company, customer/enquiry number, address, template name...</div>
    						</div>

                <div class="row  mt-4 mb-2">
                  <label for="date_from_dmy" class="col-sm-2 col-form-label">Date Range:</label>
                  <div class="col-8 col-sm-2 ">
                    <input type="date" name="date_from_dmy" id="date_from_dmy"  value="<?=get_date_formatted_ymd($date_from_dmy)?>" class="my-2 my-sm-0 form-control"  >
                  </div>
                  <div class="col-8 col-sm-2 ">
                    <input type="date" name="date_to_dmy" id="date_to_dmy" value="<?=get_date_formatted_ymd($date_to_dmy)?>" class="my-2 my-sm-0 form-control"  >
                  </div>

                  <div class="col-sm-2">
                     <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                     <?php if($search_text || $date_from_dmy || $date_to_dmy) :?>
                       <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                     <?php endif;?>
                  </div>
                </div>

                <div class="row  mt-4 mb-2">
                  <div class="col-lg-6 col-12 form-check mt-1 ">
                     <input class="form-check-input" type="checkbox" id="hide_non_stannp_catalog_requests" value="<?=Settings::CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS?>"  <?=$hide_non_stannp_catalog_requests == VALUE_YES ? 'checked': ''?> >
                     <label class="form-check-label" for="hide_non_stannp_catalog_requests">
                       Hide Non-Stannp catalogue requests.
                     </label>
                   </div>
                </div>


						</form>


</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
