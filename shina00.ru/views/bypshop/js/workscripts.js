/* Filters */
$('body').on('change', '.w_sidebar select', function(){
	var uri = $(this).data('uri');
    var selected = $('.w_sidebar option:selected'),
        data = '';
    selected.each(function () {
		if(this.value !=''){
			data += this.value + ',';
		}else{
			data += '';
		}
		
    });
    if(data){
        $.ajax({
            url: 'https://shinaspec.ru/views/bypshop/ajax/filters.php',
            data: {filter: data},
            type: 'GET',
            beforeSend: function(){
                $('.preloader').fadeIn(300, function(){
                    $('.product-one').hide();
                });
            },
            success: function(res){
                $('.preloader').delay(500).fadeOut('slow', function(){
                    $('.product-one').html(res).fadeIn();
                    var url = location.search.replace(/filter(.+?)(&|$)/g, ''); //$2
                    var newURL = location.pathname + url + (location.search ? "&" : "?") + "filter=" + data;
                    newURL = newURL.replace('&&', '&');
                    newURL = newURL.replace('?&', '?');
                    //history.pushState({}, '', newURL);
					window.location=newURL;
                });
            },
            error: function () {
                alert('Ошибка!');
            }
        });
    }else{
        window.location = location.pathname;
    }
});

$(function(){
	$(".js-select2").select2({
			closeOnSelect : false,
			placeholder : "Click to select an option",
			allowHtml: true,
			allowClear: true,
			tags: true // создает новые опции на лету
		});

	$('.icons_select2').select2({
		width: "100%",
		templateSelection: iformat,
		templateResult: iformat,
		allowHtml: true,
		placeholder: "Click to select an option",
		dropdownParent: $( '.select-icon' ),//обавили класс
		allowClear: true,
		multiple: false
	});


	function iformat(icon, badge,) {
		var originalOption = icon.element;
		var originalOptionBadge = $(originalOption).data('badge');
	 
		return $('<span><i class="fa ' + $(originalOption).data('icon') + '"></i> ' + icon.text + '<span class="badge">' + originalOptionBadge + '</span></span>');
	}
})	

