

<script >
	var text_rules = "<?= $this->config->item('chatgpt_prompt_direction_text_rules'); ?>";


</script>

<div class="pagetitle">
	<h1>ChatGPT Prompt Directions</h1>
</div>

<p class="mb-2 mt-4 text-muted">Enter a new ChatGPT prompt direction into the text field and click Add. </p>
<?php echo form_open(base_url('admin/chatgpt_prompt_direction/add/'), 'class="row mb-4 needs-validation" novalidate'); ?>
		<div class="col-sm-6 ">
			<textarea  name="text" id="text" class="form-control"  value=""
				onblur="crm.util.validate_input(this, 'text')"
			/><?=set_value('text')?></textarea>
			<?=info_box("info_text", '') ?>
			<div class="clearfix"></div>
			<?=error_box("check_text", form_error('text')) ?>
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
	                        <th scope="col">Prompt Direction </th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $chatgpt_prompt_direction):?>
													<tr>
		                        <td><?=nl2br($chatgpt_prompt_direction->text) ?></td>

														<td>
															<a href="#" title="Delete" class="delete_btn" data-id="<?=$chatgpt_prompt_direction->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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
