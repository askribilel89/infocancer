/** MENU EDITor **/
function activate_menu_and_desactivate_others(element,index_element){
	element.parent().parent().find('.main_menu_editor').each(function(index, el) {
		$(this).addClass('desavtivated');
		if ( $(this).index() == index_element || $(this).hasClass('add_menu') ){
			$(this).toggleClass('desavtivated');
		}
	});
}

function reset_menus(element){
	element.parent().parent().find('.main_menu_editor').each(function(index, el) {
		$(this).removeClass('desavtivated');
	});
}

function showHidelementFunction(main_element,col_parent_div,real_parent_index){
	if(  col_parent_div.hasClass('level_one') ){
		if ( $('.level_two').hasClass('active') ){
			$('.level_two').removeClass('active')
			$('.level_three').removeClass('active')
			$('.level_four').removeClass('active')
			$('.level_five').removeClass('active')
			reset_menus(main_element)
		}else{
			$('.level_two').addClass('active')
			$('.level_two').attr( 'data-parent',main_element.data('id') );
			activate_menu_and_desactivate_others(main_element,real_parent_index)
		}
		
	}else if( col_parent_div.hasClass('level_two') ){
		if ( $('.level_three').hasClass('active') ){
			$('.level_three').removeClass('active')
			$('.level_four').removeClass('active')
			$('.level_five').removeClass('active')
			reset_menus(main_element)
		}else{
			$('.level_three').addClass('active')
			$('.level_three').attr( 'data-parent',main_element.data('id') );
			activate_menu_and_desactivate_others(main_element,real_parent_index)
		}
	}else if( col_parent_div.hasClass('level_three') ){
		if ( $('.level_four').hasClass('active')){
			$('.level_four').removeClass('active')
			$('.level_five').removeClass('active')
			reset_menus(main_element)
		}else{
			$('.level_four').addClass('active')
			$('.level_four').attr( 'data-parent',main_element.data('id') );
			activate_menu_and_desactivate_others(main_element,real_parent_index)
		}
	}else if( col_parent_div.hasClass('level_four') ){
		if ( $('.level_five').hasClass('active') ){
			$('.level_five').removeClass('active')
			reset_menus(main_element)
		}else{
			$('.level_five').addClass('active')
			$('.level_five').attr( 'data-parent',main_element.data('id') );
			activate_menu_and_desactivate_others(main_element,real_parent_index)
		}
	}else if( col_parent_div.hasClass('level_five') ){
		if ( $('.level_five').hasClass('active')){
			$('.level_five').removeClass('active')
			reset_menus(main_element)
		}else{
			$('.level_five').addClass('active')
			$('.level_five').attr( 'data-parent',main_element.data('id') );
			activate_menu_and_desactivate_others(main_element,real_parent_index)
		}
	}
}

function testWichColmnWichDataBeDisplayed(level){
	var element_class = "";
	if ( level == 1 ){
		element_class = "level_two";
	}else if( level == 2 ){
		element_class = "level_three";
	}else if( level == 3 ){
		element_class = "level_four";
	}else if( level == 4 ){
		element_class = "level_five";
	}
	return element_class;
}
function testWichColmnWichDataBeDisplayedInAddedElement(level){
	var element_class = "";
	if ( level == 1 ){
		element_class = "level_one";
	}else if( level == 2 ){
		element_class = "level_two";
	}else if( level == 3 ){
		element_class = "level_three";
	}else if( level == 4 ){
		element_class = "level_four";
	}else if( level == 4 ){
		element_class = "level_five";
	}
	return element_class;
}
 
function displayChildrenPagesInTwigByFetchingItFromAjaxCall(level,element,data){
	element.find('.menu-content').empty();
	role_editor=$('.level_one .menu-content .main_menu_editor').hasClass('role_editor')
	var content = '';
	var visibleClass = '';
	for( i = 0; i < data.pages.length ; i++ ){
		visibleClass = '';
		if(data.pages[i].online == 0)
			visibleClass = 'offline';
		content= content+'<div class="main_menu_editor ';
		if(role_editor==true){
			content= content+'role_editor '
		}
		content=content+visibleClass+'" data-level="'+(level+1)+'" data-id="'+data.pages[i].id+'" '+
			'<span class=" menu-title">'+data.pages[i].title+'</span>';
			if(role_editor==false)
			{
			content=content+
			'<span class=" icons_ clone_menu" '+
				'data-href="'+icmenus_index+data.pages[i].id+'/clone">'+
				'<i class="fas fa-clone"></i>'+
			'</span>';
			}
			content=content+'<span class=" icons_ view_page" data-href="../'+data.pages[i].url+'" >'+
				'<i class="fas fa-eye"></i>'+
			'</span>'+
			'<span class=" icons_ edi_menu" '+
				'data-href="'+icmenus_index+data.pages[i].id+'/edit">'+
				'<i class="fas fa-edit"></i>'+
			'</span>';

			if ( level != "level_five" ){
				content= content+'<span class=" icons_ view_sub_menu ajax_call_class" data-object="view_child"  data-id="'+data.pages[i].id+'" '+
						'data-action="'+fetchChildrenFromParentLink+'">'+
						'<i class="fas fa-angle-right"></i>'+
					'</span>'+
				'</div>';
			}else{
				content= content+"</div>"
			}
		
	}
	element.find('.menu-content').append(content)
}