$(document).ready(function(){
	$('#main-slider').slick({
	  slidesToShow: 4,
	  slidesToScroll: 1,
	  centerPadding: '60px',
	  fade: false,
	  dots: true,
	  autoplay: true,
	  autoplaySpeed: 2000,
	  nextArrow: '<button class="arrows t3 slideNext"><img src="../views/bypshop/images/next-arrow1.svg" alt=""></button>',
	  prevArrow: '<button class="arrows t3 slidePrev"><img src="../views/bypshop/images/prev-arrow1.svg" alt=""></button>',
	  responsive: [{
		breakpoint: 900,
		settings: {
		  slidesToShow: 3,
		  autoplay: false
		}
	  }, {
		breakpoint: 767,
		settings: {
		  slidesToShow: 2,
		  autoplay: false
		}
	  }, {
		breakpoint: 567,
		settings: {
		  slidesToShow: 1,
		  autoplay: false
		}
	  }]
	});
	
	$('.it-right-slider').slick({
	  slidesToShow: 3,
	  slidesToScroll: 1,
	  fade: false,
	  dots: false,
	  autoplay: true,
	  autoplaySpeed: 2000,
	  nextArrow: '<button class="arrows t3 slideNext"><img src="../views/bypshop/images/next-arrow1.svg" alt=""></button>',
	  prevArrow: '<button class="arrows t3 slidePrev"><img src="../views/bypshop/images/prev-arrow1.svg" alt=""></button>',
	  responsive: [{
		breakpoint: 900,
		settings: {
		  slidesToShow: 2,
		  autoplay: true
		}
	  }, {
		breakpoint: 767,
		settings: {
		  slidesToShow: 2,
		  autoplay: true
		}
	  }, {
		breakpoint: 567,
		settings: {
		  slidesToShow: 1,
		  autoplay: true
		}
	  }]
	});
    
	$('.islit').hover(function () {
		  //   var top = $(this).offset().top - $('.islit-hover').outerHeight();
		  var left = $(this).offset().left + 20;
		  var wt = $(this).outerWidth();
		  $('.islit-hover').text($(this).data('text')).show();
		  var top = $(this).offset().top - $('.islit-hover').outerHeight();
		  $('.islit-hover').css({
			'top': top + 'px',
			'left': left + 'px',
			'width': wt + 'px'
		  });
		}, function () {
		  $('.islit-hover').hide();
		});
	
    /* ===Сортировка=== */
    $("#param_order").toggle(
        function(){
            $(".sort-wrap").css({'visibility': 'visible'});
        },
        function(){
            $(".sort-wrap").css({'visibility': 'hidden'});
        }
    );
    /* ===Сортировка=== */
    
    /* ===Авторизация=== */
    $("#auth").click(function(e){
        e.preventDefault();
        var login = $("#login").val();
        var pass = $("#pass").val();
        var auth = $("#auth").val();
        $.ajax({
           url: './',
           type: 'POST',
           data: {auth: auth, login: login, pass: pass},
           success: function(res){
                if(res != 'Поля логин/пароль должны быть заполнены!' && res != 'Логин/пароль введены неверно!'){
                    // если пользователь успешно авторизован
                    $(".authform").hide().fadeIn(500).html(res + '<a href="?do=logout">Выход</a>');
                    // удаляем лишние поля заказа
                    $(".notauth").fadeOut(500);
                    setTimeout(function(){
                        $(".notauth").remove();
                    }, 500);
                }else{
                    // если авторизация неудачна
                    $(".error").remove();
                    $(".authform").append('<div class="error"></div>');
                    $(".error").hide().fadeIn(500).html(res);
                }
           },
           error: function(){
                alert("Error!");
           }
        });
    });
    /* ===Авторизация=== */
    
    /* ===Клавиша ENTER при пересчете=== */
    $(".kolvo").keypress(function(e){
        if(e.which == 13){
            return false;
        }
    });
    /* ===Клавиша ENTER при пересчете=== */
    
    /* ===Пересчет товаров в корзине=== */
    $(".kolvo").each(function(){
       var qty_start = $(this).val(); // кол-во до изменения
       
       $(this).change(function(){
           var qty = $(this).val(); // кол-во перед пересчетом
           var res = confirm("Пересчитать корзину?");
           if(res){
                var id = $(this).attr("id");
                id = id.substr(2);
                if(!parseInt(qty)){
                    qty = qty_start;
                }
                // передаем параметры
                window.location = "?view=cart&qty=" + qty + "&id=" + id;
           }else{
                // если отменен пересчет корзины
                $(this).val(qty_start);
           }
       }); 
    });
    /* ===Пересчет товаров в корзине=== */

      /* ===Клавиша ENTER при пересчете=== */
    $(".kolvo_work").keypress(function(e){
        if(e.which == 13){
            return false;
        }
    });
    /* ===Клавиша ENTER при пересчете=== */
    
    /* ===Пересчет товаров в корзине=== */
    $(".kolvo_work").each(function(){
       var qty_start = $(this).val(); // кол-во до изменения
       
       $(this).change(function(){
           var qty_work = $(this).val(); // кол-во перед пересчетом
           var res = confirm("Пересчитать корзину?");
           if(res){
                var id = $(this).attr("id");
                id = id.substr(2);
                if(!parseInt(qty_work)){
                    qty_work = qty_start;
                }
                // передаем параметры
                window.location = "?view=workcart&qty_work=" + qty_work + "&id=" + id;
           }else{
                // если отменен пересчет корзины
                $(this).val(qty_start);
           }
       }); 
    });
    /* ===Пересчет товаров в корзине=== */

});

// reduce product id modal
$('body').on('click', '.my-minus', function(){
    var id = $(this).data('id');
    $.ajax({
        url: '../views/bypshop/ajax/minus_modal.php',
        data: {id: id},
        type: 'GET',
        success: function(res){
		
            recalCart(res);
        },
        error: function(){
            alert('Ошибка при пересчёте!');
        }
    });
});

