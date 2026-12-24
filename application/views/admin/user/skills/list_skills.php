<script>
	var part_number_or_pattern_rules = "<?= $this->config->item('comma_separated_part_number_or_pattern_rules'); ?>";
</script>

<div class="pagetitle">
	<h1>Product Skills ~ <?=ucwords_null($user->first_name. " ".$user->last_name)?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/user')?>">Users</a></li>
			<li class="breadcrumb-item active">Product Skills</li>
		</ol>
	</nav>
</div>

<p class="mb-2 mt-4 text-muted">Enter a part number (or comma separated part numbers, part number patterns) into the text field and click Add. </p>
<?php echo form_open(base_url('admin/user/add_skill/'), 'class="row mb-4 needs-validation" novalidate'); ?>
		<div class="col-sm-6 ">
			<input type="text" name="part_number_or_pattern" id="part_number_or_pattern" class="form-control"  value="<?=set_value('part_number_or_pattern')?>"
				onblur="crm.util.validate_input(this, 'part number or pattern')"
			/>
			<?=info_box("info_part_number_or_pattern", 'e.g., DAE*, SCDA04') ?>
			<div class="clearfix"></div>
			<?=error_box("check_part_number_or_pattern", form_error('part_number_or_pattern')) ?>
		</div>
		<div class="col-sm-6">
			<input type="hidden" name="user_id" value="<?=$user->id?>" />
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
	                        <th scope="col">Product Skill </th>
													 <th scope="col">Date Added </th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>
													<tr>
		                        <td><?=$record->part_number_or_pattern ?></td>
														<td><?=utc_to_london_formatted_dmyhi(strtotime_utc($record->created)) ?></td>

														<td>
															<a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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

	      </div>
	    </section>
