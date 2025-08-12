$( document ).ready(function() {

  $("#campo_1").on("keyup",function(){
    if($.isNumeric($("#campo_1").val())){

    }else{
      $("#campo_1").val("0");
     
    }
  });

  
  $("#campo_2").on("keyup",function(){
    if($.isNumeric($("#campo_2").val())){

    }else{
      $("#campo_2").val("0");
      alert("Digite um numero");
    }
  });

    
    $("#botao").on("click",function(){
    
      var x = parseFloat($("#campo_1").val());
      var y  = parseFloat($("#campo_2").val());
      var z =0;

      if($("#op").val() == "+"){
        z = x +y;
      }else{
        alert("Deu errado");
      }
      

      $("#campo_3").val(z);


      
    });
   

});



const handleZipCode = (event) => {
  let input = event.target
  input.value = zipCodeMask(input.value)
}

const zipCodeMask = (value) => {
  if (!value) return ""
  value = value.replace(/\D/g,'')
  value = value.replace(/(\d{5})(\d)/,'$1-$2')
  return value
}

function mensagem(){


  Swal.fire({
    title: "RIAN Good Job!",
    text: "Voce acionou o sweet alert",
    icon: "success"
  });
}