<?php
$lanches = [
    ["nome" => "X-Bacon", "img" => "img/xbacon.jpeg"],
    ["nome" => "Triplo Burguer", "img" => "img/xtriplo.avif"],
    ["nome" => "X-Frango", "img" => "img/xfrango.webp"]
];

$refrigerantes = [
    ["nome" => "Coca Cola", "img" => "img/1xg.webp"],
    ["nome" => "Fanta Uva", "img" => "img/fanta.webp"],
    ["nome" => "Sprite", "img" => "img/009397_1.webp"]
];

$acompanhamentos = [
    ["nome" => "Nuggets", "img" => "img/nugget.webp"],
    ["nome" => "Batata Frita", "img" => "img/batata.webp"],
    ["nome" => "Anéis de Cebola", "img" => "img/onion.webp"]
];

$menu = [
    "Lanches" => $lanches,
    "Refrigerantes" => $refrigerantes,
    "Acompanhamentos" => $acompanhamentos
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvate Smash Burguer</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #7b0a00;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            background-color: #f85c02;
            padding: 10px;
        }

        header img {
            width: 200px;
        }

        header h2 {
            color: white;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 0;
            gap: 20px;
            background-color: wheat;
        }

        .cards {
            width: 90%;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: 0.2s;
        }

        .card img {
            width: 300px;
            height: 230px;
            border-radius: 8px;
            margin: 10px 0;
        }

        .card button {
            border: none;
            width: 110px;
            height: 50px;
            background-color: red;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.4s;
        }

        .card button:hover {
            transform: scale(1.08);
        }
    </style>
</head>

<body>

<header>
    <img src="img/logo-ssb.png" alt="logo">
    <h2>Salvate Smash Burguer</h2>
</header>

<main>

<?php foreach ($menu as $categoria => $itens): ?>
    <section class="container">
        <h1><?= $categoria ?></h1>

        <div class="cards">
            <?php foreach ($itens as $item): ?>
                <div class="card">
                    <h3><?= $item["nome"] ?></h3>
                    <img src="<?= $item["img"] ?>">
                    <button>Comprar</button>
                </div>
            <?php endforeach; ?>
        </div>

    </section>
<?php endforeach; ?>

</main>

</body>
</html>