
<div class="pagetitle "><h1><?=$worksheet->name?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/worksheet')?>">Worksheets</a></li>
			<li class="breadcrumb-item active"><?=$worksheet->name?></li>
		</ol>
	</nav>
</div>


<?php show_flash_message()?>



<?=$search_block?>
<?php show_errors($errors)?>

  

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
	                        <h5 class="card-title"><span>Total: #<?=$total_rows?></span></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<?php foreach ($worksheet_columns as $worksheet_column): ?>
														<th scope="col">
															<?=$worksheet_column->title?>
														</th>
												  <?php endforeach; ?>
	                      </tr>
	                    </thead>
	                    <tbody>

												<?php foreach ($records as $row_index => $cell_values):?>
													<tr>
														<?php foreach ($cell_values as $value):?>
															<td><?=$value ?></td>
														<?php endforeach; ?>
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







				</div><!-- End of rows -->


	    </section>
