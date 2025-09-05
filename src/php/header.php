<?php
echo '<html lang="en">';
echo '<head>';
echo '    <meta charset="UTF-8">';
echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '    <title>Cadastre-se</title>';
echo '    <link rel="stylesheet" href="src/css/menuStyle1.css">';
echo '    <style>';
echo '        * {';
echo '            padding: 0;';
echo '            margin: 0;';
echo '        }';

echo '        body {';
echo '            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;';
echo '        }';

echo '        header img {';
echo '            max-width: 150px;';
echo '            max-height: 170px;';
echo '        }';

echo '        header {';
echo '            display: flex;';
echo '            flex-direction: column;';
echo '            justify-content: space-between;';
echo '            background-color: rgb(65, 83, 136);';
echo '            height: 130px;';
echo '            padding: 20px 0;';
echo '            text-align: center;';
echo '            padding: 30px;';
echo '        }';

echo '        section .menu {';
echo '            margin-top: 30px;';
echo '            margin-left: 20px;';
echo '            margin-right: 20px;';
echo '            display: flex;';
echo '            flex-direction: column;';
echo '            height: 620px;';
echo '        }';

echo '        section .cadastro {';
echo '            margin-top: 30px;';
echo '            margin-left: 20px;';
echo '            margin-right: 20px;';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            align-items: center;';
echo '        }';

echo '        footer {';
echo '            background-color: rgb(65, 83, 136);';
echo '            color: white;';
echo '            font-size: 15px;';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            align-items: center;';
echo '            height: 150px;';
echo '            font-family: Georgia, "Times New Roman", Times, serif;';
echo '        }';

echo '        button {';
echo '            width: 80px;';
echo '            height: 20px;';
echo '            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;';
echo '        }';

echo '        button a {';
echo '            text-decoration: none;';
echo '        }';

echo '        .botao button:hover {';
echo '            background-color: rgb(84, 153, 158);';
echo '        }';

echo '        nav button:hover {';
echo '            background-color: rgb(0, 110, 255);';
echo '        }';

echo '        nav a {';
echo '            padding: 20px;';
echo '            text-decoration: none;';
echo '            justify-content: center;';
echo '            align-items: center;';
echo '        }';

echo '        .principal {';
echo '            display: flex;';
echo '            justify-content: space-between;';
echo '            height: 60px;';
echo '            padding: 20px 0;';
echo '            padding-left: 25px;';
echo '            padding-right: 50px;';
echo '            gap: 200px;';
echo '        }';

echo '        .logo {';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            align-items: center;';
echo '            margin-left: 35px;';
echo '            text-decoration: none;';
echo '            font-size: large;';
echo '            font-family: Arial, Helvetica, sans-serif;';
echo '        }';

echo '        .login,a {';
echo '            color: white;';
echo '            margin-bottom: 20px;';
echo '        }';

echo '        .btn {';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            align-items: center;';
echo '            margin-right: 35px;';
echo '        }';

echo '        .btn button {';
echo '            border: none;';
echo '            background-color: rgb(50, 50, 178);';
echo '            color: white;';
echo '            font-size: 20px;';
echo '            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;';
echo '            width: 125px;';
echo '            height: 35px;';
echo '        }';

echo '        .coll-1,.coll-2 {';
echo '            display: flex;';
echo '            margin-top: 20px;';
echo '            margin-left: 10px;';
echo '            margin-right: 10px;';
echo '            margin-bottom: 15px;';
echo '            height: 285px;';
echo '            justify-content: space-evenly;';
echo '        }';

echo '        .item {';
echo '            display: flex;';
echo '            flex-direction: column;';
echo '            align-items: center;';
echo '            justify-content: center;';
echo '            width: 250px;';
echo '        }';

echo '        .cadastro {';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            flex-direction: column;';
echo '            align-items: center;';
echo '            border: 1px none;';
echo '            border-radius: 3px;';
echo '            height: 615px;';
echo '        }';

echo '        .rodape {';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            align-items: center;';
echo '        }';

echo '        .itemIMG {';
echo '            width: 400px;';
echo '            height: 400px;';
echo '        }';

echo '        .container {';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            margin-bottom: 160px;';
echo '        }';

echo '        .titulo {';
echo '            text-align: center;';
echo '        }';

echo '        .search-container {';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            margin-top: 20px;';
echo '        }';

echo '        .search-container input[type="text"] {';
echo '            width: 700px;';
echo '            padding: 20px;';
echo '            font-size: 16px;';
echo '            border: 2px solid #ccc;';
echo '            border-radius: 5px 0 0 5px;';
echo '            outline: none;';
echo '            transition: border-color 0.3s ease;';
echo '            height: 50px;';
echo '        }';

echo '        .search-container input[type="text"]:focus {';
echo '            border-color: #4CAF50;';
echo '        }';

