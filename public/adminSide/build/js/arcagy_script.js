$(document).ready(function() {
	$('body').on('click', '.view_sub_menu',function(event) {
		var col_parent_div = $(this).parent().parent().parent();		
		var real_parent_index = $(this).parent().index()
		var parent_id = $(this).parent().parent().parent().data('parent')
		var actual_id = $(this).data('id');
		showHidelementFunction($(this),col_parent_div,real_parent_index)
	});
	
	$('body').on('click', '.edi_menu',function(event) {
		var link = $(this).data('href')
		$(location).attr('href', link);
	});

	$('body').on('click', '.clone_menu',function(event) {
		var link = $(this).data('href')
		$(location).attr('href', link);
	});

	$('body').on('click', '.view_page',function(event) {
		var link = $(this).data('href')
		window.open(link,'_blank');
	});

	$('body').on('click', '.ajax_call_class',function(event) {
		var object = $(this).data('object')
		var id  = $(this).data('id')
		var action = $(this).data('action')
		var level = $(this).parent().data('level')
		if ( object == 'view_child' ){
			getChildrenFromParentWithAjaxCallFunction(level,action,id)
		}else if(object == 'delete')  {
			if (confirm("Veillez confirmer votre demande ") == true){
				deletepageWithAjaxCallFunction(action,id)
				$(this).parent().remove()
			}
		}	
	});

	$('.col_Menu').each(function(index, el) {
		 $(this).find('.menu-content').sortable({
	        stop: function(event, ui) {
	        	$.map($(this).find('.main_menu_editor'), function(el) {
	        		updatePageOrderAjaxCallFunction( $(el).data('id'), $(el).index() );
	            })
	            successMessageOnUpdatePositionFunction()
	        },  
	    });
	});

	$('.add_menu').click(function(event) {
		var parent_id = $(this).parent().data('parent');
		var level = $(this).data('level')
		localStorage.setItem("level",level)
		$('.parent_page_select_a_choice').val(parent_id)
	});

	$('.sendRequest').click(function(event) {
		if ( $('.page_title').val() == '' ){
			$('.page_title').parent().find('label').addClass('error_label')
			$('.page_title').addClass('error_input')
		}
		if ( $('.page_url').val() == '' ){
			$('.page_url').parent().find('label').addClass('error_label')
			$('.page_url').addClass('error_input')
		}
		if ( $('.page_title').val() != '' || $('.page_url').val() != '' ){
			
			var action = $('.addNewpageWithAjaxForm').data('action');
			var data = $(".addNewpageWithAjaxForm").serialize();
			var level = localStorage.getItem("level")
			
			$('.page_title').parent().find('label').removeClass('error_label')
			$('.page_title').removeClass('error_input')
			$('.page_url').parent().find('label').removeClass('error_label')
			$('.page_url').removeClass('error_input')
			
			addNewPageWithAjaxCallFunction(data,action,level)
		}
	});
	$('.info_page').find('.panel').find('.panel-heading').click(function(event) {
		var this_index = $(this).parent().index()
		$('.info_page').find('.panel').each(function(index, el) {
			
			if ( index != this_index){
				$(this).removeClass('active');
			}
		});
		$(this).parent().toggleClass('active');
	});
	$('.submitResetButtons').find('.sendRequestTranslatable').click(function(event) {
		var count = 0;
		$('.requiredInput').each(function(index, el) {
			if ( $(this).val() == '' ){
				$(this).addClass('danger_input')
				$(this).parent().find('label').addClass('danger_label')

				count++;
			}else{
				$(this).removeClass('danger_input')
				$(this).parent().find('label').removeClass('danger_label')
			}		
		});
		if ( count == 0 ){
			return true;
		}else{
			errorMessageOnAddageAction();
			return false;

		}
		
	});

});