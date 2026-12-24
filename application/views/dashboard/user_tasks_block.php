<div class="card info-card revenue-card shadow">


                <div class="card-body">

                  <div class=" d-flex align-items-center">
                    <h5 class="card-title text-nowrap" >To Do List <span>| Pending</span></h5>

                    <h1 class="ms-5 "><?=$user_tasks_count > 0 ? $user_tasks_count : '' ?></h1>
                  </div>


                  <?php if (empty($user_tasks_count)): ?>
                    <p class="card-text">No tasks pending. </p>
                  <?php else: ?>
                    <div  style="max-height:200px;  overflow-y: scroll">
                      <table class="table table-borderless datatable table-striped">
                        <thead>
                        </thead>
                        <tbody>
                          <?php foreach ($user_tasks as $record):?>
                          <tr>

                            <td><?=$record->title?></td>
                            <td><?=$record->description?></td>
                            <td><?=get_task_status_label($record->status_id)?></td>
                            <td>
                              <?php if ($allow_edit): ?>
                                <a href="#" class="edit_task_btn" title="Edit" data-id="<?=$record->id?>" ><i  class="bi bi-pencil-square"></i></a>
                              <?php endif; ?>
                            </td>


                          </tr>
                          <?php endforeach; ?>

                        </tbody>
                      </table>
                    </div>
                  <?php endif; ?>

                </div> <!--end of card body -->

</div>
