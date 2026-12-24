<div class="pagetitle d-flex align-items-center">
  <h1>Call Back Results</h1>
  <div class="btn-group" role="group" >
    <input type="radio" class="btn-check" name="customers"  autocomplete="off"  <?=$report_type == 'customers' ? 'checked': ''?>>
    <label class="btn btn-outline-primary  ms-5" for="customers" onclick='window.location.assign("<?=site_url('report/callback_results')?>")'>Customers</label>

    <input type="radio" class="btn-check" name="enquiries"   autocomplete="off" <?=$report_type == 'enquiries' ? 'checked': ''?>>
      <label class="btn btn-outline-primary" for="enquiries" onclick='window.location.assign("<?=site_url('report/callback_results_enquiry')?>")'>Enquiries</label>
  </div>

</div>
