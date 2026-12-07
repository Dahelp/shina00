<?php
/*
=====================================================
 BYPCMS - Система управления сайтом
-----------------------------------------------------
 http://www.bypcms.ru/
-----------------------------------------------------
 Copyright (c) 2011
=====================================================
 Данный код защищен авторскими правами
=====================================================
 Файл: technics.php
-----------------------------------------------------
 Назначение: админпанель -> Модуль техника
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Техника</h1></div>
    <div class="admin_mn">
        <a href="?plag=technics" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_technics" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?>

<div class="cont_inform">
<!-- Аккордеон -->
<ul class="cd-accordion-menu animated">
    <?php 
		$sqlt = mysql_query("SELECT tip_technics FROM technics GROUP BY tip_technics"); 
		$rt = mysql_num_rows($sqlt);
		
		if($rt>0) {
			for($t=0; $t<$rt; $t++) {
				$tt=mysql_fetch_array($sqlt);
	?>
		
        <li class="has-children">
			<input type="checkbox" name ="group-<?=$t?>" id="group-<?=$t?>">
			<label for="group-<?=$t?>"><?=$tt["tip_technics"]?> <span><a href="?plag=technics_category&amp;tip_technics=<?=$tt["tip_technics"]?>">Все</a></span></label>
            <ul>
			
                <?php 
					$sqlp = mysql_query("SELECT tip_technics, name_technics, id_tech FROM technics WHERE tip_technics='".$tt["tip_technics"]."' GROUP BY name_technics");
					$pt = mysql_num_rows($sqlp);
					
					if($pt>0) {
						for($p=0; $p<$pt; $p++) {
							$pp = mysql_fetch_array($sqlp);
				?>
				<li class="has-children">
      				<input type="checkbox" name ="sub-group-<?=$t?>-<?=$p?>" id="sub-group-<?=$t?>-<?=$p?>">
					<label for="sub-group-<?=$t?>-<?=$p?>"><?=$pp["name_technics"]?> <span><a href="?plag=technics_category&amp;tip_technics=<?=$pp["tip_technics"]?>&amp;name_technics=<?=$pp["name_technics"]?>">Все</a></span></label>
					<ul>
						<?php 
							$schql3 = mysql_query("SELECT*FROM technics WHERE name_technics = '".$pp["name_technics"]."' AND tip_technics = '".$tt["tip_technics"]."'");
							$mt = mysql_num_rows($schql3);

							if($mt>0){
		
							for($m=0; $m<$mt; $m++) {
							$mm = mysql_fetch_array($schql3);
						?>							
							<li><a <?=active_url("category=".$mm["id_tech"]."")?> href="?plag=technics_category&amp;category=<?=$mm["id_tech"]?>" class="accord"><?=$mm["model_technics"]?></a></li>
						<?php } } ?>
					</ul>
				 </li>              
                <?php } } ?>
            </ul>
		</li>
	<?php } } ?>
</ul>

<!-- Аккордеон -->
</div> <!-- .content -->
