<?php
    require_once "autoload.php";
    
    use App\Models\Ingresso;
    use App\Models\IngressoVip;
    use App\Services\BilheteriaService;
    use App\Http\Controllers\IngressoController;

    $ingresso = new Ingresso("Avatar", 20.00, "Inteira");
    $ingressoVip = new IngressoVip("Poderoso Chefão", 50.00, "Vip");
    $bilheteria = new BilheteriaService; 
    $IngressoController = new IngressoController;

    $bilheteria->venderIngresso($ingresso);
    echo "==================================\n";
    $bilheteria->venderIngresso($ingressoVip);

    echo "==================================\n";
    $IngressoController->store("Devoradores de Estrelas", 50.00, "Inteira");
    
    // echo "===============================\n";
    // echo "Ingresso Padrão:\n";
    // $ingresso->vender();
    // $ingresso->exibirInfo();
    // echo $ingresso->getValor();
    // echo "\n";
    // echo "===============================\n";
    // echo "Ingresso Vip:\n";
    
    // $ingressoVip->vender();
    // $ingressoVip->exibirInfo();
    // echo $ingressoVip->getValor();
    // echo "\n===============================\n";