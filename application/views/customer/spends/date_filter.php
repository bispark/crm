<div class="card ">
  <div class="card-body">
    <h5 class="card-title"></h5>
     <form action="<?=site_url('customer/details/'.$customer->id.'/spends/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

         <div class="row mb-3">
          <label class="col-3 col-sm-2 col-form-label">Year:</label>
          <div class="col-7 col-sm-3">
            <select name="spends_year_from" id= "spends_year_from"  class="form-select" aria-label="" <?= $custom_range_cbx_checked? "disabled": "" ?> >
              <?php for ($y= date("Y"); $y >= 2020; $y--): ?>
                <option  value="<?=$y?>" <?=$spends_year_from == $y ?"selected" : ""?>><?=$y?> YTD</option>
              <?php endfor; ?>


            </select>
          </div>
        </div>


          <div class="row mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="custom_range_cbx" id="custom_range_cbx" value="1" onclick="toggleYTDSelection()" <?= $custom_range_cbx_checked? "checked": "" ?>>
                <label class="form-check-label" for="custom_range_cbx">
                Select a custom range. This will override the above filter.
              </label>
            </div>
          </div>

          <div class="row mb-3">
              <label for="spend_date_from_dmy" class="col-sm-2 col-form-label">Date Range:</label>
              <div class="col-10 col-sm-3">
                <input type="date" name="spend_date_from_dmy" id="spend_date_from_dmy"  value="<?=get_date_formatted_ymd($spend_date_from_dmy)?>" class="form-control my-2 my-sm-0"  <?= $custom_range_cbx_checked? "": "disabled" ?>>
              </div>
              <div class="col-10 col-sm-3">
                <input type="date" name="spend_date_to_dmy" id="spend_date_to_dmy" value="<?=get_date_formatted_ymd($spend_date_to_dmy)?>" class="form-control my-2 my-sm-0"  <?= $custom_range_cbx_checked? "": "disabled" ?>>
              </div>
          </div>

            <div class="row mb-3">
              <label class="col-7 col-sm-7 col-form-label"></label>
              <div class="col-5 col-sm-5">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-arrow-right"></i></button>
              </div>
            </div>


    </form>
    </div>

  </div>

  <script >
  function toggleYTDSelection() {
    var custom_range_cbx = document.getElementById("custom_range_cbx");


    var ytd_list = document.getElementById("spends_year_from");
    var spend_date_from_dmy =  document.getElementById("spend_date_from_dmy");
    var spend_date_to_dmy =  document.getElementById("spend_date_to_dmy");


    ytd_list.disabled =  custom_range_cbx.checked == true;
    spend_date_from_dmy.disabled =  custom_range_cbx.checked != true;
    spend_date_to_dmy.disabled =  custom_range_cbx.checked != true;

  }

  </script>
