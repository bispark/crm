
          <div class="col-12" >
            <div class="card recent-sales overflow-auto" >
              <?php if (empty($suppliers)): ?>
                <?php show_info("No records found") ?>

              <?php else: ?>
              

              <div class="card-body sortable searchable fixed-columns" >
                <div class="row">
                  <div class="col-6">

                  </div>

                </div>

                <table class="table table-borderless datatable table-striped">
                  <thead>
                    <tr>
                      <th scope="col"></th>

                      <th scope="col">
                         Name
                     </th>
                     <?php /*
                     <th scope="col">
                         Email
                     </th>
                     */ ?>
                     <th scope="col">
                         Company
                     </th>
                      <th scope="col">Note </th>

                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($suppliers as $supplier):?>

                      <tr>
                        <td>
                          <input type="checkbox"  name="ids[]" class="supplier-id-cbx"  value="<?=$supplier->id?>" <?= in_array($supplier->id, $selected_supplier_ids) ? "checked" : ""?> >
                        </td>

                        <td><?=ucwords_null($supplier->first_name. " ".$supplier->last_name)?></td>
                        <?php /*
                        <td><?=$supplier->email ?></td>
                        */ ?>

                        <td><?=ucwords_null($supplier->company)?></td>
                        <td><?=$supplier->note ?></td>


                      </tr>
                    <?php endforeach; ?>



                  </tbody>
                </table>
                <?php if($has_prev || $has_next): ?>
                <nav aria-label="Page navigation example">
                  <ul class="pagination justify-content-end">
                     <li class="page-item <?=$has_prev? '' : 'disabled'?>">
                       <a class="page-link prev-page-link" href="#" data-page="<?=$page?>" tabindex="-1" >Previous</a>
                     </li>

                     <li class="page-item <?=$has_next? '' : 'disabled'?>">
                       <a class="page-link next-page-link" href="#" data-page="<?=$page?>" >Next</a>
                     </li>
                   </ul>
                 </nav><!-- End Basic Pagination -->
               <?php endif; ?>

              </div> <!-- end of card body -->

            <?php endif; ?>

            </div>
          </div><!-- End Recent Sales -->