// increase product id modal
$('body').on('click', '.my-plus', function(){
    var id = $(this).data('id');
    $.ajax({
        url: '../views/bypshop/ajax/plus_modal.php',
        data: {id: id},
        type: 'GET',
        success: function(res){
		
            recalCart(res);
        },
        error: function(){
            alert('Ошибка при пересчёте!');
        }
    });
});

// increase product id cart
$('body').on('click', '.my-plus-cart', function(){
    var id = $(this).data('id');
    $.ajax({
        url: '../views/bypshop/ajax/plus_cart.php',
        data: {id: id},
        type: 'GET',
        success: function(res){
		
            recalCart(res);
        },
        error: function(){
            alert('Ошибка при пересчёте!');
        }
    });
});

// reduce product id cart
$('body').on('click', '.my-minus-cart', function(){
    var id = $(this).data('id');
    $.ajax({
        url: '../views/bypshop/ajax/minus_cart.php',
        data: {id: id},
        type: 'GET',
        success: function(res){
		
            recalCart(res);
        },
        error: function(){
            alert('Ошибка при пересчёте!');
        }
    });
});

// delete product id cart
$('body').on('click', '.del-item-cart', function(){
    var id = $(this).data('id');
    $.ajax({
        url: '../views/bypshop/ajax/delete_cart.php',
        data: {id: id},
        type: 'GET',
        success: function(res){
			recalCart(res);
        },
        error: function(){
            alert('Error!');
        }
    });
});

// delete product id modal
$('body').on('click', '.del-item', function(){
    var id = $(this).data('id');
    $.ajax({
        url: '../views/bypshop/ajax/delete_modal.php',
        data: {id: id},
        type: 'GET',
        success: function(res){
            showCart(res);
		$('.korzina-'+id+'').attr('style', 'display: inherit !important');
		$('.vkorzine-'+id+'').css('display', 'none');
		recalCart(res);	
        },
        error: function(){
            alert('Error!');
        }
    });
});

$('body').on('click', '.addtocart', function(){
    var id = $(this).data('id'),
		max = $(this).data('max'),
        qty = 1;
    $.ajax({
        url: '../views/bypshop/ajax/ajax_cart.php',
        data: {id: id, qty: qty, max:max},
        type: 'GET',
        success: function(res){
			showCart(res);
			$('.korzina-'+id+'').attr('style', 'display: none !important');
			$('.vkorzine-'+id+'').css('display', 'block');
        },
        error: function(){
            alert('Ошибка!');
        }
    });
});

function showCart(cart){
    if($.trim(cart) == '<h3>Корзина пуста</h3>'){
        $('#exampleModalLive .modal-footer a, #exampleModalLive .modal-footer .btn-primary').css('display', 'none');	
    }else{
        $('#exampleModalLive .modal-footer a, #exampleModalLive .modal-footer .btn-primary').css('display', 'inline-block');
    }
    $('#exampleModalLive .modal-body').html(cart);
    $('#exampleModalLive').modal();
	if($('.cart-qty').text()){
       	 $('.simpleCart_qty').html($('#exampleModalLive .cart-qty').text());	
    	}else{
        $('.simpleCart_qty').text('0');
    }
    if($('.cart-sum').text()){
        $('.simpleCart_total').html($('#exampleModalLive .cart-sum').text());	
    }else{
        $('.simpleCart_total').text('0');
    }
}

function getCart() {
    $.ajax({
        url: '../views/bypshop/ajax/cart_show.php',
        type: 'GET',
        success: function(res){
            showCart(res);		
        },
        error: function(){
            alert('Ошибка! Попробуйте позже');
        }
    });
}

