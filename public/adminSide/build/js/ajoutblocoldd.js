  
    
    function makeid() {
        var text = "";
        var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        for (var i = 0; i < 5; i++){
            text += possible.charAt(Math.floor(Math.random() * possible.length));
        }
        return text;
    } 
    
    
  
  /** Remove Parent **/
  $('body').on('click', '.closeThisPanel', function(){
    $(this).parent().parent().remove()
    $('.accordion').find('.panel').each(function( index ) {
        var position =$(this).index();
        $(this).find('.form-group').find('.contentPosition').val(position )
    });
}) 






 
$('.addcontentype').click(function(e){
e.preventDefault();
var idCollap = makeid()
var type = $(this).data('type');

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
'<div class="alert alert-bepole alert-dismissible fade in" role="alert">'+
                                            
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
if( $('.accordion').find(".panel1:last").find('input:file') ){
    var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
   $('.accordion').find(".panel1:last").find('input:file').after( afterFileIinput);
}

$('.accordion').find('.panel1').each(function( index ) {
    var position =$(this).index();
    console.log(position)
    $(this).find('.contentPosition').val(position)
            
});
$('.accordion').sortable({
      start: function (event, ui) 
        {
            var id_textarea = ui.item.find(".ckeditor").attr("id");
            if(id_textarea != undefined){
               CKEDITOR.instances[id_textarea].destroy();  
            }
           
        } ,
    stop: function(event, ui) {
        console.log(ui)
        $('.accordion').find('.panel1').each(function( index ) {
       
          var position =$(this).index();
          console.log(position)
          $(this).find('.contentPosition').val(position)
        });
          var id_textarea = ui.item.find(".ckeditor").attr("id");
             if(id_textarea != undefined){
                CKEDITOR.replace(id_textarea);
         }
            

    },  
});

})




$('.addsupport').click(function(e){
    e.preventDefault();
    var idCollap = makeid()
    var type = $(this).data('type');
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
'<div class="alert alert-bepole alert-dismissible fade in" role="alert">'+
                                            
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
                    '<div class="liste"></div>'+
                    '<select class="selectHidden form-control" multiple="multiple" name="ordered_support_with_positin[]"></select>'+

                '</div>'+ 
        '</div>'+
    '</div>';
    $('.accordion').append(daat);
    if( $('.accordion').find(".panel:last").find('input:file') ){
        var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
        $('.accordion').find(".panel:last").find('input:file').after( afterFileIinput);
    }
    
    $('.accordion').find('.panel').each(function( index ) {
        var position =$(this).index();
        $(this).find('.form-group').find('.contentPosition').val(position)
                
    });
    $('.accordion').sortable({
        stop: function(event, ui) {
            $('.accordion').find('.panel').each(function( index ) {
              var position =$(this).index();
              $(this).find('.form-group').find('.contentPosition').val(position)
            });
    
        },  
    });
})





$('.addlogohome').click(function(e){
    e.preventDefault();
    var idCollap = makeid()
    var type = $(this).data('type');
    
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
'<div class="alert alert-bepole alert-dismissible fade in" role="alert">'+
                                            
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

$('.imagehomepage').append(daat);
if( $('.imagehomepage').find(".panel1:last").find('input:file') ){
    var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
   $('.imagehomepage').find(".panel1:last").find('input:file').after( afterFileIinput);
}

$('.accordion').find('.panel1').each(function( index ) {
    var position =$(this).index();
    console.log(position)
    $(this).find('.contentPosition').val(position)
            
});
$('.accordion').sortable({
    
    stop: function(event, ui) {
        console.log(ui)
        $('.accordion').find('.panel1').each(function( index ) {
       
          var position =$(this).index();
          console.log(position)
          $(this).find('.contentPosition').val(position)
        });
   
    },  
});

    })

    
$('.addzonechiffre').click(function(e){
    e.preventDefault();
    var idCollap = makeid()
    var type = $(this).data('type');
    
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
'<div class="alert alert-bepole alert-dismissible fade in" role="alert">'+
                                            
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

$('.bloctexthomepage').append(daat);
if( $('.bloctexthomepage').find(".panel1:last").find('input:file') ){
    var afterFileIinput = '<div class="DisplayImageAfterUpload"></div>';
   $('.bloctexthomepage').find(".panel1:last").find('input:file').after( afterFileIinput);
}

$('.accordion').find('.panel1').each(function( index ) {
    var position =$(this).index();
    console.log(position)
    $(this).find('.contentPosition').val(position)
            
});
$('.accordion').sortable({
    
    stop: function(event, ui) {
        console.log(ui)
        $('.accordion').find('.panel1').each(function( index ) {
       
          var position =$(this).index();
          console.log(position)
          $(this).find('.contentPosition').val(position)
        });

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
'<div class="alert alert-bepole alert-dismissible fade in" role="alert">'+
                                            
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
            console.log(position)
            $(this).find('.contentPosition').val(position)
                    
        });
        $('.accordion').sortable({
            
            stop: function(event, ui) {
                console.log(ui)
                $('.accordion').find('.panel1').each(function( index ) {
               
                  var position =$(this).index();
                  console.log(position)
                  $(this).find('.contentPosition').val(position)
                });
            
            },  
        });
    })
    /** Parent Sortble **/
    $('.accordion').sortable({
     start: function (event, ui) 
        {
            var id_textarea = ui.item.find(".ckeditor").attr("id");
            if(id_textarea != undefined){
               CKEDITOR.instances[id_textarea].destroy();  
            }
           
        } ,
        stop: function(event, ui) {
   
            $('.accordion').find('.panel1').each(function( index ) {
              var position = $(this).index();
                console.log(position)
              $(this).find('.contentPosition').val(position)
              console.log( $(this).find('.contentPosition'))
            });
            var id_textarea = ui.item.find(".ckeditor").attr("id");
             if(id_textarea != undefined){
                CKEDITOR.replace(id_textarea);
             }
            
   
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
    /** Child **/
    $('body').on('click', '.btnAddChild', function(){   
        
        var type = $(this).data('type');
        var count = $(this).parent().find('.childrenPast').find('.alert').length            
        var label = $(this).data("label");
        var prototype = $(this).data('prototype');
        var newFormChild = prototype.replace(/__child_prot__/g, count);
        var finalINput =    '<div class="alert alert-'+count+' alert-dismissible fade in" role="alert">'+
            '<button type="button" class="close closeChildEnitity" data-dismiss="alert" aria-label="Close"><span'+ 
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
                  console.log(position)
                  $(this).find('.contentChildPosition').val(position)
                });
               
            },  
        });

        var n = $( "childrenPast .alert.alert-bepole" ).length;
        if(n==1)
        {
             $('.btnAddChild').get(0).click();  
        }
    });

 


$(".chosen-select").chosen();

/***********media ************/











   


   
  

    



 
    