echo '        .search-container button {';
echo '            padding: 10px 20px;';
echo '            font-size: 16px;';
echo '            border: 2px solid #ccc;';
echo '            border-left: none;';
echo '            border-radius: 0 5px 5px 0;';
echo '            background-color: #4CAF50;';
echo '            color: white;';
echo '            cursor: pointer;';
echo '            transition: background-color 0.3s ease;';
echo '            width: 90px;';
echo '            height: 50px;';
echo '        }';

echo '        .search-container button:hover {';
echo '            background-color: #45a049;';
echo '        }';

echo '        .painel {';
echo '            display: flex;';
echo '            gap: 30px;';
echo '            margin: 70px;';
echo '            width: 500px;';
echo '            margin-bottom: 20px;';
echo '        }';

echo '        .botao button {';
echo '            background-color: rgb(65, 83, 136);';
echo '            height: 40px;';
echo '            width: 150px;';
echo '            padding: 10px;';
echo '            border-radius: 5px 5px;';
echo '            border: rgb(65, 83, 136);';
echo '            font-family: Arial, Helvetica, sans-serif;';
echo '            color: white;';
echo '        }';

echo '        .desc {';
echo '            background-color: #f9f9f9;';
echo '            border: 1px solid #ddd;';
echo '            padding: 20px;';
echo '            margin: 10px auto;';
echo '            border-radius: 10px;';
echo '            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;';
echo '            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);';
echo '        }';

echo '       .desc h2 {';
echo '            color: #333;';
echo '            font-size: 18px;';
echo '            margin-bottom: 5px;';
echo '            margin-top: 20px;';
echo '            border-bottom: 2px solid #4CAF50;';
echo '            padding-bottom: 4px;';
echo '        }';

echo '        .desc p {';
echo '            font-size: 16px;';
echo '            color: #555;';
echo '            margin: 0 0 10px 10px;';
echo '        }';

            /* Fonte geral */
echo '        body {';
echo '            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;';
echo '            color: #333;';
echo '            margin: 0;';
echo '            padding: 0;';
echo '        }';

            /* Texto inicial "A partir de" */
echo '        .texto-inicial {';
echo '            text-transform: uppercase;';
echo '            font-size: 14px;';
echo '            color: #666;';
echo '            margin-bottom: 5px;';
echo '        }';

            /* Preço com desconto (Pix) */
echo '        .preco-pix {';
echo '            font-size: 28px;';
echo '            font-weight: bold;';
echo '            color: #2e7d32;';
                /* Verde escuro */
echo '            margin-bottom: 4px;';
echo '        }';

            /* Informação de desconto */
echo '        .desconto-info {';
echo '            color: #4CAF50;';
echo '            font-size: 14px;';
echo '            margin-bottom: 15px;';
echo '        }';

            /* Separador "ou" */
echo '        .ou {';
echo '            text-align: center;';
echo '            font-size: 13px;';
echo '            color: #aaa;';
echo '            margin: 10px 0;';
echo '        }';

            /* Container do preço parcelado */
echo '        .preco-parcelado-container {';
echo '            background-color: #f9f9f9;';
echo '            padding: 15px;';
echo '            border-radius: 8px;';
echo '            margin-bottom: 20px;';
echo '            border: 1px solid #e0e0e0;';
echo '        }';

            /* Preço total parcelado */
echo '        .preco-parcelado {';
echo '            font-size: 22px;';
echo '            font-weight: bold;';
echo '            color: #000;';
echo '            margin-bottom: 4px;';
echo '        }';

            /* Informações das parcelas */
echo '        .parcelas-info {';
echo '            font-size: 14px;';
echo '            color: #555;';
echo '        }';

            /* Valor da parcela em destaque */
echo '        .parcela-valor {';
echo '            color: #1976d2;';
                /* Azul forte */
echo '            font-weight: bold;';
echo '        }';

            /* Estilo geral dos botões */
echo '        .pagamento-button {';
echo '            width: 100%;';
echo '            padding: 12px 16px;';
echo '            border: none;';
echo '            border-radius: 6px;';
echo '            font-size: 16px;';
echo '            cursor: pointer;';
echo '            display: flex;';
echo '            flex-direction: column;';
echo '            align-items: center;';
echo '            transition: background 0.3s ease;';
echo '        }';

            /* Botão de formas de pagamento - com margem inferior para separação */
echo '        .pagamento-opcoes {';
echo '            background-color: #f0f0f0;';
echo '            color: #444;';
echo '            margin-bottom: 12px;';
echo '        }';

echo '        .pagamento-opcoes:hover {';
echo '            background-color: #e0e0e0;';
echo '        }';

            /* Botão comprar */
echo '        .comprar-button {';
echo '            background-color: #4CAF50;';
echo '            color: white;';
echo '            height: 50px;';
echo '        }';

