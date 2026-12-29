/**********************Pagination**********************************/
function getresult(url) {
  $.ajax({
    url: url,
    type: "POST",
    success: function(data){
      $("#pagination-result").html(data);
    },
    error: function() 
    {}          
   });
}
/**********************fin Pagination**********************************/

$(document).ready(function() {

/**********************order images**********************************/
  $('body').on('click', '.ordre_images', function(event){  
        event.preventDefault();
        if($(this).hasClass( "top" ))
        {
          $(this).css("display", "none");
          $(this).parent().find(".ordre_images.down").css("display", "inline-block");
        }else{
          $(this).css("display", "none");
          $(this).parent().find(".ordre_images.top").css("display", "inline-block");
        }

        var order_by = $(this).data('field');
        var order_direction = $(this).data('direction');
        var url=$(this).attr('rel')+'?order_by='+order_by+'&order_direction='+order_direction;

        $.ajax({
          type: 'GET',
          url: url,
          data:{order_by:order_by, order_direction:order_direction},
          success:function(res){
              var data = res.result;
              var result = '';
              for (var i = 0; i < data.length; i++) {
                result += '<div>'+
                     '<div id="file-media-view-list-file-media-adminbundle_slider_images_0_medias-'+data[i].id+'" data-file-media-id="'+data[i].id+'" class="media ">'+
                        '<p class="id ellipsis">'+data[i].id+'</p>'+
                        '<p class="name ellipsis">'+
                           '<img class="preview" src="'+assetsImageDir+'/'+data[i].url+'">'+
                           data[i].legende+
                        '</p>'+
                        '<div class="actions">'+
                           '<a href="'+data[i].id+'" class="btn btn-edit" rel="'+icimages_index+data[i].id+'/edit">Modifier</a>'+
                           '<a href="'+data[i].id+'" class="btn btn-danger file-media-remove" rel="'+icimages_index+data[i].id+'/delete">Supprimer</a>'+
                           '<a href="#" class="change file-media-select" title="Choisir"><span class="icon icon-unselect"></span></a>'+
                        '</div>'+
                     '</div>'+
                  '</div>';
              }

              result += res.paginationResult;

              

              $('.list .medias').html(result)   
          },
          error:function(data){
          },
        });
                
    });
/**********************Fin order images**********************************/

/**********************media**********************************/
  
    $( "#search_media" ).keyup(function( event ) {
        event.preventDefault();
        var search = $(this).val();
        var url=$(this).attr('rel')+'search';

        $.ajax({
          type: 'GET',
          url: url,
          data:{search:search},
          success:function(data){
              var data = data.result;
              var result = '';
              for (var i = 0; i < data.length; i++) {
                result += '<div>'+
                     '<div id="file-media-view-list-file-media-adminbundle_slider_images_0_medias-'+data[i].id+'" data-file-media-id="'+data[i].id+'" class="media ">'+
                        '<p class="id ellipsis">'+data[i].id+'</p>'+
                        '<p class="name ellipsis">'+
                           '<img class="preview" src="'+assetsImageDir+'/'+data[i].url+'">'+
                           data[i].legende+
                        '</p>'+
                        '<div class="actions">'+
                           '<a href="'+data[i].id+'" class="btn btn-edit" rel="'+icimages_index+data[i].id+'/edit">Modifier</a>'+
                           '<a href="'+data[i].id+'" class="btn btn-danger file-media-remove" rel="'+icimages_index+data[i].id+'/delete">Supprimer</a>'+
                           '<a href="#" class="change file-media-select" title="Choisir"><span class="icon icon-unselect"></span></a>'+
                        '</div>'+
                     '</div>'+
                  '</div>';
              }

              $('.list .medias').html(result)   
          },
          error:function(data){
          },
        });
                
    });
    
    $('body').on('click', '.file-media-select', function(e){  
        e.preventDefault(); 
        var posContent = $(this).parents('.file-media').data('content');
        var id = $(this).parents('.media').data('file-media-id');
        var html = $(this).parents('.media').find('p.name').html();
        
        if($('.current').parent().find('.thumbnail').length>0)
        {
          $('.current').parent().find('.thumbnail').remove()
          $('.current').parent().find('.alt').remove()

        }
        
        if($('.current').parent().find('.thumbnail-video').length>0)
        {
          $('.current').parent().find('.thumbnail-video').remove()

          $('.current').parent().find('.video').val('')
        }
      
        if($(this).find('span').hasClass('new-media')) 
        {
          media_name=$(this).find('span').attr('rel')
          select=$('.valSlide').prev().find('select.medias')
                   select.append($('<option>', {
                  value: id,
                  text: media_name
                  
              }));
        }  

        $(".valSlide.active").val(id);
        select=$(".valSlide.active").parent().find('.medias option')

        
        $(".valSlide.active").parent().find('.medias option:selected').each(function () {
          $(this).removeAttr('selected'); 
        });

        select.each(function( index ) {

          if($(this).val()==id){
                 $(this).attr("selected","selected");
            }
        });
        
        //$(".currentpanel").removeClass('currentpanel')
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
        //$('.alert-'+content+' .valSlide').addClass('active');

        $(this).parent().find('.valSlide').addClass('active');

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
        var order=count+1          
        var label = $(this).data("label");
        var prototype = $(this).data('prototype');
        var newFormChild = prototype.replace(/__child_prot__/g, count);
        var finalINput =    '<div class="alert alert-'+count+' alert-dismissible fade in slide" role="alert">'+
         '<div class="order">'+order+'</div>'+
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

 $('.click-here').imageuploadify();

   //remove media from the list
   $('body').on('click', '.file-media-remove', function(e){  
            e.preventDefault(); 
            var  media_id =$(this).attr('href')
            var url=$(this).attr('rel')
            var self=$(this)

            self.parent().parent().parent().fadeOut()
            $( ".valSlide" ).each(function( index ) {
                 if($(this).val()== media_id ) {
                    $(this).prev().fadeOut()
                 }
             })

            $.ajax({
               
                type: 'POST',
                url: url,
                data:{id:media_id},
                 success:function(data){
                
               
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
                type: 'GET',
                url: url,
                data:{id:media_id},
                success:function(data){
                console.log($('#form_edit').length) 
                  if($('#form_edit').length==0)
                  {
                    $('.editzone .editcontent').hide().append(data).fadeIn()   
                  }


                    },
                    error:function(data){
                    },
                
                });
    });

        $('body').on('click', '#form_edit .edit-button', function(e){  
            e.preventDefault(); 
        
            var url=$(this).attr('rel')
            var formSerialize = $(this).parent().serialize();
            var alt=$(this).parent().find('#adminbundle_icimages_alt').val()
            var legende=$(this).parent().find('#adminbundle_icimages_legende').val()
            var name=$(this).parent().find('#adminbundle_icimages_name').val()

            $.ajax({
              url:url,
              data:{alt:alt,legende:legende,name:name},
              type: 'POST',
              success:function(data){
                     $('#editzone').hide();
                     $('#adminbundle_icimages_legende').val('')
                     $('#adminbundle_icimages_name').val('')
                     $('#adminbundle_icimages_alt').val('')
                     $('.file-media #list' ).show()
              },
              error:function(data){
                   
              },          
          });
    });
    

})


    /**********************End media***********************/


    /*************video manager ****************/


    $('body').on('click', '.btn-video', function(e){  
        e.preventDefault(); 


        $(this).parent().addClass('currentpanel')
        var content = $(this).data('count');
        $(this).addClass('current')
         if($(this).parent().find('.thumbnail-video').length>0)
        {
        

          var iframe=$(this).parent().find('.thumbnail-video').html()
          iframe=iframe.trim()
         
          $('.iframe_video textarea').val(iframe)
     

        }

        if( $(this).parent().find('.video-content iframe').length>0)
        {
            var iframe=$(this).parent().find('.video-content').html()
            iframe=iframe.trim()
           console.log(iframe)
         
          $('.iframe_video textarea').val(iframe)
      

        }

        if($('.current').parent().find('.content-media img').length>0){
          $(this).parent().find('.medias option:selected').each(function () {
          $(this).removeAttr('selected'); 
          });
        }

        $('.iframe_video').addClass('visible');

        $('.content-media').removeClass('active');
        $('.alert-'+content+' .content-media').addClass('active');

        $('.valSlide').removeClass('active');
        $('.alert-'+content+' .valSlide').addClass('active');

    });


     $('body').on('click', '.iframe_video .close', function(e){  
            e.preventDefault(); 
       $('.iframe_video').removeClass('visible');
        $('.iframe_video').removeClass('current')
         $(".currentpanel").removeClass('currentpanel')
        });

     $('body').on('click','.add-iframe',function(e){

      e.preventDefault()

        if($('.current').parent().find('.thumbnail').length>0)
        {

          $('.current').parent().find('.thumbnail').parent().find('.medias option:selected').each(function () {
          $(this).removeAttr('selected'); 
          });
          
          $('.current').parent().find('.thumbnail').remove()
          $('.current').parent().find('.alt').remove()


        }

        if($('.current').parent().find('.thumbnail-video').length>0 )
        {
        

           $('.current').parent().find('.thumbnail-video').remove()

        }


      $('.currentpanel .content-media.active').html($(this).parent().find('.iframe-content').val())
      $('.currentpanel .content-media.active').addClass('video-content')
      $('.video-content iframe').attr('height','550')
      $('.video-content iframe').attr('width','1075')
       $('.currentpanel .video').val($('.currentpanel .video-content').html().trim())

      $(".currentpanel").removeClass('currentpanel')
      $(this).parent().find('.iframe-content').val("")

      $('.iframe_video').removeClass('visible')


     })

         /*************end video manager ****************/




