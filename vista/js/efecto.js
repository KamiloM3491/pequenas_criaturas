function mostrarPassword(id){
            var cambio = document.getElementById(id);
            if(cambio.type == "password"){
                cambio.type = "text";
                $('.icon').removeClass('fa fa-eye-slash').addClass('fa fa-eye');
                $('.icon').removeClass('fondoPassOn').addClass('fondoPassOff');
            }else{
                cambio.type = "password";
                $('.icon').removeClass('fa fa-eye').addClass('fa fa-eye-slash');
                $('.icon').removeClass('fondoPassOff').addClass('fondoPassOn');
            }
        }