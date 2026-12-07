$(document).ready(function(){
	// слайд информеров
    $(".toggle").click(function(){
        $(this).parent().next().slideToggle(500);
        
        if($(this).parent().attr("class") == "inf-down"){
            $(this).parent().removeClass("inf-down");
            $(this).parent().addClass("inf-up");
        }else{
            $(this).parent().removeClass("inf-up");
            $(this).parent().addClass("inf-down");
        }
    });
    // слайд информеров	
});