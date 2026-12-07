<?php defined('BYPSHOP') or die('Access denied'); 

$title = "Карта сайта";
include("includes/header.php"); 

?>
<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>
	    <div class="cont_index">
    	<ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
            <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
	        <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem">Карта сайта<meta itemprop="name" content="Карта сайта"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="2"></span></li>
        </ul>
<h1>Карта сайта</h1>

<?php
$sql_pg = mysql_query("SELECT*FROM pages");
$pgres = mysql_num_rows($sql_pg);
if($pgres>0) {
echo "<h2>Страницы сайта</h2>";
echo "<li><a href=\"https://shina00.ru/catalog.html\">Каталог товаров</a></li>";
for($i=0; $i<$pgres; $i++) {
   $pg = mysql_fetch_array($sql_pg);   
   echo "<li><a href=\"/".$pg["url_alt"]."".PREFIX."\">".$pg["name"]."</a></li>";
}
}
?>
</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>