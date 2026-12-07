$(document).ready(function(){
// удаление картинок
    $(".delimg_tech").on("click", function(){
        var res = confirm("Подтвердите удаление");
        if(!res) return false;
        
        var img_tech = $(this).attr("alt"); // имя картинки
        var rel = $(this).attr("rel"); // 0 - базовая картинка, 1 - картинка галереи
        var id_tech = $("#id_tech").text(); // ID товара
        $.ajax({
            url: "./",
            type: "POST",
            data: {img_tech: img_tech, rel: rel, id_tech: id_tech},
            success: function(res){
                if(rel == 0){
                    // базовая картинка
                    $(".baseimg").fadeOut(500, function(){
                        $(".baseimg").empty().fadeIn(500).html(res);
                    });
                }
            },
            error: function(){
                alert("Error");
            }
        });
    });
// удаление картинок
});