
    $('select#changeIdparent').on('change', function() {      
        $('input#adminbundle_icmenus_pereId').val($(this).val());
    });

   $( "#searchPage" ).keyup(function( event ) {
        event.preventDefault();
        var search = $(this).val();
        var url=$(this).attr('rel');

        $.ajax({
          type: 'GET',
          url: url,
          data:{search:search},
          success:function(data){
            if(search!=''){
                  var data = data.result;
                  var result = '';
                  for (var i = 0; i < data.length; i++) {
                    result += '<div class="main_menu_editor" data-level="1" data-id="'+data[i].id+'">'+
                                '<span class=" menu-title">'+data[i].libelle+'</span>'+
                                '<span class=" icons_ view_page" data-href="../infocancer-preprod/'+data[i].url+'">'+
                                    '<i class="fas fa-eye"></i>'+
                                '</span>'+
                                '<span class=" icons_ edi_menu" data-href="'+icmenus_index+data[i].id+'/edit">'+
                                    '<i class="fas fa-edit"></i>'+
                                '</span>'+
                              '</div>';
                  }

                  $('.heightBloc').css('height','auto');
                  $('.result_recherche #menu_content').html(result);
                  $('.result_recherche.fade').removeClass('out');
                  $('.result_recherche.fade').addClass('in');
            }else{
                $('.heightBloc').css('height','0');
                $('.result_recherche #menu_content').html('');
                $('.result_recherche.fade').removeClass('in');
                $('.result_recherche.fade').addClass('out');
            }
              
          },
          error:function(data){
          },
        });
                
    });

   $('select.choixChamp').on('change', function() {
      if(this.value == 'input' || this.value == 'textarea'){
        if(!$( this ).parents('.panel-body').find( ".choix_multiple" ).hasClass( "champ_invisible" ))
        {
            $( this ).parents('.panel-body').find( ".choix_multiple" ).addClass("champ_invisible");
        }
      }else{
        $( this ).parents('.panel-body').find( ".choix_multiple" ).removeClass("champ_invisible");
      }
    });
   $('body').on('click', '.bloc-separateur', function(){
        $('.addcontentype').get(0).click();
        $('.panel1:last-child').addClass('separator');
        $('.panel1:last-child .panel-title').html('Séparateur');
    }) 

    function makeid() {
        var text = "";
        var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        for (var i = 0; i < 5; i++){
            text += possible.charAt(Math.floor(Math.random() * possible.length));
        }
        return text;
    } 
    
    $( "form" ).submit(function( ) {
            $( ".field-required" ).each(function( index ) {
                var error = '';
                if($( this ).val()==''){
                    event.preventDefault();
                    error+='Le champ '+$( this ).data('name')+' est obligatoire<br>';
                }
                if(error!='')
                {
                    $( ".error.alert" ).html(error);
                    $( ".error.alert" ).css("display", "block" );
                    $("html, body").animate({ scrollTop: 0 }, 300);
                }
            });

            return true;
    });

       /** Remove Parent **/
    $('body').on('click', '.closeChildEnitity', function(){
        $(this).parent().parent().remove()
        $('.accordion').find('.panel1').each(function( index ) {
            var position =$(this).index();
            $(this).find('.form-group').find('.contentPosition').val(position )
        });
    }) 
     /** Remove Child **/
    $('body').on('click', '.closeChild', function(e){
        $(this).parent().parent().remove()
        $(this).parent().parent().find('.alert').each(function( index ) {
            var position =$(this).index();
            $(this).find('.form-group').find('.contentPosition').val(position)
        });
    })

    $('body').on('click', '.closeChildDoc',function(event) {
        var id  = $(this).data('id')
        var action = $(this).data('action')

        console.log("action : "+action+" id : "+id)
        
        $.ajax({
            type: 'POST',
            url: action,
            data: '',
            dataType: 'json',
            success:function(data){
                if( data.result == 1 ){
                    successMessageOnDeleteFunction()
                }else{
                    errorMessageOnAction()
                }
            },
            error:function(result){
                //successMessageOnDeleteFunction()
            }
        })
    });


    $('.form-group').each(function( index ) {
            if ( $(this).text() =='' ){
              $(this).hide()
            }
    });  