function clearCart() {
    $.ajax({
        url: '../views/bypshop/ajax/clear_cart.php',
        type: 'GET',
        success: function(res){
            showCart(res);
			$('.clear-korzina').attr('style', 'inline-display: block !important');
			$('.clear-vkorzine').css('display', 'none');
			recalCart(res);
        },
        error: function(){
            alert('Ошибка! Попробуйте позже');
        }
    });
}

// promo id cart
$('body').on('click', '.btn-promo', function(){
	var val = $('.vpromo').val();//Получаем данные из input
	$.ajax({
        url: '../views/bypshop/ajax/promocart.php',
		data: {val: val},
        type: 'GET',
        success: function(res){		
			recalCart(res);
        },
        error: function(){
            alert('Ошибка при пересчёте!');
        }
    });    
});

function clearPromo() {
    $.ajax({
        url: '../views/bypshop/ajax/clearpromo.php',
        type: 'GET',
        success: function(res){
			recalCart(res);
        },
        error: function(){
            alert('Ошибка! Попробуйте позже');
        }
    });
}

function recalCart(cart){
	if($.trim(cart) == '<h3>Корзина пуста</h3>'){
        $('#exampleModalLive .modal-footer a, #exampleModalLive .modal-footer .btn-primary').css('display', 'none');	
   	}else{
        $('#exampleModalLive .modal-footer a, #exampleModalLive .modal-footer .btn-primary').css('display', 'inline-block');
	}
    $('#exampleModalLive .modal-body').html(cart);
	$('#prodcart').html(cart);
	var qty = $('#prodcart .cart-qty').text();
	if(qty>0){
		$('.simpleCart_qty').html($('#exampleModalLive .cart-qty').text());	
    }else{
      	$('.simpleCart_qty').text('0');
		$('.cart-block').css('display', 'none');
		$('.cart-no-product').css('display', 'block');
   	}
  	if($('.cart-sum').text()){
   	     $('.simpleCart_total').html($('#exampleModalLive .cart-sum').text());	
  	}else{
   	     $('.simpleCart_total').text('0');
   	}

}

$(window).ready(function(){
p = $('.popup__overlay')
$('#popup__toggle').click(function() {
    p.css('display', 'block')
})
p = $('.popup__overlay')
$('#callback').click(function() {
    p.css('display', 'block')
})
p.click(function(event) {
    e = event || window.event
    if (e.target == this) {
        $(p).css('display', 'none')
    }
})
$('.popup__close').click(function() {
    p.css('display', 'none')
})
});

$('body').on('click', '.burger', function(){
	var element = document.querySelector('.nav__wrap');
	element.classList.add('active');
});
$('body').on('click', '.close-nav', function(){
	var element = document.querySelector('.nav__wrap');
	element.classList.remove('active');
});

/* podbor */
$('body').on('change', '.technica select', function(){

    var technica = $(".technica option:selected").val();
    $.ajax({
        url: '../views/bypshop/ajax/json_test.php',
        data: {technica:technica},
        type: 'GET',
        success: function(res){
		
            alert('ок');
        },
        error: function(){
            alert('Ошибка при пересчёте!');
        }
    });
});

$(window).ready(function(){
// читаем ввод с клавиатуры
	$("#search_box").keyup(function(I){
		// определяем какие действия нужно делать при нажатии на клавиатуру
		switch(I.keyCode) {
			// игнорируем нажатия на эти клавишы
			case 13:  // enter
			case 27:  // escape
			case 38:  // стрелка вверх
			case 40:  // стрелка вниз
			break;

			default:
				// производим поиск только при вводе более 2х символов
				if($(this).val().length>2){

					input_initial_value = $(this).val();
					// производим AJAX запрос к /ajax/ajax.php, передаем ему GET search, в который мы помещаем наш запрос
					
					$.ajax({
					url: '../views/bypshop/ajax/podbor_ajax.php',
					data: {search:$(this).val()},
					type: 'GET',
					success: function(res){					
						$('.product-one').html(res).fadeIn();
					},
					error: function(){
						alert('Ошибка при пересчёте!');
					}
    });
					
					
					
					
				}
			break;
		}
	});
});