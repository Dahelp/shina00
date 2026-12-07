<?php defined('BYPSHOP') or die('Access denied');
$vendor = $_GET["vendor"];

$title="Шины для квадроциклов $vendor | Подбор резины на квадроцикл $vendor по модели";
$description = "Мы предлагаем вам подобрать шины для квадроцикла $vendor по модели! В нашем интернет магазине вы можете узнать подходящие на ваш квадроцикл размеры шин, включая актуальную информацию об их наличии и ценах. Доставка покрышек по всей России транспортными компаниями!";
$keywords = "шины на квадроцикл $vendor, подбор шин по модели $vendor";

$parents = "2";

include("includes/header.php"); ?>

<div class="pages-cat">
		<ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>technics_vendor"><span itemprop="name">Производители квадроциклов</span><meta itemprop="position" content="2"></a></span></li> /
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem">Квадроциклы <?=$vendor?><meta itemprop="name" content="Квадроциклы <?=$vendor?>"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="4"></span></li>
		</ul>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?> 
<h1>Квадроциклы <?=$vendor?></h1>

<div class="menu2">
<?php 

$queryw=mysql_query("SELECT name_technics, model_technics, img_tech, url_alt_technics FROM technics WHERE name_technics = '".$vendor."'"); 
$total=mysql_num_rows($queryw); 

for($k = 0; $k < $total; $k++) {
    $comp=mysql_fetch_array($queryw);
	
        $model_technics = $comp['model_technics'];		
		$name_technics = $comp['name_technics'];
		$url_alt_technics = $comp['url_alt_technics'];
		$img_tech = $comp['img_tech'];
		
		echo "<a href=\"/".$url_alt_technics."".PREFIX."\" title=\"$name_technics $model_technics\">
				<div class=\"p_cat\">
					<div class=\"cb-img\">	
						<img src=\"../userfiles/technics/baseimg/$img_tech\" alt=\"".$name_technics." ".$model_technics."\" title=\"".$name_technics." ".$model_technics."\" width=\"150\" />
					</div>
					<div class=\"cb-span\">
						<h2>$model_technics</h2>
					</div>
				</div>
			</a>";
}

?></div>
<div class="clr"></div>
</div>
<?php include("includes/leftbar_technica.php"); ?>
<?php include("includes/footers.php"); ?>