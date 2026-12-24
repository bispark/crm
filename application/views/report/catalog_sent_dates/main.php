<?php
/*
 * Created on January 12, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Catalogue Sent Dates</h1></div>


<section class="section dashboard">
	<h5 class="card-title mb-1"> </h5>

  <?php show_flash_message()?>
	<div class="row">

		<!-- Left side columns -->
		<div class="col-lg-12">
			<div class="row">
				<!-- Recent Sales -->
				<div class="col-12" >
					<div class="card recent-sales overflow-auto" >

						<!-- Bordered Tabs -->
						<ul class="nav nav-tabs nav-tabs-bordered" id="borderedTab" role="tablist">
							<li class="nav-item" >
								<a  href="<?=site_url('report/catalog_sent_dates/customer_report')?>" class="nav-link  <?= $report_type == 'customer_report' ? 'active' : ''?>"  id="customer-report-tab"  aria-controls="customer-report" aria-selected="true">Catalogue Sent Customers</a>
							</li>
							<li class="nav-item" >
								<a   href="<?=site_url('report/catalog_sent_dates/non_customer_report')?>" class="nav-link <?= $report_type == 'non_customer_report' ? 'active' : ''?>" id="non-customer-report-tab"  aria-controls="non-customer-report" aria-selected="false">Catalogue Sent Non-customers</a>
							</li>

							<li class="nav-item" >
								<a   href="<?=site_url('report/catalog_sent_dates/customer_not_sent_report')?>" class="nav-link <?= $report_type == 'customer_not_sent_report' ? 'active' : ''?>" id="customer-not-sent-report-tab"  aria-controls="customer-not-sent-report" aria-selected="false">Catalogue Never Sent Customers</a>
							</li>

							<li class="nav-item" >
								<a   href="<?=site_url('report/catalog_sent_dates/customers_last_catalog_report')?>" class="nav-link <?= $report_type == 'customers_last_catalog_report' ? 'active' : ''?>" id="customers-last-catalog-report-tab"  aria-controls="customers-last-catalog-report" aria-selected="false">Customers Last Catalogue</a>
							</li>



						</ul>
						<div class="tab-content pt-3" id="borderedTabContent">

							<div class="tab-pane fade <?= $report_type == 'customer_report' ? 'show active' : '' ?>" id="bordered-customer-report" role="tabpanel" aria-labelledby="customer-report-tab">
								<?= $report_block?>
							</div>
							<div class="tab-pane fade <?= $report_type == 'non_customer_report' ? 'show active' : '' ?>" id="bordered-non-customer-report" role="tabpanel" aria-labelledby="non-customer-report-tab">
								<?= $report_block?>
							</div>

							<div class="tab-pane fade <?= $report_type == 'customer_not_sent_report' ? 'show active' : '' ?>" id="bordered-customer-not-sent-report" role="tabpanel" aria-labelledby="customer-not-sent-report-tab">
								<?= $report_block?>
							</div>

							<div class="tab-pane fade <?= $report_type == 'customers_last_catalog_report' ? 'show active' : '' ?>" id="bordered-customers-last-catalog-report" role="tabpanel" aria-labelledby="customers-last-catalog-report-tab">
								<?= $report_block?>
							</div>


						</div><!-- End Bordered Tabs -->


						</div>
					</div><!-- End Recent Sales -->
				</div>
			</div><!-- End Left side columns -->


		</div><!-- End row-->

</section>

<?php echo isset($pagination_block)? $pagination_block : ''?>
