# 1.7.6 09/12/26
- `ShoppingCartValidateCheckout`: registra no Activity Log do WHMCS cada gateway bloqueado (gateway + client id), permitindo medir a frequencia de bloqueios

# 1.7.5 08/12/26
- `ShoppingCartValidateCheckout`: cliente resolvido com `?->id` (guest checkout nao pode estourar TypeError)
- `PrefByClientController::createOrEditSummaryPage`: `userid` ausente/invalido nao chega ao repository (sem TypeError/warning)

# 1.7.4 08/12/26
- Seguranca: buscas de cliente por id/nome/dominio/email passam a usar bindings (`Client::getClientsByType`, `PrefByClientRepository::indexByType`) — eliminava SQL injection via `search-string`/`searchText`
- `api.php`: aceita somente POST com JSON e mesma origem; removido fallback para `$_POST` (mitiga CSRF)
- Pagina do addon: controller/metodo com allowlist (nao executa mais metodo arbitrario de `$_REQUEST['r']`)
- Hooks: guards de `client_id`/`userid` nulos e de lista de gateways vazia; corrige `TypeError` em `getUnallowedGateways()` (client area `action=details`) e evita `paymentmethod` null / loop de refresh
- `VersionUpgrade`, `GeneralSettingsRepository`, `PrefByFraudRepository`: leitura null-safe (some o `Attempt to read property "value" on null` no admin)
- `GeneralSettingsController`/`PrefByFraudController`: chaves de checkbox ausentes tratadas (`?? ''`)
- Processamento de fraude no cron protegido por `try/catch` (nao aborta `AfterCronJob`/`AfterFraudCheck`)
- `AutoCancel`: data invalida tratada; `UpdateClientPendingInvoicesGatewayEvent` loga so ids/resultado (sem payload de fatura)
- `lkngatewaypreferences.json` sincronizado em 1.7.4

# 1.7.3 08/12/26
- Hook `DailyCronJob` (auto-cancel): removida a coluna `total` da consulta a `tblorders` — a coluna não existe no WHMCS e o `SQLSTATE[42S22]` abortava todo o restante do cron diário (`lib/hooks.php:398`)
- Hook agora protegido por `try/catch`: falha do auto-cancel é registrada em log e não interrompe os demais hooks do `DailyCronJob`
- `AutoCancel::shouldCancel()` usa apenas `date`/`status`; sem mudança de comportamento
- `lkngatewaypreferences.json` sincronizado com a versão real (estava em 1.7.1 desde a 1.7.2)

# 1.7.2 25/11/26
- Corrige HTTP 500 em `viewinvoice.php` para clientes sem linha em `mod_lkngatewaypreferences_by_client`: `first('gateways')` retorna null e o encadeamento `->gateways` estourava `Attempt to read property "gateways" on null` (`PrefByClientRepository::getOne`, linha 27)
- Mesma guarda aplicada em `PrefByCountryRepository::getOne` e `getGlobalPref` (falha idêntica quando não existe registro do país/global)
- Sem mudança de semântica: ausência de preferência continua caindo para país -> global; o retorno vazio já era o esperado pela linha seguinte

# 1.7.1 24/11/26
- Fraude: `UpdateClient`/`UpdateInvoice` apenas quando o gateway realmente difere (elimina webhook `ClientEdit` sem mudança)
- Fraude: limite de 25 mudanças de status por execução (não bloqueia o checkout)
- Fraude: lógica unificada em `lknGwProcessFraudOrders()` para `AfterCronJob` e `AfterFraudCheck`
- Mesmo fix publicado como 1.6.3 na linha 1.6.x (hotfix de produção)

# 1.6.3 24/11/26
- Hotfix na linha 1.6.x do fix acima (produção em 1.6.2)

# 1.7.0 17/11/26
- Endpoint público `public.php` (ação `gateways-by-country`) para o checkout consultar os gateways permitidos por país, com fallback global, same-origin e rate limit
- Hook `ShoppingCartValidateCheckout` validando o gateway postado contra a lista permitida (prioridade cliente > país > global)
- Traduções da mensagem de erro em en, pt-BR e pt-PT
- Documentação do endpoint e da limitação de CSRF no README
- `Lang::text()` com fallback (idioma atual -> inglês -> a própria chave): nunca retorna null; corrige HTTP 500 no hook quando a tradução não existe no addon instalado
- Teste `tests/lang-fallback.php` cobrindo pt-BR, pt-PT, en, es e chave inexistente

# 1.6.2 01/07/24
- Remoção de funções de licença.

# 1.6.1 06/05/24
- Adicionar compatibilidade com checkout custom da Link Nacional

# 1.6.0 26/11/24
- #40 Adicionado a parte de esconder o gateway no checkout personalizado
- #42 Correção nos caminhos dinâmicos do módulo
- #39 Correção ao gerar logs
- #38 Correção de erro ao não encontrar arquivo
- #37 Correção de erro ao reativar o módulo

# 1.5.0 02/01/24
- #27 Adicionada nova aba para preferências para fraude
- #15 Adicionado aviso de novas versões
- #26 Melhorias de verificação de licença
- #29 Melhorada internacionalização de logs

# 1.4.0 - 07/12/23
- #19 Removido link vazio da logo no banner
- #20 Modificado link de compra para o endereço correto
- #23 Adicionada feature de adicionar notas aos clientes com pedido alterado
- Modificado comportamento da feature de alterar pedidos Fraude para Pendente apenas se Fraude for detectada enquanto a opção estiver selecionada

# 1.3.1 - 05/12/23
- #22 Adicionar licença individual e geral.

# 1.3.0 - 30/11/23
- #11 Ajuste para definição de gateways para pedidos fraudulentos somente estar disponível para usuários pro
- #11 Ajustado para limite do plano gratuito ser contemplado pelo plugin
- #11 Adicionada explicação de como adicionar preferências de gateway para clientes
- #14 Adicionada opção de inserir preferências de cliente diretamente pela tela de preferências por cliente
- #14 Adicionado aviso de que opção de inserir preferência diretamente na tela do cliente é apenas para usuários pro
- #16 Adicionada opção de definir pedidos fraudulentos como pendentes automaticamente
- Atualizados termos

# 1.2.1
- Ajustes para não exposição do código-fonte de hooks.php

# 1.2.0
- Implementar licença
- Implementar suporte para inglês, português do Brasil e português de Portugal

# 1.1.1 - 19/07/23
- Adicionar feedback ao salvar preferências de gateway
- Aprimorar configuração de gateways para pedidos fraudulen

# 1.1.0 - 06/07/23
- Simplificar estrutura do módulo
- Aprimorar lógica para definir quais gateways estão permitidos para um cliente
- Implementar verificação de gateway na página viewinvoice.php
- Implementar evento para atualizar faturas em estado pendente quando preferência específica para cliente é editada
- Corrigir bug no helper Config

# 1.0.0 - 29/05/23
- Definir gateways permitidos globalmente, para todos os países
- Definir gateways permitidos por país
- Definir gateways permitodos por cliente
- Exibição ou não exibição automática dos gateways na fatura e no checkout
- Verificação e troca automática para gateway permitido a cliente na criação da fatura
