<?php

if (empty($_SESSION['username']) or empty($_SESSION['id']))
    {

       echo "<table style=\"width: 250px; height: 40px\">
               <tr>
                 <td style=\"width: 250px\" colspan=\"4\" class=\"recovery\">Вы вошли на сайт, как <strong>Гость.</strong><br />
                 Если вы зарегистрированы, то войдите на сайт под своим логином и паролем.<br />
                 <a href=\"register.php\">Регистрация</a> | <a href=\"login.php\">Вход в аккаунт</a></td>
               </tr>
             </table>";
    }

    else

    {
       echo "<table style=\"width: 250px; height: 40px\">
               <tr>
                 <td style=\"width: 250px\" colspan=\"4\" class=\"recovery\">Вы вошли на сайт, как <strong>".$_SESSION['username']."</strong><br />
                 <a href=\"account.php\">Вход в аккаунт</a> | <a href=\"?exit=logout\">Выход</a><br />
                 </td>
               </tr>
             </table>";
    }
          

?>
