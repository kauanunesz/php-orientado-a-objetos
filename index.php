<?php 
    require_once "autoload.php";
    use App\Http\Controllers\IngressoController;

    $controller = new IngressoController;

    $rota = $_GET['rota'] ?? 'home';

    if ($rota === 'vender') {
    $controller->store("Duna", 60.00, "Inteira");
    } 
    elseif ($rota === 'home') {
        echo "Bem-vindo ao sistema de ingressos!";
    } 
    elseif ($rota === 'lista')
    {
        $controller->index();
    }
    else {
        echo "Rota não encontrada.";
    }