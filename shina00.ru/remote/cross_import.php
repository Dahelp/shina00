<?php

// запрет прямого обращения
define('BYPSHOP', TRUE);

// сервер БД
define('HOST', 'a253688.mysql.mchost.ru');

// пользователь
define('USER', 'a253688_1');

// пароль
define('PASS', 'n7N4zS2bRUeA');

// БД
define('DB', 'a253688_1');

$connectdb=@mysql_connect(HOST, USER, PASS) or die('No connect to Server');
$selectdb=@mysql_select_db(DB) or die('No connect to DB');
mysql_query("SET NAMES 'UTF8'") or die('Cant set charset');
if (!$connectdb or !$selectdb)  {
header("Location:  https://$_SERVER[HTTP_HOST]/notactive.html"); exit; }

?>
<h1>Кроссы</h1>
<?php
  
   switch ( $_GET[mod] )
{

case "2" :

$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$d = $_POST['d'];
$e = $_POST['e'];
$f = $_POST['f'];
$k = $_POST['k'];


$sql = array();

for($i = 0; $i < count($_POST['c']); $i++)
{

$goods_cross_id = mysql_escape_string($_POST['a'][$i]);
$goods_id = mysql_escape_string($_POST['b'][$i]);
$cross_name = mysql_escape_string($_POST['c'][$i]);
$cross_abbreviated_name = mysql_escape_string($_POST['d'][$i]);
$manufacturer_id = mysql_escape_string($_POST['e'][$i]);
$tip_cross = mysql_escape_string($_POST['f'][$i]);
$equipment_manufacturer = mysql_escape_string($_POST['k'][$i]);

$sql_cr = mysql_query("SELECT * FROM goods_cross WHERE goods_cross_id = '".$goods_cross_id."'");
$rcr = mysql_fetch_array($sql_cr);
$goods_cross_name = $rcr["cross_name"];

$sql = mysql_query("SELECT*FROM manufacturer WHERE manufacturer_id = '".$manufacturer_id."'");
$rmnf = mysql_fetch_array($sql);
$manufacturer_name = $rmnf["manufacturer_name"];

 if($goods_cross_name == $cross_name) {

      mysql_query("UPDATE goods_cross 
		            SET `tip_cross` = '$tip_cross',
					    `goods_id` = '$goods_id',
						`cross_name` = '$cross_name',
						`cross_abbreviated_name` = '$cross_abbreviated_name',
						`manufacturer_id` = '$manufacturer_id',
						`equipment_manufacturer` = '$equipment_manufacturer',
						
		            WHERE `goods_cross_id` = '".$goods_cross_id."'");

              
    }
	else {
		if($goods_cross_id !=""){
		$query = "INSERT INTO goods_cross (goods_cross_id, goods_id, manufacturer_id, cross_name, cross_abbreviated_name, tip_cross, equipment_manufacturer)
                    VALUES ('$goods_cross_id', '$goods_id', '$manufacturer_id', '$cross_name', '$cross_abbreviated_name', '$tip_cross', '$equipment_manufacturer')";        
        $res = mysql_query($query) or die(mysql_error());
		
		$query4 = "INSERT INTO url_alias (sef, view) VALUES ('crossing-".$cross_abbreviated_name."', 'cross=".$goods_cross_id."')";
        $res4 = mysql_query($query4);
		}
		else {
		    
			$query_num = mysql_query("SELECT * FROM goods_cross ORDER BY goods_cross_id DESC LIMIT 1");
            $nc = mysql_fetch_array($query_num);
    
            $crossid = $nc["goods_cross_id"]+1;
			
			$query = "INSERT INTO goods_cross (goods_cross_id, goods_id, manufacturer_id, cross_name, cross_abbreviated_name, tip_cross, equipment_manufacturer)
                    VALUES ('$crossid', '$goods_id', '$manufacturer_id', '$cross_name', '$cross_abbreviated_name', '$tip_cross', '$equipment_manufacturer')";        
            $res = mysql_query($query) or die(mysql_error());
			
			$query4 = "INSERT INTO url_alias (sef, view) VALUES ('crossing-".$cross_abbreviated_name."', 'cross=".$crossid."')";
            $res4 = mysql_query($query4);
			
		}
		
		$name2=str_replace(",","",$manufacturer_name);
   		$name2=str_replace(".","",$name2);
		$name2=str_replace("/","",$name2);
		$name2=str_replace("*","",$name2);
    	$name2=str_replace("-","",$name2);
    	$name2=str_replace("+","",$name2);	
		$name2=str_replace(" ","",$name2);
		$name2=str_replace("  ","",$name2);
        
		$query5 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$name2."".$cross_abbreviated_name."')";        
        $res5 = mysql_query($query5) or die(mysql_error());
		$query6 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$cross_abbreviated_name."".$name2."')";        
        $res6 = mysql_query($query6) or die(mysql_error());
		
	} 

}
echo "<div class=\"info_okk\"><div class=\"info_okk_text\"><b>Информация</b><br>Кросс-номера успешно импортированы!</div></div>";

break;
  
case "1" :

$fileprod = $_POST["fileprod"];


if (isset($_POST['upload_file']))
 {      
        $file_type = substr($_FILES['fileprod']['name'], -3);
	    $_FILES['fileprod']['name'] = mt_rand(1,100).rand(100,1054).mt_rand(10,150).".".$file_type;
	      
	    if($_FILES['fileprod']['size'] > 1024*1*1024)
	    {
	    	header( "Location: error.php?mod=error_7" );
	    }
	    else if( !copy($_FILES['fileprod']['tmp_name'], "xls/".$_FILES['fileprod']['name']) )
	    {
	    	echo "Ошибка загрузки файла!";
	    }
	    else
	    {  
          
               echo "<div class=\"info_okk\"><div class=\"info_okk_text\"><b>Информация</b><br>Файл загружен, подтвердите загруженные данные!</div></div>";

               $filecsv = $_FILES['fileprod']['name'];

               $data = File("xls/$filecsv");

echo "<form action='?mod=2' name=form method=post>
    <div class=\"cont_table\">
        <div class=\"cont_th\"><span>Импорт кросс-номеров:</span></div>
        <div class=\"cont_tr\"><table><tr class=\"cont_td_name\">";

$dat_arr = explode(";", $data[0]);

for ($p=0;$p<count($dat_arr);$p++) {

   echo "<th class=\"tdz_3\">$dat_arr[$p]";

}

echo "</tr>";

for ($i=1;$i<count($data);$i++) {
 
  list($a, $b, $c, $d, $e, $f, $k) = explode(";", $data[$i]);

  $position = $i+1;
  
  $f = iconv ("CP1251", "UTF-8", $f);
  $k = iconv ("CP1251", "UTF-8", $k);
  $c = iconv ("CP1251", "UTF-8", $c);
  $d = iconv ("CP1251", "UTF-8", $d);
  
  if($f=="Внешняя часть") {$f = "1";}
  if($f=="Внутренняя часть") {$f = "2";}
  if($f=="Не определено") {$f = "3";}
  if($f=="Комплект") {$f = "4";}
  $k= trim($k);

if($k=="Да") {$k = "1";}
elseif($k=="Нет") {$k = "2";}

$sql = mysql_query("SELECT*FROM manufacturer WHERE manufacturer_name = '$e'");
$rmnf = mysql_fetch_array($sql);
$manufacturer_id = $rmnf["manufacturer_id"];

$sqlt = mysql_query("SELECT*FROM goods WHERE article = '$b'");
$rmnft = mysql_fetch_array($sqlt);
$goods_id = $rmnft["goods_id"];

if($goods_id !="") {

  echo "<tr class=\"cont_td_znach\">
  	        <td class=\"tdz_3\">$a<input name=\"a[]\" type=\"hidden\" value=\"$a\"></td>
            <td class=\"tdz_3\">$goods_id<input name=\"b[]\" type=\"hidden\" value=\"$goods_id\"></td>
			<td class=\"tdz_3\">$c<input name=\"c[]\" type=\"hidden\" value=\"$c\"></td>
			<td class=\"tdz_3\">$d<input name=\"d[]\" type=\"hidden\" value=\"$d\"></td>
			<td class=\"tdz_3\">$manufacturer_id<input name=\"e[]\" type=\"hidden\" value=\"$manufacturer_id\"></td>
			<td class=\"tdz_3\">$f<input name=\"f[]\" type=\"hidden\" value=\"$f\"></td>
			<td class=\"tdz_3\">$k<input name=\"k[]\" type=\"hidden\" value=\"$k\"></td>
        </tr>";
}
}

echo "</table>
  </div>
  </div> <!-- .content -->
    <div class=\"cont_btn\">	
	         <input type=\"submit\" class=\"btn-success\" value=\"Загрузить данные\">
    </div></form>";



  }    
}

break;


default:
 
echo "<form action=\"?mod=1\" method=\"post\" enctype=\"multipart/form-data\">
        <div class=\"cont_table\">
        <div class=\"cont_th\"><span>Импорт кросс-номеров:</span></div>
        <div class=\"cont_tr\">
        <div class=\"cont_td_1\">Загрузить файл .csv <font color=\"#FF0000\">*</font></div><div class=\"cont_td_2\"><input type=\"file\" name=\"fileprod\">
                <br /><font color=\"#999999\" size=\"2\">Загрузите файл в формате .csv</font></div>
	    </div>
    </div>
    <div class=\"cont_btn\">	
	         <input type=\"submit\" name=\"upload_file\" class=\"btn-success\" value=\"Загрузить файл\">
    </div>

</form>";
    
break;
}
 
  ?> 