<style type="text/css">
.belal {font-family: Arial;font-size:15px}
.hossain {margin-left:15px;font-size:13px;color:#1B3A6C;font-weight:bold}
</style>

Hi <?php if (strlen($first_name) > 0) { ?> <?php echo $first_name; ?><?php } ?><br><br>
Forgotten your password? No big deal.<br><br>
To create a new password, just follow this link:<br>
<?php echo site_url('auth/reset_password/'.$user_id.'/'.$new_pass_key); ?><br><br>
You received this email, because it was requested by a <?php echo $site_name; ?> user. This is part of the procedure to create a new password in the <?=$this->config->item('application_name')?> system.<br><br>
If you DID NOT request a new password then please ignore this email and your password will remain unchanged.<br><br>
<br>
<br/>
<br/>
Sincerely
<br/>
<strong><?=$this->config->item('application_name')?></strong>
