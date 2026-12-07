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
 Файл: edit_news.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование новости
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Новости</h1></div>
    <div class="admin_mn">
        <a href="?view=news" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_news" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>	

<?php
if(isset($_SESSION['edit_news']['res'])){
    echo $_SESSION['edit_news']['res'];
    unset($_SESSION['edit_news']['res']);
}
?>
<div id="tid" style="display: none;"><?=$get_news['news_id']?></div>
<div id="put" style="display: none;">news</div>

<form action="" method="post" enctype="multipart/form-data">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование новости:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название новости:</div><div class="cont_td_2"><input class="form-control" type="text" name="name" value="<?=htmlspecialchars($get_news['name'])?>" /></div>
	        <div class="cont_td_1">Дата новости:</div><div class="cont_td_2"><input class="form-control" type="text" name="date" value="<?=$get_news['date']?>" /></div>
			<div class="cont_td_1">Краткий текст новости:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="full-text" name="anons"><?=$get_news['anons']?></textarea>
<script type="text/javascript">
	CKEDITOR.replace( 'editor1' );
</script>
		</div>
	   <div class="cont_td_1">Полный текст новости:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor2" class="full-text" name="text"><?=$get_news['text']?></textarea>
<script type="text/javascript">
	CKEDITOR.replace( 'editor2' );
</script>
		</div>
		    <div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
				<?php if($get_news['hide']=="show") { $hide = "Активный"; $hide_show = "show"; }
						if($get_news['hide']=="hide") { $hide = "Не активный"; $hide_show = "hide"; }
					?>
				 <option value="<?=$hide_show?>" /><?=$hide?></option>
				 <option value="" />------------</option>
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
            </div>
		<div class="cont_td_1">Фото:<br /><span class="small">Для удаления картинки кликните по ней</span></div><div class="cont_td_2">
		<?php if($get_news['img'] =='' ) { echo "<input type=\"file\" name=\"baseimg\" />"; }
		else { echo "<div class=\"baseimg\">$baseimg</div>"; }
		?>		
		</div>
		<div class="cont_td_1">Картинки галереи:<br /><span class="small">Для удаления картинки кликните по ней</span></div><div class="cont_td_2"><div class="slideimg"><?=$imgslide?></div><div id="filesUpload"></div></div>
		<div class="cont_td_1"></div><div class="cont_td_2">
            <div id="butUpload">Выбрать файл</div>            
        </div>
	    </div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
	<div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=$get_news['url_alt']?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=$get_news['title']?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=$get_news['description']?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=$get_news['keywords']?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>	
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
<script type="text/javascript">
// загрузка картинок
var button = $("#butUpload"), interval; // кнопка загрузки + интервал ожидания
var path = '<?=GALLERYNEWSIMG?>thumbs/'; // путь к папке превью
var add_id = $("#tid").text(); // ID товара
var put = $("#put").text(); // name tabl
new AjaxUpload(button, {
    action: './',
    name: 'userfile',
    data: {add_id: add_id, put: put},
    onSubmit: function(file, ext){
        if (! (ext && /^(jpg|png|jpeg|gif)$/i.test(ext))){
            alert('Запрещенный тип файла');
            // cancel upload
            return false;
        }
        button.text("Загрузка");
        this.disable();
        
        interval = window.setInterval(function(){
            var text = button.text();
            if(text.length < 11){
                button.text(text + '.');
            }else{
                button.text("Загрузка");
            }
        },300);
    },
    onComplete: function(file, response){
        button.text("Загрузить еще?");
        window.clearInterval(interval);
        this.enable();
        var res = JSON.parse(response);
        if(res.answer == "OK"){
            $("#filesUpload").append("<img src='" + path + res.file + "' />");
        }else{
            alert(res.answer);
        }
    }
});
</script>