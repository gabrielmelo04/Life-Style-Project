<?php

    function view($view, $data = []){

        if ($data) {
            foreach($data as $key => $value){
                $$key = $value; // Variável variável -> Criar a váriavel com a palava chave do array
            };
        }

        require "views/template/app.php";
    };


    function abort($code = 404)
    {
        http_response_code($code);

        view($code);
        die();
    };

?>
