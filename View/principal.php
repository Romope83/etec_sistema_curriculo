<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Enlatados Juarez - Painel Principal</title>
    <style>
        /* Configurações de layout conforme página 7 do PDF */
        .w3-sidebar { width: 120px; }
        body, h1, h2, h3, h4, h5, h6 { font-family: "Montserrat", sans-serif; }
        #main { margin-left: 120px; }
        section { padding: 64px 16px; }
    </style>
</head>
<body class="w3-light-grey">

    <!-- Barra de Navegação Lateral (Página 8) -->
    <nav class="w3-sidebar w3-bar-block w3-center w3-blue">
        <a href="#home" class="w3-bar-item w3-button w3-hover-light-grey">
            <i class="fa fa-home w3-xxlarge"></i><p>HOME</p>
        </a>
        <a href="#dPessoais" class="w3-bar-item w3-button w3-hover-light-grey">
            <i class="fa fa-address-book-o w3-xxlarge"></i><p>Dados Pessoais</p>
        </a>
        <a href="#formacao" class="w3-bar-item w3-button w3-hover-light-grey">
            <i class="fa fa-mortar-board w3-xxlarge"></i><p>Formação</p>
        </a>
        <a href="#eProfissional" class="w3-bar-item w3-button w3-hover-light-grey">
            <i class="fa fa-briefcase w3-xxlarge"></i><p>Experiência</p>
        </a>
        <a href="#outrasFormacoes" class="w3-bar-item w3-button w3-hover-light-grey">
            <i class="fa fa-plus-square w3-xxlarge"></i><p>Outras Formações</p>
        </a>
    </nav>

    <div id="main">
        <!-- Etapa 2: HOME (Página 9) -->
        <header class="w3-container w3-padding-32 w3-center" id="home">
            <h1 class="w3-text-cyan">SISTEMA DE CURRICULOS</h1>
            <p>Bem-vindo ao portal de gestão de talentos.</p>
        </header>

        <!-- Etapa 3: Dados Pessoais (Página 9) -->
        <section id="dPessoais" class="w3-content">
            <h2 class="w3-text-cyan">Dados Pessoais</h2>
            <form action="" method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
                <input type="hidden" name="txtID" value="">
                <div class="w3-row w3-section">
                    <div class="w3-col" style="width:11%;"><i class="w3-xxlarge fa fa-user"></i></div>
                    <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtNome" type="text" placeholder="Nome Completo"></div>
                </div>
                <div class="w3-center">
                    <button name="btnAtualizar" class="w3-button w3-blue w3-round-large">Atualizar Dados</button>
                </div>
            </form>
        </section>

        <!-- Etapa 4: Formação Acadêmica (Página 10) -->
        <section id="formacao" class="w3-content">
            <h2 class="w3-text-cyan">Formação Acadêmica</h2>
            <form action="" method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
                <div class="w3-row-padding">
                    <div class="w3-half"><label>Data Inicial</label><input class="w3-input w3-border w3-round-large" name="txtInicioFA" type="date"></div>
                    <div class="w3-half"><label>Data Final</label><input class="w3-input w3-border w3-round-large" name="txtFimFA" type="date"></div>
                </div>
                <div class="w3-padding-16">
                    <input class="w3-input w3-border w3-round-large" name="txtDescFA" type="text" placeholder="Descrição: Ex.: Técnico em Desenvolvimento de Sistemas">
                </div>
                <div class="w3-center">
                    <button name="btnAddFormacao" class="w3-button w3-blue w3-round-large"><i class="fa fa-user-plus"></i></button>
                </div>
            </form>
            <table class="w3-table-all w3-centered w3-margin-top">
                <thead><tr class="w3-blue"><th>Início</th><th>Fim</th><th>Descrição</th><th>Apagar</th></tr></thead>
            </table>
        </section>

        <!-- Etapa 5: Experiência Profissional (Página 16) -->
        <section id="eProfissional" class="w3-content">
            <h2 class="w3-text-cyan">Experiência Profissional</h2>
            <form action="" method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
                <div class="w3-row-padding">
                    <div class="w3-half"><label>Data Inicial</label><input class="w3-input w3-border w3-round-large" name="txtInicioEP" type="date"></div>
                    <div class="w3-half"><label>Data Final</label><input class="w3-input w3-border w3-round-large" name="txtFimEP" type="date"></div>
                </div>
                <div class="w3-padding-16">
                    <input class="w3-input w3-border w3-round-large" name="txtEmpEP" type="text" placeholder="Empresa: Ex.: Centro Paula Souza">
                    <input class="w3-input w3-border w3-round-large w3-margin-top" name="txtDescEP" type="text" placeholder="Descrição do cargo">
                </div>
                <div class="w3-center">
                    <button name="btnAddEP" class="w3-button w3-blue w3-round-large"><i class="fa fa-user-plus"></i></button>
                </div>
            </form>
        </section>

		<!-- NOVA SEÇÃO: Outras Formações (Atividade conforme enunciado) -->
        <section id="outrasFormacoes" class="w3-content">
            <h2 class="w3-text-cyan">Outras Formações</h2>
            <form action="" method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
                <div class="w3-row-padding">
                    <div class="w3-half">
                        <label>Data Inicial</label>
                        <input class="w3-input w3-border w3-round-large" name="txtInicioOF" type="date">
                    </div>
                    <div class="w3-half">
                        <label>Data Final</label>
                        <input class="w3-input w3-border w3-round-large" name="txtFimOF" type="date">
                    </div>
                </div>
                <div class="w3-row w3-section">
                    <div class="w3-col" style="width:7%;">
                        <i class="w3-xxlarge fa fa-align-justify"></i>
                    </div>
                    <div class="w3-rest">
                        <!-- O enunciado pede txtDescEP para a descrição nesta seção -->
                        <input class="w3-input w3-border w3-round-large" name="txtDescEP" type="text" 
                               placeholder="Ex: Curso de Inglês - Inglês City">
                    </div>
                </div>
                <div class="w3-center">
                    <button name="btnAddOF" class="w3-button w3-blue w3-round-large">
                        <i class="fa fa-user-plus w3-xxlarge"></i>
                    </button>
                </div>
            </form>
            <div class="w3-container">
                <table class="w3-table-all w3-centered w3-margin-top">
                    <thead>
                        <tr class="w3-blue">
                            <th>Início</th>
                            <th>Fim</th>
                            <th>Descrição</th>
                            <th>Apagar</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </section>
    </div>
</body>
</html>