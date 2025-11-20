<?php

//vchgjvghj
function getPDO() {
    $host = 'ftp.antrob.eu';
    $db   = 'u506280443_edualmDB';
    $user = 'u506280443_edualmdbUser';
    $pass = '3dH!tYtv!Uvz';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}




function getAllPlayers() {
    $pdo = getPDO();
    $stmt = $pdo->query("SELECT * FROM jogadores ORDER BY nome ASC");
    return $stmt->fetchAll();
}


function getPlayerStats($playerId) {
    $pdo = getPDO();
    $sql = "
        SELECT 
            j.id,
            j.nome,
            j.clube,
            j.selecao,
            SUM(e.golos) AS total_golos,
            SUM(e.assistencias) AS total_assistencias,
            SUM(e.cartoes_amarelos) AS total_cartoes_amarelos,
            SUM(e.cartoes_vermelhos) AS total_cartoes_vermelhos,
            SUM(e.minutos_jogados) AS total_minutos
        FROM jogadores j
        LEFT JOIN estatisticas e ON j.id = e.id_jogador
        WHERE j.id = :id
        GROUP BY j.id
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $playerId]);
    return $stmt->fetch();
}



function getAllPlayersWithStats() {
    $players = getAllPlayers();
    $result = [];

    foreach($players as $player) {
        $stats = getPlayerStats($player['id']);
        $result[] = $stats;
    }

    return $result;
}


$allPlayers = getAllPlayersWithStats();
print_r($allPlayers); 
