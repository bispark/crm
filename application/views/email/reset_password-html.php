<style type="text/css">
.belal {font-family: Arial;font-size:15px}
.hossain {margin-left:15px;font-size:13px;color:#1B3A6C;font-weight:bold}
</style>

Hi <?php if (strlen($first_name) > 0) { ?> <?php echo $first_name; ?><?php } ?>,<br><br>
You have changed your password.<br><br>
Please, keep it in your records so you don't forget it.<br>
<?php if (strlen($email) > 0) ?><br><br>
<blockquote><strong>
Email address: <?php echo $email; ?><br>
Your new password is: <?php echo $new_password; ?></strong></blockquote><br><br>
<br/>
<br/>
<br/>
Sincerely
<br/>
<strong><?=$this->config->item('application_name')?></strong>
