<?php 
    namespace App\Models;
    
    class Ingresso
    {
        private static int $contador = 0;
        private int $codigo = 0;
        private string $filme;
        private float $valor;
        private string $tipo;
        protected bool $vendido = false;

        public function __construct(string $filme, float $valor, string $tipo)
        {
            self::$contador += 1;
            $this->codigo = self::$contador;
            
            $this->filme = $filme;
            $this->valor = $valor;
            $this->tipo = $tipo;
        }

        public function getFilme(): string
        {
            return $this->filme;
        }

        public function getValor(): float
        {
            return $this->valor; 
        }
        public function getTipo(): string
        {
            return $this->tipo; 
        }
        
        public function vender(): void
        {
            $this->vendido = true;
            echo "Ingresso para o filme {$this->getFilme()} vendido com sucesso!\n";
            echo "Valor: R$ {$this->getValor()}\n";
            echo "Tipo: {$this->getTipo()}\n";
        }

        public function exibirInfo(): void
        {
            echo "Filme: {$this->getFilme()}\n";
            echo "Valor: R$ {$this->getValor()}\n";
            echo "Tipo: {$this->getTipo()}\n";
            echo "Código: {$this->codigo}\n";
            echo "Vendido: " . ($this->vendido ? "Sim" : "Não") . "\n";
        }
    }

// Melhore a classe Ingresso com mais encapsulamento:

// Torne os atributos $filme, $valor e $tipo private (em vez de public).
// Crie getters para eles:
// getFilme()
// getValor()
// getTipo()

// Atualize os métodos vender() e exibirInfo() para usar os getters quando necessário.
// Atualize IngressoVip se precisar.

// Depois teste novamente no navegador com ?rota=vender.