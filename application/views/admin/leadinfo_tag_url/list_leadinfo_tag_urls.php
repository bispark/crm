

<script >
	var tag_rules = "<?= $this->config->item('leadinfo_tag_url_tag_rules'); ?>";
	var url_rules = "<?= $this->config->item('leadinfo_tag_url_url_rules'); ?>";

</script>

<div class="pagetitle">
	<h1>Leadinfo Tags</h1>
</div>

<p class="mb-2 mt-4 text-muted">Enter a new  tag name & url into the text fields and click Add. </p>
<?php echo form_open(base_url('admin/leadinfo_tag_url/add/'), 'class="row mb-4 needs-validation" novalidate'); ?>
		<div class="col-sm-4 ">
			<input type="text" placeholder="Tag" name="tag" id="tag" class="form-control"  value="<?=set_value('tag')?>"
				onblur="crm.util.validate_input(this, 'tag')"
			/>
			<?=info_box("info_tag", '') ?>
			<div class="clearfix"></div>
			<?=error_box("check_tag", form_error('tag')) ?>
		</div>
		<div class="col-sm-4 ">
			<input type="text" placeholder="URL" name="url" id="url" class="form-control"  value="<?=set_value('url')?>"
				onblur="crm.util.validate_input(this, 'url')"
			/>
			<?=info_box("info_url", '') ?>
			<div class="clearfix"></div>
			<?=error_box("check_url", form_error('url')) ?>
		</div>
		<div class="col-sm-4">
	  	<input type="submit" name="add"  value="Add" class="btn btn-primary  my-3 my-sm-0" />
		</div>

</form><!-- end of form open -->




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
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><?php /* <span>Showing <?=$total_rows?> records</span>*/ ?></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
	                        <th scope="col">Tag </th>
													<th scope="col">URL </th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $leadinfo_tag_url):?>
													<tr>
		                        <td><?=$leadinfo_tag_url->tag ?></td>
														<td><?=$leadinfo_tag_url->url ?></td>

														<td>
															<a href="#" title="Delete" class="delete_btn" data-id="<?=$leadinfo_tag_url->id?>"><i  class="bi bi-trash ms-2 "></i></a>
        										</td>
		                      </tr>
												<?php endforeach; ?>

	                    </tbody>
	                  </table>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div>

	          </div> <!--end of row -->
	        </div><!-- End Left side columns -->

				</div><!-- End of row -->


	    </section>