echo '        .comprar-button:hover {';
echo '            background-color: #45a049;';
echo '        }';

            /* Ícones nos botões */
echo '        .icon {';
echo '            margin-right: 8px;';
echo '            font-size: 18px;';
echo '        }';

            /* Subtexto no botão comprar */
echo '        .subtext {';
echo '            font-size: 12px;';
echo '            color: #e0f2e9;';
echo '            margin-top: 4px;';
echo '            text-transform: uppercase;';
echo '            letter-spacing: 1px;';
echo '        }';

            /* Caixa fixa no canto direito e centralizada verticalmente */
echo '        .preco-container {';
echo '            position: fixed;';
echo '            top: 50%;';
echo '            right: 20px;';
echo '            transform: translateY(-50%);';
echo '            width: 320px;';
echo '            background-color: #ffffff;';
echo '            padding: 24px;';
echo '            border-radius: 12px;';
echo '            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);';
echo '            z-index: 999;';
echo '            display: flex;';
echo '            flex-direction: column;';
echo '            align-items: center;';
echo '        }';

echo '        .rodape {';
echo '            display: flex;';
echo '            flex-wrap: wrap;';
echo '            justify-content: center;';
                /* Centraliza os blocos */
echo '            align-items: center;';
echo '            max-width: 1000px;';
echo '        }';

echo '        .rodape div {';
echo '            flex: 1 1 300px;';
echo '            max-width: 1000px;';
echo '            gap: 30px;';
echo '        }';

echo '        .rodape h3 {';
echo '            margin-bottom: 10px;';
echo '            color: white;';
echo '            font-size: 20px;';
echo '        }';

echo '        .rodape a {';
echo '            color: white;';
echo '            text-decoration: none;';
echo '        }';

echo '        .rodape a:hover {';
echo '            text-decoration: underline;';
echo '        }';

echo '        .direitos {';
echo '            flex-basis: 100%;';
echo '            margin-top: 30px;';
echo '            font-size: 14px;';
echo '            color: white;';
echo '        }';

echo '        .rodape div {';
echo '            text-align: center;';
echo '        }';

        /* style.css */

echo '        body {';
echo '            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;';
echo '            background-color: #f9f9f9;';
echo '            color: #333;';
echo '            margin: 0;';
echo '            padding: 0;';
echo '        }';

            /* Título */
echo '        .inicio h2 {';
echo '            text-align: center;';
echo '            margin-top: 40px;';
echo '            color: #2c3e50;';
echo '            font-size: 32px;';
echo '            font-family: Georgia, "Times New Roman", Times, serif;';
echo '        }';

            /* Imagem centralizada */
echo '        .img1 {';
echo '            display: flex;';
echo '            justify-content: center;';
echo '            margin: 20px 0;';
echo '        }';

echo '        .img1 img {';
echo '            max-width: 580px;';
echo '            width: 100%;';
echo '            height: auto;';
echo '            border-radius: 10px;';
echo '            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);';
echo '        }';

            /* Texto */
echo '        .texto {';
echo '            max-width: 900px;';
echo '            margin: 0 auto 40px auto;';
echo '            padding: 0 20px;';
echo '        }';

echo '        .texto p {';
echo '            font-size: 14px;';
echo '            line-height: 1.6;';
echo '            text-align: justify;';
echo '            color: #444;';
echo '            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;';
echo '        }';

            /* Responsivo (mobile): caixa vira bloco centralizado */
echo '        @media (max-width: 768px) {';
echo '            .preco-container {';
echo '                position: static;';
echo '                transform: none;';
echo '                width: 100%;';
echo '                margin: 20px auto;';
echo '                border-radius: 0;';
echo '                box-shadow: none;';
echo '            }';
echo '        }';

echo '    </style>';
echo '</head>';
echo '<body>';
echo '    <header>';
echo '          <div class="principal">';
echo '              <a href="index.php" class="logo"><img src="https://raw.githubusercontent.com/nsr-alt/projeto-atualizado/refs/heads/master/src/img/logo.png" alt="logo-menu">EcoBit</a>';
echo '              <div class="search-container">';
echo '                    <input type="text" placeholder="Digite sua pesquisa..." />';
echo '                    <button type="submit">Buscar</button>';
echo '              </div>';
echo '              <nav class="btn">';           
echo '                    <p class="login">Olá, <a href="cadastrar.php">Entre</a> ou <br><a href="src/php/cadastrar.php">Cadastre-se</a></p>';
echo '              </nav>';
echo '          </div>';
echo'           <nav>';
echo'               <a href="ImpactoSocial.php">Impacto Social</a>';
echo'               <a href="TrocasComDescontos.php">Trocas com Descontos</a>';
echo'               <a href="Sustentabilidade.php">Sustentabilidade</a>';
echo'               <a href="Produtos.php">Produtos</a>';
echo'           </nav>';
echo '    </header>';
?>