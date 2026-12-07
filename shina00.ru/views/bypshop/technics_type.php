<?php defined('BYPSHOP') or die('Access denied');

$title="Подбор шин на спецтехнику по маркам техники";
$description = "Подбор шин на спецтехнику по маркам техники";
$keywords = "";

include("includes/header.php"); ?>
<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>

	    <div class="cont_index" itemscope itemtype="http://schema.org/Product">
		
		<ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem">Подбор шин на спецтехнику по маркам техники<meta itemprop="name" content="Подбор шин на спецтехнику по маркам техники"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="2"></span></li>
		</ul>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?>
<h1>Подбор шин на спецтехнику по маркам техники</h1>
<div class="tech_1 col-md-12">
<?php 
	$sqlt = mysql_query("SELECT name_technics FROM technics GROUP BY name_technics");
	$rest = mysql_num_rows($sqlt);
	
	if($rest > 0){
		for($i=0; $i<$rest; $i++){
		$t = mysql_fetch_array($sqlt);
?>
		<div class="tech-vendor col-md-3">		
			<a href="/technics_vendor<?=PREFIX?>?vendor=<?=$t["name_technics"]?>">
				<img src="../userfiles/technics/vendor/<?=$t["name_technics"]?>.jpg" class="telo2" alt="Шины на <?=$t["name_technics"]?> подобрать" title="Шины на <?=$t["name_technics"]?> подобрать">
			</a>
		</div>
	<?php } } ?>
	</div>
</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>