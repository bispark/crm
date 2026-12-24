<?php
/*
 * Created on June 05, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>


<div class="pagetitle"><h1>Fleet, Product & Spend</h1></div>

<section class="section ">

      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('report/product_fleet_spend/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
               <div class="row mb-3">
                   <label for="filter_tracking_tag" class="col-sm-2 col-form-label">Fleet:</label>


									 <div class="col-8 col-sm-3 ">
				             <select name="filter_vehicle_type" id= "filter_vehicle_type"   class="form-select" aria-label="" >
											  <option  value="" <?=!$filter_vehicle_type? "selected" : ""?>></option>
								       <?php foreach ($filter_vehicle_types as $vehicle_type): ?>
				                 <option  value="<?=$vehicle_type?>" <?= $filter_vehicle_type == $vehicle_type ? "selected" : ""?>><?=$vehicle_type?> </option>
				               <?php endforeach; ?>
				             </select>
									 </div>





                   <div class="col-sm-2">
                      <button type="submit" class="btn btn-outline-primary my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if($filter_vehicle_type) :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
                      <?php endif;?>
                   </div>

               </div>
             </form>

          </div> <!-- end of card body -->
        </div> <!-- end of card -->


      </div> <!--end of row-->


</section>

<section class="section dashboard">
  <h5 class="card-title mb-1"> </h5>

  <?php show_errors($errors)?>
  <?php show_flash_message()?>

  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
        <!-- Recent Sales -->
        <div class="col-12" >

            <?php if (empty($records)): ?>

              <?php show_info("No records found.")?>

            <?php else: ?>

            <div class="card recent-sales overflow-auto" >

              <div class="card-body sortable searchable fixed-columns" >
                <div class="row">
                  <div class="col-9">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
                  </div>
                  <div class="col-3">
                    <?php if (get_is_admin()): ?>
                      <a  class="export-link"  href="<?=site_url("export/product_fleet_spend")?>" >Export</a>
                    <?php endif; ?>
                  </div>

                </div>

                <table class="table table-borderless- datatable  table-striped">
                  <thead>
                    <tr>
                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Company
                        </a>
                      </th>

                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Contact Name
                        </a>
                      </th>

                      <th scope="col">

                        Address
                      </th>

                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_zip");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/shipping_zip/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Postcode
                        </a>
                      </th>

                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_country");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Country
                        </a>
                      </th>

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "account_ts");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/account_ts/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Date Opened
                        </a>
                      </th>

                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Customer Number
                        </a>
                      </th>

                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Email
                        </a>
                      </th>

                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Type of Customer
                        </a>
                      </th>


                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "lead");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/lead/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Lead
                        </a>
                      </th>



                      <th scope="col">
                        Fleet/Products/Spend

                      </th>

                      <th scope="col">

                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
                        <a href="<?= base_url('report/product_fleet_spend').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Grade
                        </a>
                      </th>


                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($records as $customer):?>
                      <tr>
                        <td>
                          <a  href="<?=site_url('customer/details/'.$customer->id)?>">
                          <?=ucwords_null($customer->company) ?>
                        </a>
                        </td>
                        <td><?=ucwords_null($customer->first_name ." ". $customer->last_name)?> </td>
                        <td><?=get_customer_address_line($customer)?></td>
                        <td><?=get_customer_zip($customer)?></td>
                        <td><?=get_customer_country($customer) ?></td>

                        <td><?=date('d/m/y', $customer->account_ts) ?></td>
                        <td><a target="_blank" href="<?=$customer_view_url."?q=".$customer->id?>"><?=$customer->id?></a></td>
                        <td><?=$customer->email?></td>
                        <td><?=$customer->customer_type?></td>

                        <td><?=$customer->lead?></td>

                        <td>
                          <table>
                            <?php if (!empty($brand_assoc[$customer->id])): ?>
                              <?php foreach ($brand_assoc[$customer->id] as $brand=>$category_assoc):?>
                                <tr>
                                  <td>
                                    <?=$brand?>
                                  </td>

                                  <td>
                                    <?php foreach ($category_assoc as $product_category=>$part_assoc): ?>
                                      <ul >
                                        <li> <?=$product_category?></li>
                                        <ul>
                                          <?php foreach ($part_assoc as $part=>$qty): ?>
                                            <li> <?=$part?> (<?=$qty?>)</li>
                                          <?php endforeach; ?>
                                        </ul>

                                      </ul>
                                    <?php endforeach; ?>
                                  </td>
                                  <td>
                                    <?php if(isset($brand_spends[$customer->id]) && isset($brand_spends[$customer->id][$brand])): ?>
                                      <?=number_format($brand_spends[$customer->id][$brand], 2)?>
                                    <?php endif; ?>
                                  </td>

                                <tr>
                              <?php endforeach; ?>
                            <?php endif;?>

                          </table>
                        </td>
                        <td><?php $o = get_customer_grade($customer->account_type);
                            echo $o->label;
                          ?></td>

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


    </div><!-- End Right side columns -->

  </div>
</section>

<?php echo isset($pagination_block)? $pagination_block : ''?>
