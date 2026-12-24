<div class="row">
  <div class="card">
              <div class="card-body">
                <div class="row mt-4">
                  <div class="col-sm-4">
                      <i style="color:<?=$this->config->item('green_color')?>;" class="bi bi-circle-fill activity-badge  align-self-start"></i>
                     Order delay less than 9% | Performance 2.5% or more
                  </div>

                  <div class="col-sm-4">
                      <i style="color: <?=$this->config->item('amber_color')?>;" class="bi bi-circle-fill activity-badge  align-self-start"></i>
                      Order delay  9% - 11% | Performance 2% or more, less than 2.5%
                  </div>

                  <div class="col-sm-4">
                      <i style="color: <?=$this->config->item('red_color')?>;" class="bi bi-circle-fill activity-badge  align-self-start"></i>
                       Order delay more than 11% | Performance less than 2%
                  </div>





                </div>

              </div>
            </div>
</div>
