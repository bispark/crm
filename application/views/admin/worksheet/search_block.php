<section class="section ">
    <?php /*  <div class="row"> */ ?>
        <div class="card ">
          <div class="card-body">


						<form action="<?=site_url('admin/worksheet/list_data/'.$worksheet->id)?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						<div class="row  mt-4">


							<div class="col-lg-6 col-12  d-flex align-items-center">

								<input type="text" name="search_text" placeholder="Search" class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>
						    <button type="submit" name="search_btn" title="Search" class="crm-search-button"><i class="bi bi-search"></i></button>
						    <?php if($search_text) :?>
						      <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
						    <?php endif;?>



						</div>
						<div class="  mt-2 text-muted">Search by <?=@implode(", ", $column_titles)?></div>



						</div>
						</form>


</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
