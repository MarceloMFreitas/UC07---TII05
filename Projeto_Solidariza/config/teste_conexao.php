<?php
/*include 'conexao_exemplo.php';

if ($conexao->connect_error) {
    echo '<h2>Erro ao conectar ao banco de dados</h2>';
} else {
    echo '<h2>Conexão bem-sucedida!</h2>';
}*/

require_once 'conexao.php';

$smtp = $pdo->query('SELECT count(*) as total from campanhas');
$resultado = $smtp->fetch();

echo '<h2>Total de campanhas: <strong>' . $resultado['total'] . '</strong></h2>';

?>