<?php include( "config.php" );

$name_zv = $_POST["name_zv"];
$telephone_zv = $_POST["telephone_zv"];
$email_zv = $_POST["email_zv"];

if($_POST["name_zv"] && $_POST["telephone_zv"] && $_POST["email_zv"]) {
$subject = "Заказ обратного звонка на сайте shinaspec.ru";
    // заголовки
    $headers ="Content-Type: text/html; charset=utf-8\r\n";
    $headers .="FROM: shinaspec.ru <support@shinaspec.ru>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .="Content-Type: text/html; charset=utf-8\r\n";
    // тело письма
	$admin_email = "dahelp@ya.ru";
	$mail_body = "<html>
                           <head>
                           <meta http-equiv=\"Content-Type\" content=\"text/html; charset=windows-1251\">                           
                           <title></title>
                           </head>
                           <body>
                            <table style=\"width:740px;background: radial-gradient(at top, #6a6a6a 1%, #3e3e3e);font-family:Tahoma, Helvetica, sans-serif;color:#555;font-size:13px\">
                              <tr>             
                                  <td style=\"padding:20px;width:300px\"><img src=\"".$_SERVER['SERVER_NAME']."/views/bypshop/images/logo3.png\" alt=\"infilter.ru\" style=\"width:170px;height:61px\"></td>
                                  <td style=\"padding:20px;width:440px;font-weight:bold\" align=\"right\"> <a href=\"".$_SERVER['SERVER_NAME']."\" style=\"color:#fff\">Главная</a> | <a href=\"".$_SERVER['SERVER_NAME']."/catalog\" style=\"color:#fff\">Каталог</a> | <a href=\"".$_SERVER['SERVER_NAME']."/delivery\" style=\"color:#fff\">Доставка</a> | <a href=\"".$_SERVER['SERVER_NAME']."/contacts\" style=\"color:#fff\">Контакты</a></td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\">
                                   <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:700px;background: none repeat scroll 0% 0% rgb(255, 255, 255);font-size:13px\" align=\"center\">
                                      <tr>
                                        <td>
                                          <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:660px;padding:20px;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\" align=\"center\">
                                            <tr>
                                                 <td style=\"padding:20px 0 20px 0\">На сайт shinaspec.ru поступил заказ обратного звонка.<br><br>
												 <b>Имя: {$name_zv}<br>
                                                 <b>Номер телефона: № {$telephone_zv}<br>
												 <b>Email: № {$email_zv}<br>
												 <b>Время заказа:</b> ".date("Y-m-j H:i:s")."</td>
                                            </tr>
                                          </table>
                                        </td>
                                      </tr>
                                   </table>
                                 </td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\" style=\"padding:20px\"><font style=\"font-size:10px\">SUPPORT SHINASPEC.RU.</font></td>
                              </tr>
                            </table>";
    
    // отправка писем
    // mail(ADMIN_EMAIL_2, $subject, $mail_body, $headers);
    $verify = mail($admin_email, $subject, $mail_body, $headers);

if ($verify == 'true')
{
      echo "<p>Менеджеры нашей компании ответят Вам в кратчайшие сроки.</p>";
}
}
else {
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>
<script>
	$('.js-phone').mask("+7(999)999-9999");
</script>
<style type="text/css">
p {font-family:'Arial', sans-serif;font-size:14px;color:#999}
.backPhone{width:100%;height:360px}
#telForm {float:left;width:100%;height:35px;border:1px solid #fca73d;margin:0 0 20px 0;padding:0 0 0 20px}
#telButton {width:100%;height:40px;background:#fca73d;color:#000;cursor:pointer;margin:0 0 20px 0;border:0;font-weight:bold}
</style>
<div class="backPhone">
<h1>Обратный звонок</h1>
<p>Оставьте ваши контакты<br/>и наши менеджеры свяжутся с Вами</p>
<form action="" method="post" name="backPhone">
<input name="name_zv" type="text" id="telForm" maxlength="20" placeholder="Введите ваше имя" required="required" />
<input name="telephone_zv" type="text" id="telForm" maxlength="20" class="js-phone" placeholder="Введите ваш телефон" />
<input name="email_zv" type="text" id="telForm" maxlength="20" placeholder="Введите ваш email" required="required" />
<input id="telButton" type="submit" value="Заказать обратный звонок">
</form>
</div>

<?php } ?>