

var supportArray = [];
var createdDivForOrder = false;
$('body').on('change','.productSupport',function(){
    listeproduct=$('.productSupport').parent().parent().parent().find('.liste').find('div')
    
    listeproduct.each(function(){

        if($(this).data('type')=='product'){
                $(this).remove()
    }
    })
    $(this).find('option').each(function(){
        if ($(this).is(':selected')){
              console.log(checkInArray($(this),'product'))
            if(supportArray.length == 0){
                if(checkInArray($(this),'product') == false){
                   addToArray($(this),'product')  
                }
               
            }else if (checkInArray($(this),'product') == false && supportArray.length > 0){
                addToArray($(this),'product')
            }
            console.log(supportArray)
        }
      
    })
    activateSort($(this))
})
$('body').on('change','.categorySupport',function(){
    listecategory=$('.categorySupport').parent().parent().parent().find('.liste').find('div')
    console.log(listecategory)
    listecategory.each(function(){

        if($(this).data('type')=='category'){
                $(this).remove()
    }
    })
        $(this).find('option').each(function(){
        if ($(this).is(':selected')){
            console.log(checkInArray($(this),'category'))
            if(supportArray.length == 0){
                if(checkInArray($(this),'category') == false){
                  addToArray($(this),'category')  
                }
                
            }else if (checkInArray($(this),'category') == false && supportArray.length > 0){
                addToArray($(this),'category')
            }
        }
            })
    activateSort($(this))
})


function activateSort(element){
    element.parent().parent().parent().parent().find('.liste').sortable({
        stop: function(event, ui) {
            element.parent().parent().parent().parent().find('.selectHidden').empty()
            element.parent().parent().parent().parent().find('.liste').find('.optionForOrder').each(function(){
                if (    fetchOptions( 
                            $(this).parent().parent().find('.selectHidden'), 
                           $(this).data('type') +'-'+ $(this).data('id')
                        ) == false 
                ){

                $(this).parent().parent().find('.selectHidden')
                .append('<option value="'+$(this).data('type')+'-'+$(this).data('id')+'" selected>'+$(this).text()+'</option>');

                }
            })
        },  
    })
}
function addDivToOrder(element,type){
   element.parent().parent().parent().parent().find('.liste')
   .append('<div data-id="'+element.val()+'" data-type="'+type+'" class="optionForOrder">'+element.text()+'+<a href="#" id="closeSupport">x</a></div>')
    
}
function fetchOptions(element,value){
    var result = false;
    element.find('option').each(function(index, el) {
        if ( $(this).attr('value') == value ){
            result = true;
        }
    });
    return result;
}
function addToSelect(element,type){
    element.parent().parent().parent().parent().find('.selectHidden')
    .append('<option selected value="'+type+'-'+element.val()+'" rel="'+element.val()+'">'+element.text()+'</option>')
}
function addToArray( element,type){
    supportArray.push([element.val(),element.text(),type]);
    addDivToOrder(element,type)
    addToSelect(element,type)
}
function checkInArray( element,type){
    var posibilitytoAdd = false
   liste= $(element).parent().parent().parent().parent().find('.liste').find('div')
value=element.val()
        liste.each(function(){
         
            
           if($(this).attr('data-type')==type && $(this).attr('data-id')==value){

                posibilitytoAdd=true;
           } 
        })
   /* if (typeof supportArray !== 'undefined') {
        for (var i =0;i <supportArray.length;i++) {  
             if (supportArray[i][0] == element.val() && supportArray[i][2] == type ){
                posibilitytoAdd = true
             }
        } 
    }*/
  
    return  posibilitytoAdd;
}




/***************end bloc support **************/
/***************bloc support **************/

$('body').on('click','#closeSupport',function(e){
 e.preventDefault()
     self=$(this)
      
    option= $(this).parent().parent().parent().find('.selectHidden option')
    console.log($(this).parent().parent())
    option.each(function(){
       
       if($(this).attr('rel')== self.parent().data('id')){
        $(this).remove()
       }
    })
    if($(this).parent().data('type')=='product'){
      productSupport=$(this).parent().parent().parent().find('.support-box .productSupport option')
      productSupport.each(function(){
        if($(this).val() ==self.parent().data('id')){
            $(this).removeAttr('selected')
        }
      })  
    }

    if($(this).parent().data('type')=='category'){
      categorySupport=$(this).parent().parent().parent().find('.support-box .categorySupport option')
      categorySupport.each(function(){
        if($(this).val() ==self.parent().data('id')){
            $(this).removeAttr('selected')
        }
      })  
    }
    

  

    $(this).parent().remove()
})