$('.addcontentype').click(function(e){
    e.preventDefault();
    var idCollap = makeid()
    var type = $(this).data('type');
    var count = $('.alert-infocancer').length;
    var label = $(this).data("label");
    var prototype = $(this).data('prototype');
    var indexParent = count;
    var newForm = prototype.replace(/__name__/g, indexParent);
    $(this).data('index', indexParent + 1);
    var childItem;
    if ($(this).data("child") !=undefined ){
        var childName =$(this).data("child");
        var childLabel =$(this).data("childlabel");
        var childPrototype =$(this).data("childprototype")
        var newFormChild = childPrototype.replace(/__name__/g, indexParent);
        childItem ='<a class="btn btn-primary btnAddChild" '+
            'data-label="'+childLabel+'" data-type="'+childName+'"'+
            'data-prototype=\''+newFormChild+' \'>Ajouter '+childLabel+'</a>';
        newForm = newForm +'<div class="childrenPast"></div>' + childItem
    }
    var daat =  '<div  class="panel1" id="panel">'+
    '<div class="alert alert-infocancer alert-dismissible fade in" role="alert">'+
                                                
        '<a  class="collapsed"  role="tab" id="heading_'+idCollap+'_'+type+
            '" data-toggle="collapse"'+
            'data-parent="#accordion" href="#collapse_'+idCollap+'_'+type+'" aria-expanded="false" '+
            'aria-controls="collapse_'+idCollap+'_'+type+'" class="collapsed">'+
                '<h4 class="panel-title">'+label+'</h4>'+'<button type="button" class="close closeChildEnitity" data-dismiss="alert" aria-label="Close">'+
                '<span aria-hidden="true">×</span>'+
                '</button>'+
                '<span class="CollapsePanelChild"> <i class="fa fa-chevron-down"></i> </span>'+
                '<hr class="HrBeplesSup">'+
        '</a>'+
        '<div id="collapse_'+idCollap+'_'+type+'"  class="panel-collapse collapse in" role="tabpanel"'+
            'aria-labelledby="heading_'+idCollap+'_'+type+'">'+
                '<div class="panel-body">'+
                    newForm+
                '</div>'+ 
        '</div>'+
        '</div>'+
    '</div>'+
    '<script>$(".alert-infocancer:last-child .choix_multiple").addClass("champ_invisible");'+
    '$("select.choixChamp").on("change", function() {'+
      'if(this.value == "input" || this.value == "textarea"){'+
        'if(!$( this ).parents(".panel-body").find( ".choix_multiple" ).hasClass( "champ_invisible" ))'+
        '{'+
            '$( this ).parents(".panel-body").find( ".choix_multiple" ).addClass("champ_invisible");'+
        '}'+
      '}else{'+
        '$( this ).parents(".panel-body").find( ".choix_multiple" ).removeClass("champ_invisible");'+
      '}'+
    '});</script>';

    $('.accordion').prepend(daat);
    if( $('.accordion').find(".panel1:last").find('input:file') ){
        var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
       $('.accordion').find(".panel1:last").find('input:file').after( afterFileIinput);
    }
       initTinyMCE();

    $('.accordion').find('.panel1').each(function( index ) {
        var position =$(this).index();
        $(this).find('.contentPosition').val(position)
                
    });

    $('.accordion').sortable({
        cancel: ".mce-tinymce, input, textarea, select",
        start: function (event, ui) 
            {
            tinyMCE.execCommand( 'mceRemoveEditor', false,  jQuery('textarea',ui.item)[0].id );
               
            } ,
        stop: function(event, ui) {
    
            $('.accordion').find('.panel1').each(function( index ) {
                var position =$(this).index();
                $(this).find('.contentPosition').val(position)
            });
            
            
            initTinyMCE();

        },  
    });


})


      /** Parent **/
      $('body').on('click', '.addSingleContentButtun', function(e){
          e.preventDefault()
        var idCollap = makeid()
        var type = $(this).data('type');
        // var count = $('.'+type+'-box').length;
        var count = $('.'+type+'-box').length;
        var label = $(this).data("label");
        var prototype = $(this).data('prototype');
        var indexParent = count;
        var newForm = prototype.replace(/__name__/g, indexParent);
        $(this).data('index', indexParent + 1);
        var childItem;
        if ($(this).data("child") !=undefined ){
         
            var childName =$(this).data("child");
            var childLabel =$(this).data("childlabel");
            var childPrototype =$(this).data("childprototype")
            var newFormChild = childPrototype.replace(/__name__/g, indexParent);
           
            childItem ='<a class="btn btn-primary btnAddChild" '+
                'data-label="'+childLabel+'" data-type="'+childName+'"'+
                'data-prototype=\''+newFormChild+' \'>Ajouter '+childLabel+'</a>';
            newForm = newForm +'<div class="childrenPast"></div>' + childItem
           
        }
     var daat =  '<div  class="panel1" id="panel">'+
'<div class="alert alert-infocancer alert-dismissible fade in" role="alert">'+
                                            
    '<a  class="collapsed"  role="tab" id="heading_'+idCollap+'_'+type+
        '" data-toggle="collapse"'+
        'data-parent="#accordion" href="#collapse_'+idCollap+'_'+type+'" aria-expanded="false" '+
        'aria-controls="collapse_'+idCollap+'_'+type+'" class="collapsed">'+
            '<h4 class="panel-title">'+label+'</h4>'+'<button type="button" class="close closeChildEnitity" data-dismiss="alert" aria-label="Close">'+
            '<span aria-hidden="true">×</span>'+
            '</button>'+
            '<span class="CollapsePanelChild"> <i class="fa fa-chevron-down"></i> </span>'+
            '<hr class="HrBeplesSup">'+
    '</a>'+
    '<div id="collapse_'+idCollap+'_'+type+'"  class="panel-collapse collapse" role="tabpanel"'+
        'aria-labelledby="heading_'+idCollap+'_'+type+'">'+
            '<div class="panel-body">'+
                        newForm+

                    '</div>'+ 
                    '</div>'+ 
            '</div>'+
        '</div>';
       
        $('.accordion').append(daat);
        if( $('.accordion').find(".panel:last").find('input:file') ){
            var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
           $('.accordion').find(".panel:last").find('input:file').after( afterFileIinput);
        }
        
        $('.accordion').find('.panel1').each(function( index ) {
            var position =$(this).index();
            $(this).find('.contentPosition').val(position)
                    
        });
        $('.accordion').sortable({
            cancel: ".mce-tinymce, input, textarea, select",
            start: function (event, ui) 
                {
                    tinyMCE.execCommand( 'mceRemoveEditor', false,  jQuery('textarea',ui.item)[0].id );
                } ,
            stop: function(event, ui) {
                $('.accordion').find('.panel1').each(function( index ) {
                  var position =$(this).index();
                  $(this).find('.contentPosition').val(position)
                });
               initTinyMCE();
            },  
        });
    })
    /** Parent Sortble **/
    $('.accordion').sortable({
        cancel: ".mce-tinymce, input, textarea, select",
        start: function (event, ui) 
        {
            tinyMCE.execCommand( 'mceRemoveEditor', false,  jQuery('textarea',ui.item)[0].id );
        } ,
        stop: function(event, ui) {
   
            $('.accordion').find('.panel1').each(function( index ) {
              var position = $(this).index();
                $(this).find('.contentPosition').val(position)
            });
           initTinyMCE();
            
   
        },  
    });
    /** Child Sortble **/
    $('.childrenPast').sortable({
        stop: function(event, ui) {
            $(this).parent().find('.alert').each(function( index ) {
              var position = $(this).index();
              $(this).find('.contentChildPosition').val(position)
            });
          
        },  
    }); 

    $('.childrenPastDoc').sortable({
        stop: function(event, ui) {
            $(this).parent().find('.alert').each(function( index ) {
              var position = $(this).index();
              $(this).find('.contentChildPosition').val(position)
            });
          
        },  
    }); 

    /** Child **/
    $('body').on('click', '.btnAddChild', function(){   
        
        var type = $(this).data('type');
        var count = $(this).parent().find('.childrenPast').find('.alert').length            
        var label = $(this).data("label");
        var prototype = $(this).data('prototype');
        var newFormChild = prototype.replace(/__child_prot__/g, count);
        var finalINput =    '<div class="alert alert-'+count+' alert-dismissible fade in" role="alert">'+
            '<button type="button" class="close closeChild" data-dismiss="alert" aria-label="Close"><span'+ 
            'aria-hidden="true">×</span>'+'</button>'+
            '<span class="CollapsePanelChild"> <i class="fa fa-chevron-down"></i> </span>'+
            '<h4>'+label +'</h4> <hr class="HrBeplesSup">'+
            newFormChild+
             '<input type="hidden" name="media[]" value="" class="valSlide">'+
            '<div class="content-media"></div>'+
            '<button class="btn-media btn btn-primary" data-count="'+count+'">Choisir</button>'+
            '</div>'
        '</div>';
                             
        $(this).parent().find('.childrenPast').first().append(finalINput);
       
        if( $(this).parent().find('.childrenPast').find(".alert").find('input:file') ){
            var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
            $(this).parent().find('.childrenPast').find(".alert").find('input:file').after( afterFileIinput);
        }
 
        $('.childrenPast').find('.alert').each(function( index ) {
            var position =$(this).index();
            $(this).find('.contentChildPosition').val(position)                              
        });
        $('.childrenPast').sortable({
            stop: function(event, ui) {
                $('.childrenPast').find('.alert').each(function( index ) {
                  var position =$(this).index();
                  $(this).find('.contentChildPosition').val(position)
                });
               
            },  
        });

        var n = $( "childrenPast .alert.alert-infocancer" ).length;
        if(n==1)
        {
             $('.btnAddChild').get(0).click();  
        }
    });


    $('body').on('click', '.btnAddChildDoc', function(){   
        
        var type = $(this).data('type');
        var count = $(this).parent().find('.childrenPastDoc').find('.alert').length            
        var label = $(this).data("label");
        var prototype = $(this).data('prototype');
        var paragrapheId = $(this).parents('.alert-infocancer').find('#paragrapheId').val()
        var newFormChild = prototype.replace(/__child_prot__/g, count);
        var finalINput =    '<div class="alert alert-'+count+' alert-dismissible fade in" role="alert">'+
            '<button type="button" class="close closeChild" data-dismiss="alert" aria-label="Close"><span'+ 
            'aria-hidden="true">×</span>'+'</button>'+
            '<span class="CollapsePanelChild"> <i class="fa fa-chevron-down"></i> </span>'+
            '<h4>'+label +'</h4> <hr class="HrBeplesSup">'+
            newFormChild+
             '<input type="hidden" name="media[]" value="" class="valSlide">'+
            '<div class="content-media"></div>'+
            '</div>'
        '</div>';
                             
        $(this).parent().find('.childrenPastDoc').first().append(finalINput);
       
        if( $(this).parent().find('.childrenPastDoc').find(".alert").find('input:file') ){
            var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
            $(this).parent().find('.childrenPastDoc').find(".alert").find('input:file').after( afterFileIinput);
        }

        $(this).parent().find('.childrenPastDoc').find(".alert").find('select').val(paragrapheId)
 
        $('.childrenPastDoc').find('.alert').each(function( index ) {
            var position =$(this).index();
            $(this).find('.contentChildPosition').val(position)                              
        });
        $('.childrenPastDoc').sortable({
            stop: function(event, ui) {
                $('.childrenPastDoc').find('.alert').each(function( index ) {
                  var position =$(this).index();
                  $(this).find('.contentChildPosition').val(position)
                });
               
            },  
        });

        var n = $( "childrenPastDoc .alert.alert-infocancer" ).length;
        if(n==1)
        {
             $('.btnAddChild').get(0).click();  
        }
    });















   


   
  

    



 
    


