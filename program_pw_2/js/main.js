$(document).ready(function(){
    $('.dropdown-submenu a.level2').on("click", function(e){
      $(this).next('ul').toggle();
      e.stopPropagation();
      e.preventDefault();
    });
  });