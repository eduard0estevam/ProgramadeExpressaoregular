Validador Regex PHP & HTML Interativo

Uma aplicação web leve de arquivo único (Single-File PHP App) projetada para demonstrar, testar e inspecionar o comportamento da função de Expressões Regulares preg_match() do PHP em tempo real.

O projeto combina um validador de placas/códigos no formato padrão (AAA-0000) com uma interface moderna e interativa que permite auditar tanto casos de teste predefinidos quanto entradas manuais enviadas via servidor.
Tecnologias Utilizadas

    PHP 7.4+ (utilizando funções nativas como preg_match, htmlspecialchars, e manipulação de superglobais $_POST).

    HTML5 & CSS3 (com design responsivo utilizando Grid Layout e Flexbox).

    JavaScript Vanilla (para manipulação dinâmica do painel de inspeção do lado do cliente).

 Estrutura do Código

O script está contido em um único arquivo .php dividido em três partes principais:

    Processamento Backend (PHP):

        Define o padrão de expressão regular (/^[A-Z]{3}-\d{4}$/).

        Processa uma lista estática de testes (casos válidos e inválidos com descrições de falha).

        Gerencia requisições POST para validar valores inseridos manualmente pelo usuário.

    Interface Visual (HTML/CSS):

        Estruturada em duas colunas principais (Lista de Testes e Painel Inspetor / Formulário de Teste Live).

        Estilizada com um tema escuro (Dark Mode) de alto contraste.

    Interatividade (JavaScript):

        A função inspecionarTeste(elemento) lê atributos dinâmicos injetados pelo PHP e renderiza os detalhes da validação no painel lateral sem recarregar a página.

🚀 Como Usar
Pré-requisitos

Para executar este arquivo, você precisará de um servidor web local com suporte a PHP configurado (como XAMPP, Laragon, Docker ou o servidor embutido do PHP).
Passo a Passo

    Salve o código fornecido em um arquivo com a extensão .php (por exemplo: index.php) dentro do diretório raiz do seu servidor web (como htdocs ou www).

    Inicie o servidor PHP (caso use o servidor embutido, abra o terminal na pasta do arquivo e execute):
    Bash

    php -S localhost:8000

    Abra o seu navegador web e acesse:
    Plaintext

    http://localhost:8000

Funcionalidades Interativas

    Inspecionar Testes Prontos: Na coluna da esquerda, clique em qualquer um dos itens listados (como ABC-1234 ou AB-1234). O painel à direita exibirá instantaneamente a chamada exata da função preg_match executada pelo servidor e o motivo do resultado.

    Testar Nova Entrada: Na parte inferior da coluna direita, utilize o campo de input "Testar outro valor no PHP", digite uma string (ex: BRA-2026 ou abc-123) e clique em Validar. A página enviará os dados via POST e retornará se a expressão regular aprovou ou rejeitou o valor.
