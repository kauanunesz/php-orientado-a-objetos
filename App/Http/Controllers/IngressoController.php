<?php 

    namespace App\Http\Controllers;
    use App\Models\Ingresso;
use App\Models\IngressoVip;
use App\Services\BilheteriaService;

    class IngressoController
    {
        private $ingressosVendidos = [
            ['filme' => 'Duna', 'valor' => 60.00, 'tipo' => 'Inteira'],
            ['filme' => 'Matrix', 'valor' => 40.50, 'tipo' => 'Meia'],
            ['filme' => 'Vingadores', 'valor' => 80.00, 'tipo' => 'Vip']
        ];
        public function store(string $filme, float $valor, string $tipo): void
        {
            $ingresso = new Ingresso($filme, $valor, $tipo);
            $ingressoVip = new IngressoVip('Vingadores', 80.00, 'Vip');
            $bilheteria = new BilheteriaService;
            $bilheteria->venderIngresso($ingresso);
            $bilheteria->venderIngresso($ingressoVip);

            echo "Venda processada com sucesso pelo Controller!\n";
        }

        public function index()
        {
            foreach ($this->ingressosVendidos as $item) {
                echo "Filme: {$item['filme']} - Preço: R$ {$item['valor']} ({$item['tipo']})<br>";
            }
        }
    }

// Desafio 1 (Rápido - Encapsulamento)
// No IngressoController, crie um novo método chamado index() que lista todos os ingressos vendidos (pode ser simulado com um array por enquanto).
// Exemplo de chamada:

// ?rota=lista → deve chamar $controller->index()