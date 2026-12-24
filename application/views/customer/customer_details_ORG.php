

<div class="pagetitle mb-4"><h1><?=$customer->company ? ucwords($customer->company) : ''?></h1></div>

<?php show_errors($errors)?>

<section class="section contact">

      <div class="card">
            <div class="card-body">
              <?=$tab_nav ?>
              <div class="tab-content pt-2" >
                <div class="tab-pane fade active show"  role="tabpanel" aria-labelledby="info">

                 <?= isset($tab_cont)? $tab_cont: ""?>
                </div>
              </div>

            </div>
          </div>

    </section>
