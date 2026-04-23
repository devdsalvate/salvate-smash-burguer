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
            outline: 0;
        }

        body {
            height: 100vh;
        }

        header {
            display: flex;
            flex-direction: row;
            font-size: 44px;
            font-weight: bold;
            justify-content: center;
            align-items: center;

        }

        header img {
            width: 300px;
        }

        .container img {
            width: 300px;
        }
    </style>
</head>
<body>
    <header>
        <img src="img/logo-ssb.png" alt="logo">
        <h2>Salvate Smash Burguer</h2>
    </header>
    <main>
        <section>
            <h1>Lanches</h1>
            <div class="container">
                <div class="lanche-1">
                    <h3>X-Bacon</h3>
                    <img src="img/xbacon.jpeg" alt="x-bacon">
                    <button>Comprar</button>
                </div>
                <div class="lanche-2">
                    <h3>Triplo Burguer</h3>
                    <img src="img/xtriplo.avif" alt="triplo-burguer">
                    <button>Comprar</button>
                </div>
                <div class="lanche-3">
                    <h3>X-Frango</h3>
                    <img src="img/xfrango.webp" alt="x-frango">
                    <button>Comprar</button>
                </div>                                
            </div>
        </section>
        <section> 
            <h1>Bebidas</h1> 
            <div class="container">
                <div class="refri-1">
                    <h3>Coca Cola</h3>
                    <img src="img/coca.png" alt="coca-cola">
                    <button>Comprar</button>
                </div>
                <div class="refri-2">
                    <h3>Fanta Uva</h3>
                    <img src="img/fanta-uva.png" alt="fanta-uva">
                    <button>Comprar</button>
                </div>
                <div class="refri-3">
                    <h3>Sprite</h3>
                    <img src="img/sprite.png" alt="sprite">
                    <button>Comprar</button>
                </div>                  
            </div>
        </section>
        <section>
            <h1>Acompanhamentos</h1>
            <div class="container">
                <div class="acompanhamento-1">
                    <h3>Nuggets</h3>
                    <img src="img/nugget.webp" alt="nuggets">
                    <button>Comprar</button>                    
                </div>                
                <div class="acompanhamento-2">
                    <h3>Batata Frita</h3>
                    <img src="img/batata.webp" alt="batata">
                    <button>Comprar</button>                    
                </div>

                <div class="acompanhamento-3">
                    <h3>Sorvete</h3>
                    <img src="img/sorvete.png" alt="sorvete">
                    <button>Comprar</button>                    
                </div>
            </div>
        </section>
    </main>

    
</body>
</html>