function displayNewEstElementAdded(level,element,data){
	var content = '<div class="main_menu_editor" data-level="'+level+'" data-id="'+data.page.id+'" '+
			'<span class=" menu-title">'+data.page.title+'</span>'+
			'<span class=" icons_ view_page" data-href="../'+data.page.url+'" >'+
				'<i class="fas fa-eye"></i>'+
			'</span>'+
			'<span class=" icons_ edi_menu" '+
				'data-href="'+icmenus_index+data.page.id+'/edit">'+
				'<i class="fas fa-edit"></i>'+
			'</span>'+
			'<span class=" icons_ view_sub_menu ajax_call_class" data-object="view_child"  data-id="'+data.page.id+'" '+
				'data-action="'+fetchChildrenFromParentLink+'">'+
				'<i class="fas fa-angle-right"></i>'+
			'</span>'+
		'</div>';
	element.find('.menu-content').append(content)
}

function getChildrenFromParentWithAjaxCallFunction(level,action,page_id){
	var element_class = testWichColmnWichDataBeDisplayed(level)
	if ( element_class != '' ){
		var element = $('.'+element_class)
	}
	$.ajax({
		type: 'POST',
		url: action,
		data: {id:page_id},
		dataType: 'json',
		success:function(data){
			if (data.result != 0){
				var count = Object.keys(data.pages).length;
	  			if ( count > 0 ){
	  				displayChildrenPagesInTwigByFetchingItFromAjaxCall(level,element,data)
	  			}
			}			
		},
		error:function(result){
			errorMessageOnAction()
		}
    })
}
 
function deletepageWithAjaxCallFunction(action,page_id){
	$.ajax({
		type: 'POST',
		url: action,
		data: {id:page_id},
		dataType: 'json',
		success:function(data){
			if( data.result == 1 ){
				successMessageOnDeleteFunction()
			}else{
				errorMessageOnAction()
			}
		},
		error:function(result){
			errorMessageOnAction()
		}
    })
}

function updatePageOrderAjaxCallFunction(page_id,page_position){
	$.ajax({
		type: 'POST',
		url: updatePagePositionLink,
		data: {id:page_id , position:page_position},
		dataType: 'json',
		success:function(data){

		},
		error:function(result){
			errorMessageOnAction()
		}
    })	
}

function addNewPageWithAjaxCallFunction(data,action,level){
	var element_class = testWichColmnWichDataBeDisplayedInAddedElement(level)
	console.log(element_class)
	if ( element_class != '' ){
		var element = $('.'+element_class)
		console.log(element)
	}
	$.ajax({
		type: 'POST',
		url: action,
		data: data,
		dataType: 'json',
		success:function(data){
			if( data.result == 1 ){
				successMessageOnPageAddFunction()
				displayNewEstElementAdded(level,element,data)
				$('#modal').modal('hide');
			}else{
				errorMessageOnAction()
			}
		},
		error:function(result){
			errorMessageOnAction()
		}
    })
}

function errorMessageOnAction(){
	new PNotify({
      	title: 'Action Non Effectué',
      	text: 'Action Non Effectué',
      	type: 'error',
      	styling: 'bootstrap3'
  	});
}

function errorMessageOnAddageAction(){
	new PNotify({
      	title: 'Action Non Effectué',
      	text: 'Vérifier les champs obligatoires (*)',
      	type: 'error',
      	styling: 'bootstrap3'
  	});
}

function successMessageOnPageAddFunction(){
	new PNotify({
      title: 'Ajout Effectué',
      text: 'la page a été ajoutée',
      type: 'success',
      styling: 'bootstrap3'
  });
}

function successMessageOnDeleteFunction(){
	new PNotify({
      title: 'Suppression Effectuée',
      text: 'la page a été supprimée',
      type: 'success',
      styling: 'bootstrap3'
  });
}

function successMessageOnUpdatePositionFunction(){
	new PNotify({
      title: 'Ordre Effectué',
      text: 'le nouveau ordre des pages a été effectué',
      type: 'success',
      styling: 'bootstrap3'
  });
}
