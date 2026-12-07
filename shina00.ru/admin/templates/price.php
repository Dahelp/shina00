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
 Файл: price.php
-----------------------------------------------------
 Назначение: админпанель -> Прайс товаров
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Прайс товаров</h1></div>
    <div class="admin_mn">
        <a href="?shop=price" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_product" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php include("includes/search_blok.php"); ?>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?>

<div class="cont_inform">
<!-- Аккордеон -->
<ul class="cont_li" id="accordion">
    <?php foreach($price as $key => $item): ?>
        <?php if(count($item) > 1): // если это родительская категория ?>
		
        <h3><li class="cont_podkat"><a style="font-size: 16px;" href="#"><?=$item[0]?></a></li></h3>
            <ul class="cont_podkat_li">
                <?php foreach($item['sub'] as $key => $sub): ?>
                <li><a <?=active_url("category=$key")?> href="?shop=cat&amp;category=<?=$key?>"><?=$sub?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php elseif($item[0]): // если самостоятельная категория ?>
            <li><a <?=active_url("category=$key")?> href="?shop=cat&amp;category=<?=$key?>"><?=$item[0]?></a></li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>
<!-- Аккордеон -->
</div> <!-- .content -->
