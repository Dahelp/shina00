<?php

$file = "https://bypcms.ru/download/".$myscript."/".$myscript."-".$html.".zip";
$path = "../admin/templates/".$myscript."-".$html.".zip";
copy($file, $path);
			
$zip = new ZipArchive;
if ($zip->open($path) === TRUE) {

$zip->extractTo('../');
$zip->close();
	
	$query_upd = "UPDATE options SET znachenie = '$html' WHERE alt_name = 'my_version_script'";
    $res_upd = mysql_query($query_upd) or die(mysql_error());
	  
	@unlink($path);
	$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Вы успешно обновили скрипт до версии $html</div></div>";
    echo '<meta http-equiv="refresh" content="0;URL=?view=pages">';
	
} else {
    echo "<div class='w_warning'><div class='wmsg'>Ошибка! обновление не было запущено.</div></div>";
}
    
?>