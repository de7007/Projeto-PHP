<?php
    namespace Projeto\php;

    class Endereco{
        //encapsulamento
        private int $codigo;
        private string $logradouro;
        private int $numero;
        private string $complemento;
        private string $bairro;
        private string $cep;
        private string $cidade;
        private string $estado;
        private string $pais;
        
        //método construtor

        public function __construct(int $codigo,
                                    string $logradouro,
                                    string $numero,
                                    string $complemento,
                                    string $bairro,
                                    string $cep,
                                    string $cidade,
                                    string $estado,
                                    string $pais
        ){
            $this->codigo      = $codigo;
            $this->logradouro  = $logradouro;
            $this->numero      = $numero;
            $this->bairro      = $bairro;
            $this->cep         = $cep;
            $this->cidade      = $cidade;
            $this->complemento = $complemento;
            $this->estado      = $estado;
            $this->pais        = $pais;
        }//fim do construtor

        public function __get(string $dado):mixed
        {
            return $this->dado;

        }//fim do get

        public function __set(string $variavel, string $novoDado):void
        {
            $this->variavel = $novoDado;
        }

        public function imprimir():string
        {
            return "<br>Código: ".$this->codigo.
                   "<br>Logradouro: ".$this->logradouro.
                   "<br>Número: ".$this->numero.
                   "<br>Complemento: ".$this->complemento.
                   "<br>Bairro: ".$this->bairro.
                   "<br>CEP: ".$this->cep.
                   "<br>Cidade: ".$this->cidade.
                   "<br>Estado: ".$this->estado.
                   "<br>Pais: ".$this->pais;
        }

    }//fim da classe
   

?><!--Fim do php -->