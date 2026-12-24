

					<div class="card info-card revenue-card shadow">
						<div class="card-header">&nbsp;</div>
						<div class="card-body">


							<div class="d-flex align-items-center">
								<h5 class="card-title text-nowrap" >Leads</h5>
								<div class="ps-5 ms-5">
									<h1><?=array_sum(array_values($lead_assoc))?></h1>
								</div>
							</div>


							<?php if (empty($lead_assoc)): ?>
								<p class="card-text">No records found. </p>
							<?php endif; ?>

						</div> <!--end of card body -->
					</div> <!-- End of  Card -->

					<div class="row d-flex justify-content-around" >
						<?php  foreach ( array("facebook", "linkedin", "web", "cat", "word", "other") as $key): ?>
							<?php $cnt = get_key_count_in_dashboard($lead_assoc, $key);?>

								<?php if ($cnt > 0) : ?>

									<div class="card  shadow  "  style="width: 15rem;">
										<div class="card-body">

											<div class="d-flex align-items-center">
												<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">

													<img style="width:70px;" src="<?=IMAGE_URL.get_lead_icon($key)?>" alt="<?=$key?>" >
												</div>
												<div class="ps-5 ms-5">

													<h6 ><?=$cnt?></h6>
												</div>
											</div>
										</div>
									</div><!-- End Revenue Card -->

							<?php endif; ?>

						<?php  endforeach; ?>
					</div>
