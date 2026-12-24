


<section class="section ">

        <div class="card ">
          <div class="card-body">

						<form action="<?=site_url('call_log/index/'.$call_id_arg.'/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						<div class="row  mt-4 mb-2">


							<div class="col-lg-6 col-12  d-flex align-items-center">

								<input type="text" name="search_text" placeholder="Search" class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>
						    <button type="submit" name="search_btn" title="Search" class="crm-search-button"><i class="bi bi-search"></i></button>
						    <?php if($search_text) :?>
						      <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
						    <?php endif;?>
                <input type="hidden" name="form_name" value="search_form" />



						</div>
						<div class="  mt-2 text-muted">Search by Contact name/phone, Agent name, Tags, Summary.</div>



						</div>
						</form>


</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
