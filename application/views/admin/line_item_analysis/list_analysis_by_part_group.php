
<?php $page_title =  'Line Item Analysis ~ '. (!is_null($part_group) ? ucwords_null($part_group->name): 'All Parts'); ?>
<div class="pagetitle ">
	<h1><?=$page_title?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/line_item_analysis/part_groups')?>">Primary Part Groups</a></li>
			<li class="breadcrumb-item active"><?=$page_title?></li>
		</ol>
	</nav>
</div>




    <?php show_flash_message()?>

		<section class="section dashboard">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <!-- Recent Sales -->
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >


	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">

	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable ">
	                    <thead>
												<tr style="border:1px solid #e9ecef;background: #e9ecef;">
													<th colspan="1">
														Part Group ~ <?=ucwords_null($part_group->name)?>
													</th>

													<th colspan="2">
														Part Numbers ~ <br>
														<?=@implode(", ", $part_numbers)?>
													</th>


												</tr>

	                    </thead>

	                  </table>



										<?php foreach ($closed_year_tables as $closed_year_table): ?>
											<?=$closed_year_table?>
										<?php endforeach; ?>

	                </div> <!-- end of card body -->



	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->







				</div><!-- End of rows -->


	    </section>



			<?php echo isset($pagination_block)? $pagination_block : ''?>
