<?php   
    namespace App\Models;

    class IngressoVip extends Ingresso
    {
        protected float $desconto = 0.3;
        
        public function vender(): void
        {
            $this->vendido = true;
            $descontoAplicado = $this->getValor() * (1 - $this->getDesconto());
            echo "Ingresso para o filme {$this->getFilme()} vendido com sucesso!\n";
            echo "Valor: R$" . $descontoAplicado ."\n";
            echo "Tipo: {$this->getTipo()}\n";
            
            echo "Desconto: R$". ($this->getValor() * $this->getDesconto()) . "\n";
        }
        public function getDesconto(): float
        {
            return $this->desconto;
        }
    }
    
// Desafio 1 (Rápido - Encapsulamento)
// No IngressoController, crie um novo método chamado index() que lista todos os ingressos vendidos (pode ser simulado com um array por enquanto).
// Exemplo de chamada:

// ?rota=lista → deve chamar $controller->index()


// Desafio 2 (Rápido - Polimorfismo)
// Faça o método venderIngresso() da BilheteriaService aceitar tanto Ingresso quanto IngressoVip sem precisar mudar nada (já deve estar quase funcionando).
// Depois teste vendendo os dois tipos via Controller.