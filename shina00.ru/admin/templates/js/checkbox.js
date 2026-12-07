$(function () {
$("#selall").click(function () {
      if (!$("#selall").is(":checked")){
           $(".checkbox").removeAttr("checked");
     }
     else{
          $(".checkbox").attr("checked","checked");
}

  });
});