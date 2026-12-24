

<script >
	var name_rules = "<?= $this->config->item('callback_result_tag_name_rules'); ?>";


</script>

<div class="pagetitle">
	<h1>Callback Result Tags</h1>
</div>

<p class="mb-2 mt-4 text-muted">Enter a new callback result tag name into the text field and click Add. </p>
<?php echo form_open(base_url('admin/callback_result_tag/add/'), 'class="row mb-4 needs-validation" novalidate'); ?>
		<div class="col-sm-6 ">
			<input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name')?>"
				onblur="crm.util.validate_input(this, 'name')"
			/>
			<?=info_box("info_name", '') ?>
			<div class="clearfix"></div>
			<?=error_box("check_name", form_error('name')) ?>
		</div>
		<div class="col-sm-6">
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
	                        <th scope="col">Name </th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $callback_result_tag):?>
													<tr>
		                        <td><?=$callback_result_tag->name ?></td>

														<td>
															<a href="#" title="Delete" class="delete_btn" id="delete_btn_<?=$callback_result_tag->id?>"><i  class="bi bi-trash ms-2 "></i></a>
        										</td>
		                      </tr>
												<?php endforeach; ?>

	                    </tbody>
	                  </table>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div>

	          </div>
	        </div><!-- End Left side columns -->

	        </div><!-- End Right side columns -->


	    </section>
