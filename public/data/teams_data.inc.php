<?php
$teams = array(
    array('id_team'=>'1','name'=>'Aerosmith','alias'=>'aerosmith','country'=>'США','content'=>'','date'=>'1970','style'=>'хард-рок','path'=>'assets/teams/aerosmith.jpg','note'=>NULL),
    array('id_team'=>'2','name'=>'Pink Floyd','alias'=>'pink-floyd','country'=>'Великобритания','content'=>'','date'=>'1965','style'=>'психоделический-рок','path'=>'assets/teams/pink-floyd.jpg','note'=>NULL),
    array('id_team'=>'3','name'=>'The Beatles','alias'=>'the-beatles','country'=>'Великобритания','content'=>'','date'=>'1960','style'=>'рок-н-ролл','path'=>'assets/teams/beatles.jpg','note'=>NULL),
    array('id_team'=>'4','name'=>'AC/DC','alias'=>'ac-dc','country'=>'Австралия','content'=>'','date'=>'1973','style'=>'хард-блюз-рок','path'=>'assets/teams/acdc.jpg','note'=>NULL),
    array('id_team'=>'5','name'=>'Scorpions','alias'=>'scorpions','country'=>'ФРГ','content'=>'','date'=>'1965','style'=>'хард-рок','path'=>'assets/teams/scorpions_.jpg','note'=>NULL),
    array('id_team'=>'6','name'=>'Ленинград','alias'=>'ленинград','country'=>'Россия','content'=>'','date'=>'1997','style'=>'ска, фолк, панк','path'=>'assets/teams/leningrad.jpg','note'=>NULL)
);
?>

<div class="teams-list">
    <?php foreach($teams as $team): ?>
        <div class="card">
            <img class="teams_img" src="/<?= htmlspecialchars($team['path']) ?>" alt="<?= htmlspecialchars($team['name']) ?>">
            <div class="card_text">
                <h3><?= htmlspecialchars($team['name']) ?></h3>
                <p><strong>Страна:</strong> <?= htmlspecialchars($team['country']) ?></p>
                <p><strong>Год основания:</strong> <?= htmlspecialchars($team['date']) ?></p>
                <p><strong>Стиль группы:</strong> <?= htmlspecialchars($team['style']) ?></p>
                <a href="/teams/<?= htmlspecialchars($team['alias']) ?>" class="btn">подробнее...</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>