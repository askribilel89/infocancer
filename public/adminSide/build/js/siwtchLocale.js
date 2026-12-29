$(document).ready(function(){   
	/// Generate ID
	function makeid() {
        var text = "";
        var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        for (var i = 0; i < 5; i++){
            text += possible.charAt(Math.floor(Math.random() * possible.length));
        }
        return text;
    }
	/// Local Tab
	$('.customTabButton').click(function(){
		$(this).addClass("active")
		var lang = $(this).data('display');
		$('.customTabButton').each(function(){
			$(this).removeClass("active")
			if( $(this).data('display') == lang ){
				$(this).addClass("active")
			}
		})
		//$('.customTabButton').removeClass("active")
		
		$( ".customTabContent" ).each(function( index ) {
			$(this).removeClass('active')
			if( $(this).hasClass(lang) ){
			  	$(this).addClass('active')
			}
		});

			$( ".pictoImg" ).each(function( index ) {
			$(this).removeClass('active')
		  	if( $(this).hasClass(lang) ){
		  	$(this).addClass('active')
		  }
		});

		return false;
	})
	/// Slug
	var slug = function(str) {
	    var $slug = '';
	    var trimmed = $.trim(str);
	    $slug = trimmed.replace(/[^a-z0-9-]/gi, '-').
	    replace(/-+/g, '-').
	    replace(/^-|-$/g, '');
	    return $slug.toLowerCase();
	}
	$( ".theSlugInutWilTakeThisInputValue" ).each(function( index ) {
		var parent_index = index;
	  	$(this).on('input',function(){
	  		var finalSlug = slug( $(this).val() )
	  		$( ".slugInputFromOriginalTextInput" ).each(function( index ) {
				var child_index = index;
			  	if(child_index == parent_index ){
			  		$(this).val(finalSlug)
			  	}
			});
	  	})
	});
	//// Check if empty data
	$('.sendRequestTranslatable').click(function(){

		var resultToPushData = true;
		// $( ".inputTestIfEmpty" ).each(function( index ) {
		//   	if( $(this).val() == '' && $(this).parent().parent().parent().parent().find('img').length == 0){
		//   		$(this).parent().find("label").addClass('emptyField')
		//   		resultToPushData = false;
		//   	}
		// });
		 return resultToPushData;
	})
	//FileUpload
	$('body').on('change', 'input:file',function(event){
        var reader = new FileReader();
        var img = document.createElement("img");
        var imageUrl;
        if($(this).parent().find('.DisplayImageAfterUpload').length == 0 ){
           $(this).parent().append('<div class="DisplayImageAfterUpload"></div>')
        }
        var output = $(this).parent().find('.DisplayImageAfterUpload');
        reader.onload = function(){
            img.src  = reader.result;
            output.append(img)
            localStorage.setItem('item',imageUrl)
        }
        output.toggle('slow')
        reader.readAsDataURL(event.target.files[0]);

    })
	

})