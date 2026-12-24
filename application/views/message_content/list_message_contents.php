

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Library ~ Message Contents</h1>
	</div>
	<button type="button" class="btn btn-primary edit_btn" data-id="">+ New Message Content</button>

</div>

<section class="section ">



				<?php if ( count($categories) > 0): ?>
        <div class="card mt-4" >
          <div class="card-body" style="padding-top:20px;">


             <form action="<?=site_url('message_content/index')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
               <div class="row">
                   <label for="filter_category" class="col-sm-3 col-form-label">Category</label>


									 <div class="col-10 col-sm-5 ">
				             <select name="filter_category" id= "filter_category"  class="form-select" aria-label="" >
											 	<option  value="" <?=!$filter_category? "selected" : ""?>>All </option>
								       <?php foreach ($categories as $category): ?>
				                 <option  value="<?=$category?>" <?=$filter_category == $category ? "selected" : ""?>><?=ucwords($category)?> </option>
				               <?php endforeach; ?>
				             </select>
									 </div>


                   <div class="col-sm-3">
                      <button type="submit" class="btn btn-outline-primary my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if($filter_category) :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
                      <?php endif;?>
                   </div>

               </div>
             </form>

          </div> <!-- end of card body -->
        </div> <!-- end of card -->
					<?php endif; ?>


	 </section>





    <?php show_flash_message()?>

		<section class="section dashboard">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <!-- Recent Sales -->
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>

												<?php show_info("No records found") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row my-3">

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>


													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "category");?>
													 <a href="<?= base_url('message_content/index').'/sort_col/category/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Category
													 </a>
													</th>




													<th scope="col">
														 Content
													</th>

													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $message_content):?>
													<tr>


														<td><?=ucwords_null($message_content->category) ?></td>
														<td>

															<?= get_truncated_text($message_content->text, 400)?>

															<a href="#"  data-message_content_id="<?=$message_content->id?>" class="copy_btn" <?php /*onclick="crm_copy('<?=$message_content->id?>')" */ ?>>
																<i style=" margin-left:10px" class="bi bi-clipboard"></i>
																<?php /*
																<input type="hidden" id="<?=$message_content->id?>" value="<?=$message_content->text?>" />
																*/ ?>
															</a>


														</td>

														<td>
															<a href="#" class="edit_btn" title="Edit" data-id="<?=$message_content->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>

																<a href="#" title="Delete" class="delete_btn" data-id="<?=$message_content->id?>"><i  class="bi bi-trash ms-2 "></i></a>

														</td>
		                      </tr>
												<?php endforeach; ?>

	                    </tbody>
	                  </table>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->







				</div><!-- End of row -->


	    </section>


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>

<?php /*
			<script>
function crm_copy(id) {
  var fld = document.getElementById(id);

  navigator.clipboard.writeText(fld.value);
}
</script>
*/ ?>
