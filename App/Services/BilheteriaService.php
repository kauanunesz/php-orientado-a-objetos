<?php 
    namespace App\Services;
    
    use App\Models\Ingresso;

    class BilheteriaService
    {
        public function venderIngresso(Ingresso $ingresso)
        {
            $ingresso->vender();
            echo "Venda registrada na bilheteria com sucesso!\n";
        }
    }

// Desafio 2 (Rápido - Polimorfismo)
// Faça o método venderIngresso() da BilheteriaService aceitar tanto Ingresso quanto IngressoVip sem precisar mudar nada (já deve estar quase funcionando).