
<!--
<div class="pagetitle">
	<h1>Users</h1>
</div> -->
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Users</h1>
	</div>
	<button type="button" class="btn btn-primary edit_account_btn" id="edit_account_btn_">+ New User</button>

</div>

<section class="section ">

        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
						<div class="row mb-3">
							<div class="col-6 col-sm-6 ">
								<div class="form-check mt-4 ">
									 <input class="form-check-input " type="checkbox" id="hide_blocked_users" value="<?=Settings::ADMIN_HIDE_BLOCKED_USERS?>"  <?=$hide_blocked_users == VALUE_YES ? 'checked': ''?> >
									 <label class="form-check-label" for="hide_blocked_users">
										 Hide blocked users.
									 </label>
								 </div>
							</div>
						</div> <!--end of row -->
					</div> <!-- end o card body-->
				</div> <!-- end o card-->
</section>


    <?php show_flash_message()?>

		<section class="section dashboard">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <!-- Recent Sales -->
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>


									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                        <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col"></th>
													<th>
														Avatar
													</th>
	                        <th scope="col">

	                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
														<a href="<?= base_url('admin/user/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
	                        </th>
	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
														<a href="<?= base_url('admin/user/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Email
														</a>
													</th>
	                        <th scope="col">Role </th>
													<th scope="col">Team </th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "is_active");?>
														<a href="<?= base_url('admin/user/index').'/sort_col/is_active/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Status
														</a>
													</th>

	                        <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $user):?>
													<?php
															$is_me = get_user_id() == $user->id;
															$user_is_admin = $user->role == Users :: ADMIN_ROLE;
															$is_my_admin_account = $is_me && $user_is_admin;
															$user_is_engineer = in_array($user->role, array( Users :: ENGINEER_ROLE,  Users :: SENIOR_ENGINEER_ROLE));
															$is_mailchimp = $user->email === $this->config->item('pseudo_mailchimp_account_email');
															$text_clr = $user->is_active == VALUE_NO ? "#777" : "";
															$btn_clr = ''; //$user->is_active == VALUE_NO ? "green" : "red";
															$btn_icon = $user->is_active == VALUE_NO ? 'bi-check-circle' : 'bi-dash-circle';

															$dashboard_url  = $user_is_engineer ? "admin/workflow/engineer_jobs_open/".$user->id : "dashboard/index/".$user->id;
													?>
													<tr >
														<td>
																<?php if(!$is_me && !$is_mailchimp): ?>

																	<a target="_blank" href="<?=site_url($dashboard_url)?>" ><i  class="bi bi-grid  ms-2 "></i></a>
																<?php endif; ?>

																<?php if(get_is_admin() && $user_is_engineer): ?>
																	<a  href="<?=site_url('admin/user/list_skills/'.$user->id)?>" ><i  class="bi bi-mortarboard  ms-2 "></i></a>
																<?php endif; ?>

																<?php if (get_is_admin() && $user_is_engineer): ?>
																	<a  href="<?=site_url("admin/availability/index/".$user->id)?>" ><i  class="bi bi-calendar2-check  ms-2 "></i></a>
																<?php endif; ?>
														</td>
														<td><img style="width:32px;" src="<?=get_profile_image_url($user->id)?>" /></td>



														<td style="color:<?=$text_clr?>">
															<a href="<?=site_url('admin/engineering/engineer_stats/'.$user->id) ?>"><?=ucwords_null($user->first_name. " ".$user->last_name)?></a>
														</td>
		                        <td style="color:<?=$text_clr?>"><?=$user->email ?></td>
		                        <td style="color:<?=$text_clr?>"><?= get_role_label($user->role) ?></td>
														<td style="color:<?=$text_clr?>"><?= get_team_label($user->team_id) ?></td>
														<td><span class="badge bg-<?=$user->is_active == VALUE_YES?  'success': 'danger'?>"><?=$user->is_active == VALUE_YES?  'Active': 'Blocked'?></span></td>

		                        <td>
																<?php if(!$is_me && !$is_mailchimp): ?>
																	<a target="_blank" href="<?=site_url($dashboard_url)?>" ><i  class="bi bi-grid  ms-2 "></i></a>
																<?php endif; ?>

																<?php if(get_is_admin() && $user_is_engineer): ?>
																	<a  href="<?=site_url('admin/user/list_skills/'.$user->id)?>" ><i  class="bi bi-mortarboard  ms-2 "></i></a>
																<?php endif; ?>


																<?php if(get_is_admin() && !$user_is_admin && !$is_mailchimp): ?>
																			<a href="#" class="edit_account_btn" title="Edit" id="edit_account_btn_<?=$user->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>


																			<a href="#" title="<?=$user->is_active == VALUE_NO ? 'Activate' : 'Deactivate'?>" class="toggle_status_btn" data-id="<?=$user->id?>"><i  class="bi <?=$btn_icon?>  ms-2 "
																				style="color:<?=$btn_clr ?>;"></i>
																			</a>
																<?php endif; ?>





		                        </td>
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

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
