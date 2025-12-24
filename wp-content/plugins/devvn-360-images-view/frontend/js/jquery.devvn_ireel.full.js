(function($){
	$(document).ready(function(){
		$(".color_click").click(function(){
			var imagesList = $(this).data("preimage");
			var forImage = $(this).data("for");
			var thisTitle = $(this).data("title");
			var thisParents  = $(this).parents(".nav_color_wrap");
			var preimg = imagesList.split(',');
			$("#"+forImage).reel("images", preimg);
			thisParents.find('.title_color').html(thisTitle);
		});
		$(".color_click").hover(function(){
			var thisTitle = $(this).data("title");
			var thisParents  = $(this).parents(".nav_color_wrap");
			thisParents.find('.title_color').html(thisTitle);
		});
	});
})(jQuery);