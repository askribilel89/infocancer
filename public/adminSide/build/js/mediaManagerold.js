$(document).ready(function() {
/**********************media**********************************/
    
    $('body').on('click', '.file-media-select', function(e){  
        e.preventDefault(); 
        var posContent = $(this).parents('.file-media').data('content');
        var id = $(this).parents('.media').data('file-media-id');
        var html = $(this).parents('.media').find('p.name').html();
        
        
                if($(this).find('span').hasClass('new-media'))
           
           {
               
               media_name=$(this).find('span').attr('rel')
               
              
             select=$('.currentpanel .valSlide').prev().find('select.medias')
                     select.append($('<option>', {
                    value: id,
                    text: media_name
                    
                }));
           }
        
if($('#panel').length==0){
 $(".valSlide").val(id);
select=$(".valSlide.active").prev().find('.medias option')
}
        else{
        $(".currentpanel .valSlide").val(id);
           select=$(".currentpanel  .valSlide.active").prev().find('.medias option')
        }
            
           $(".currentpanel .valSlide.active").prev().find('.medias option:selected').each(function () {
                         $(this).removeAttr('selected'); 
                         });

            select.each(function( index ) {
                if($(this).val()==id){
                      $(this).attr("selected","selected");
                }
                });
 $(".currentpanel").removeClass('currentpanel')
        $('.current').prev(".content-media.active").html(html);
       $('.btn-media').removeClass('current')
        $('.file-media').removeClass('visible');
        $('.file-media').removeAttr('data-content')


    });

    $('body').on('click', '.btn-media', function(e){  
        e.preventDefault(); 
        $(this).parent().addClass('currentpanel')
        var content = $(this).data('count');
        $(this).addClass('current')
        $('.file-media').addClass('visible');

        $('.content-media').removeClass('active');
        $('.alert-'+content+' .content-media').addClass('active');

        $('.valSlide').removeClass('active');
        $('.alert-'+content+' .valSlide').addClass('active');

    });

    $('body').on('click', '.file-media .modal-bg, .file-media .modal #list .modal-title .close', function(e){  
        e.preventDefault(); 
   
        $('.file-media').removeClass('visible');
        $('.file-media').removeAttr('data-content');
        $('.btn-media').removeClass('current')
    });

    $('.btn-add').on('click',function(e){
            e.preventDefault()
             $('#dropzone').show();
             $('.file-media #list' ).hide()

    })



     $('body').on('click', '#dropzone .close', function(e){  
            e.preventDefault(); 
         $('#dropzone').hide();
          $('.file-media #list' ).show()
        });
   
        
     $('body').on('click', '#editzone .close', function(e){  
            e.preventDefault(); 
         $('#editzone').hide();
          $('.editzone .editcontent').find('.file_form').remove()
          $('.file-media #list' ).show()
          
          
        });
   



    $('body').on('click', '.btnBlocImage', function(){   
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
            /* tinymce.remove();
                initTinyMCE();*/
            },  
        });
    });

   

//add new media to the list

    
 $('body').on('click', '.click-here', function(e){  
          e.preventDefault(); 
          
          $('.file-input').trigger('click');
 });
        

  $('.file-input').on('change', function(e) { 
                var fd = new FormData();    
                fd.append( $(this).attr('name'), document.querySelector('.file-input').files[0] );

                var url=$('.click-here').attr('rel')
                $.ajax({
                  url:url,
                  data: fd,
                  processData: false,
                  contentType: false,
                  cache: false,
                  type: 'POST',
                  success: function(data){
                    if(data){
                 
               
                    var newimg='<div><div id="file-media-view-list-file-media-adminbundle_slider_images_0_medias-'+data.id+'" data-file-media-id="'+data.id+'" class="media ">'+
                                        
                                        '<div class="actions">'+

                                            '<a href="#" class="change file-media-select" title="Choisir"><span class="icon icon-unselect new-media" rel="'+data.name+'"></span></a>'+

                                            '<a href="'+data.id+'" class="btn btn-edit" rel="/ACS3/backend/web/app_dev.php/admin/filemedia/'+data.id+'/edit">Modifier</a>'+
                                            '<a href="'+data.id+'" class="btn btn-danger file-media-remove" rel="/ACS3/backend/web/app_dev.php/admin/filemedia/delete">Supprimer</a>'+
                                            '</div>'+
                                        
                                        '<p class="name ellipsis">'+
                                                   '<img class="preview" src="'+assetsImageDir+'/'+data.name+'">'
                                           +data.name+
                                        '</p>'+
                                    '</div>'+
                                '</div>';
              

          
            
            $('.list .medias').hide().append(newimg).fadeIn()
               $('#dropzone').hide()
                    $('#list').show()
                    
                    }
                    
                  }
                });
        })

//remove media from the list
   $('body').on('click', '.file-media-remove', function(e){  
            e.preventDefault(); 
             var  media_id =$(this).attr('href')
            var url=$(this).attr('rel')
      var self=$(this)
          $.ajax({
           
            type: 'POST',
            url: url,
            data:{id:media_id},
             success:function(data){
                  self.parent().parent().parent().fadeOut()
            $( ".valSlide" ).each(function( index ) {
               if($(this).val()== media_id ) {
             $(this).prev().fadeOut()
             }
          });
          
                },
                error:function(data){
                 
                },
            dataType:'json'
        });


    });
//update media
    
    
   $('body').on('click', '.btn-edit', function(e){  
            e.preventDefault(); 
       
                         
              $('#editzone').show();
              $('.file-media #list' ).hide()
             var  media_id =$(this).attr('href')
            var url=$(this).attr('rel')
      var self=$(this)
          $.ajax({
           
            type: 'POST',
            url: url,
            data:{id:media_id},
            success:function(data){
                 
                // $('.editzone .left').append(data)
              $('.editzone .editcontent').hide().append(data).fadeIn()
                // console.log(data)
                  //$('').append(data);
          
                },
                error:function(data){
                 
                },
            
        });


    });
     $('body').on('submit', '#form_edit', function(e){  
            e.preventDefault(); 
            
            var url=$(this).find('.edit-button').attr('rel')
       var formSerialize = $(this).serialize();
          $.ajax({
             url:url,
            data: formSerialize,
            type: 'POST',
            success:function(data){
                   $('#editzone').hide();
                    $('.file-media #list' ).show()
          
          
                },
                error:function(data){
                 
                },
            
        });


    });
    
    

    /**********************End media***********************/
});
