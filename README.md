# EcoAlerta

Sistema web para registro e acompanhamento de denúncias ambientais em Botucatu/SP. O cidadão cria uma conta, registra o problema com localização e foto, e acompanha o status até a resolução. O administrador gerencia as denúncias por um painel com indicadores e relatório em PDF.

## Funcionalidades

- Cadastro e login de usuários, com senhas armazenadas via `password_hash` e controle de sessão
- Perfis de acesso: usuário comum e administrador
- Registro de denúncia com tipo de problema, descrição, foto e endereço (preenchimento automático pelo CEP via ViaCEP, com bairros de Botucatu)
- Fluxo de status: enviada, em análise, resolvida, cancelada
- Dashboard do administrador com gráficos (Chart.js)
- Relatório em PDF das denúncias (html2pdf)
- Auditoria: triggers no MySQL gravam em `logs_sistema` cada inserção e alteração, com o ID do usuário logado

## Tecnologias

PHP, MySQL, JavaScript, Bootstrap, Chart.js, Composer (spipu/html2pdf)

## Banco de dados

Tabelas: `usuarios`, `denuncias`, `tipos_problema`, `localizacoes`, `fotos_denuncia`, `logs_sistema`. O script completo está em `banco de dados script.txt`.

## Como executar

1. Importar `banco de dados script.txt` no MySQL
2. Ajustar as credenciais em `conexao_banco.php`
3. Rodar `composer install`
4. Servir a pasta com Apache/XAMPP e acessar `index.php`
