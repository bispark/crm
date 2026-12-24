<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">


						<form action="<?=site_url('enquiry/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						<div class="row  mt-4">


							<div class="col-lg-6 col-12  d-flex align-items-center">

								<input type="text" name="search_text" placeholder="Search" class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>
						    <button type="submit" name="search_btn" title="Search" class="crm-search-button"><i class="bi bi-search"></i></button>
						    <?php if($search_text) :?>
						      <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
						    <?php endif;?>



						</div>
						<div class="  mt-2 text-muted">Search by customer number, company, contact name, phone, postcode, Reg Number...</div>



						</div>
						</form>


</div> <!-- end of card body -->
</div> <!-- end of card -->


</div> <!--end of row-->


</section>
