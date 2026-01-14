<?php 

    class Form {
        public $nome;
        public $email;
        public $telefone;
        public $idade;

        public function __construct($nome, $email, $telefone, $idade) {
            $this->nome = $nome;
            $this->email = $email;
            $this->telefone = $telefone;
            $this->idade = $idade;
        }
    }
?>