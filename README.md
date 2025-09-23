    Sistema de Gerenciamento de Usuários com PHP e MySQL
Este é um projeto simples de sistema de cadastro, login e gerenciamento de usuários desenvolvido com PHP, MySQL e CSS. Ele demonstra operações CRUD (Create, Read, Update, Delete) básicas em um banco de dados.

Estrutura do Projeto:
* config.php: Contém as informações de conexão com o banco de dados.

* home.php: A página inicial do sistema, com links para login, cadastro e a lista de usuários.

* formulario.php: A página de cadastro de novos usuários. Processa os dados do formulário e os insere na tabela usuarios.

* login.php: A tela de login, que direciona para o script de autenticação.

* testLogin.php: O script que verifica as credenciais de login no banco de dados.

* listar_usuarios.php: Exibe uma lista de todos os usuários cadastrados na tabela usuarios.

* delete.php: O script que deleta um usuário específico do banco de dados, com base no nome fornecido pela URL.

Funcionalidades do Sistema:
* Cadastro: O formulário em formulario.php permite o registro de novos usuários. Ele inclui validação de email via JavaScript para aceitar apenas domínios @gmail.com ou @hotmail.com.

* Login: A página login.php permite que usuários existentes acessem o sistema. O script testLogin.php verifica se o email e a senha correspondem a um registro no banco de dados.

* Listagem: A página listar_usuarios.php exibe todos os usuários cadastrados em uma tabela organizada.

* Deleção: A partir da página de listagem, é possível deletar um usuário clicando no link "Deletar". O script delete.php executa a ação e redireciona de volta para a lista.

* Modo Escuro: As páginas home.php, formulario.php e login.php possuem um botão para alternar entre os modos claro e escuro, oferecendo uma experiência de usuário mais agradável.

Notas de Segurança
Este projeto é para fins de estudo e demonstração.

* O script delete.php usa mysqli_real_escape_string para prevenir ataques de SQL Injection, o que é uma boa prática.

* A senha é armazenada em texto simples no banco de dados, o que não é seguro para ambientes de produção. Em uma aplicação real, você deve sempre usar funções de hash, como password_hash() e password_verify(), para armazenar senhas de forma segura.