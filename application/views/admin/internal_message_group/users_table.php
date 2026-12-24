
          <div class="col-12" >
            <div class="card recent-sales overflow-auto" >
              <?php if (empty($users)): ?>
                <?php show_info("No active users found or no user is allowed internal messaging.") ?>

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


                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($users as $user):?>

                      <tr>
                        <td>
                          <input type="checkbox"  name="ids[]" class="user-id-cbx"  value="<?=$user->id?>" <?= in_array($user->id, $selected_user_ids) ? "checked" : ""?> >
                        </td>

                        <td><?=ucwords_null($user->first_name. " ".$user->last_name)?></td>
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
