<?php

define('BYPSHOP', TRUE);
session_start();
include $_SERVER['DOCUMENT_ROOT'].'/config.php';

if($_SESSION['auth']['admin']){
    header("Location: ../?view=pages");
    exit;
}

if($_POST){
    $login = trim(mysql_real_escape_string($_POST['user']));
    $pass = trim($_POST['pass']);
    $query = "SELECT customer_id, name, password, id_role FROM customers WHERE login = '$login' AND id_role != 1";
    $res = mysql_query($query);
    $row = mysql_fetch_assoc($res);
    if($row['password'] == md5($pass)){
        $_SESSION['auth']['admin'] = htmlspecialchars($row['name']);
        $_SESSION['auth']['user_id'] = $row['customer_id'];
		$_SESSION['auth']['role'] = $row['id_role'];
        header("Location: ../?view=pages");
        exit;
    }else{
        $_SESSION['res'] = '<div class="error">Логин или пароль не совпадает!</div>';
        header("Location: {$_SERVER['PHP_SELF']}");
        exit;
    }
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="../<?=ADMIN_TEMPLATE?>login.css" />
<title>Вход в панель управления</title>
</head>

<body>

<?php 
if(isset($_SESSION['res'])){
    echo $_SESSION['res'];
    unset($_SESSION['res']);
}
?>
<div class='center' align='center'>
<table style='background: url(../<?=ADMIN_TEMPLATE?>images/padlock.png) no-repeat' width='300' height='300'>
<tr><td>
<form method="post" action="">
<table cellpadding='0' cellspacing='0' style='width: 300px; height: 314px'>
	<tr>
	<td valign='top' style='height: 170px' colspan='5'></td>
	</tr>
	<tr>
		<td valign='top' rowspan='2'></td>
		<td valign='top' style='height: 41px;' colspan='3'>
		<input type='text' size='15' maxlength='25' name='user' style='background: url(../<?=ADMIN_TEMPLATE?>images/buttom.png) 10px 0 no-repeat; width: 140px; height: 41px; border:0px; padding-left:20px; padding-right:5px' value='Пользователь' onfocus="if (this.value == 'Пользователь') {this.value = '';}" onblur="if (this.value == '') {this.value = 'Пользователь';}"/></td>
		<td valign='top' rowspan='2'></td>
	</tr>
	<tr>
		<td valign='top' style='height: 41px; ' colspan='3'>
		<input type='password' size='15' maxlength='25' name='pass' style='background: url(../<?=ADMIN_TEMPLATE?>images/buttom2.png) 10px 0 no-repeat; width: 140px; height: 41px; border:0px; padding-left:20px; padding-right:5px' value='Пароль' onfocus="if (this.value == 'Пароль') {this.value = '';}" onblur="if (this.value == '') {this.value = 'Пароль';}"/></td>
	</tr>
	<tr>
		<td valign='top' colspan='2'></td>
		<td valign='top'>
		<input type='submit' name='submit' value='Войти' class='submit' /></td>
		<td valign='top' colspan='2' style='height: 25px'></td>
	</tr>
	<tr>
		<td valign='top' colspan='5' style='height: 36px'>
		<br><br>
		<div class='copy'>Copyright © 2010 - <?php $year = date("Y"); echo $year; ?> <a href='http://bypcms.ru'>BYP.CMS</a></div>
		</td>
	</tr>
	<tr>
		<td style='width: 79px'></td>
		<td style='width: 25px'></td>
		<td style='width: 79px'></td>
		<td style='width: 36px'></td>
		<td style='height: 1px; width: 81px'></td>
	</tr>
</table>     
        </form>
</td></tr></table></div>

</body>
</html>
