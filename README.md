# FinanceSaas

okay começe a fazer,  eu quero que vc construa um Sistema SaaS de Gerenciamento Financeiro Pessoal baseado em Caixinhas (Orçamentos Separados)

📘 O que é a aplicação
Esta é uma aplicação web construída em PHP 8 com arquitetura MVC e MySQL, cujo objetivo é permitir que o usuário organize sua vida financeira dividindo sua receita em caixinhas (suborçamentos), controle despesas, acompanhe o saldo de cada caixinha, gerencie o valor do VR (vale refeição) e visualize dashboards e relatórios mensais.
É um sistema completo, organizado, simples de usar, visualmente direto, e com métricas financeiras importantes.
A aplicação deve funcionar como um gerenciador financeiro pessoal, onde cada usuário do sistema tem seus próprios dados.

🎯 Objetivo da aplicação
O objetivo é permitir que o usuário:
✔ Cadastre sua renda mensal (salário, VR, extras).
✔ Divida sua receita em “caixinhas” (ex.: investimento, lazer, sobra).
✔ Registre suas compras e diga de qual caixinha o dinheiro saiu.
✔ Acompanhe seu saldo por caixinha.
✔ Controle uma carteira separada para o VR.
✔ Veja relatórios mensais que comparam os meses.
✔ Veja um dashboard gráfico mostrando situação financeira, gastos e evolução.

🧩 Funcionalidades obrigatórias da aplicação
🔐 1. Autenticação (Login e Cadastro)

Registro de usuário.
Login.
Logout.
Proteção de rotas usando sessões.
Cada usuário vê apenas seus próprios dados.


💰 2. Módulo de Receitas
O usuário deve poder registrar suas receitas:

Salário
VR
Extras (freela, bônus, etc.)

Funções obrigatórias:

Criar receita.
Editar receita.
Listar receitas.
Excluir receita.
O sistema deve calcular receita mensal total.


📦 3. Caixinhas (Boxes)
O usuário pode criar várias caixinhas, por exemplo:

Investimento
Lazer
Sobra
Saúde
Reserva de emergência

Cada caixa contém:

Nome
Valor alocado (quanto o usuário quer reservar)
Saldo atual (valor vivo da caixa)

Funções:

Criar caixinha
Editar caixinha
Excluir caixinha
Atualizar automaticamente quando ocorrerem despesas


🧾 4. Despesas
O usuário registra despesas informando:

Valor
Descrição
Data
De qual caixinha saiu o dinheiro

Funções automáticas:

Ao registrar uma despesa, o sistema subtrai automaticamente o valor do saldo da caixinha correspondente.
Listagem de todas as despesas.
Filtro por caixinha e por mês.


🍽 5. Controle de VR (Carteira separada)
O VR tem um módulo próprio independente das caixinhas.
O usuário deve registrar:

Créditos de VR (entradas)
Débitos de VR (refeições, cartões, etc.)

O sistema deve:

Calcular saldo total de VR.
Mostrar histórico completo.
Calcular média diária útil de gastos.


📊 6. Dashboard
O dashboard deve exibir:
Cards com números:

Total investido.
Saldo total das caixinhas.
Saldo do VR.
Gastos totais do mês.
Economia mensal.

Gráficos (com Chart.js):

Pizza → distribuição das caixinhas.
Linha → evolução dos gastos por mês.
Barras → categorias mais gastas.


📅 7. Relatório Mensal
O sistema deve gerar relatórios mensais contendo:

Total de receitas.
Total de despesas.
Economia do mês.
Total investido.
Total de VR usado.
Comparação com o mês anterior (aumento/diminuição).

Módulo deve ter:

Listagem de meses.
Comparativo visual.
Totais do período.
