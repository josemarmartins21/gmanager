# Secção de Pagamentos

**Versão:** 1.0.0

**Status:** Em Planeamento

**Dependências:**

- Vendas;
- Utilizadores.

---

# Objetivo

A secção de pagamentos tem como objectivo permitir o controlo dos valores recebidos e pendentes das vendas realizadas no estabelecimento.

Pretende fornecer aos gestores e operadores de caixa mecanismos para registar pagamentos, acompanhar dívidas, efectuar reversões e consultar o histórico das movimentações financeiras.

Adicionalmente, deverá permitir a gestão dos métodos de pagamento disponibilizados pelo estabelecimento.

---

# Problema

Sem um mecanismo adequado de controlo de pagamentos, os gestores ficam impossibilitados de acompanhar com precisão a situação financeira das vendas realizadas.

Isso resulta em:

- Dificuldade em identificar vendas parcialmente pagas;
- Perda de controlo sobre valores pendentes;
- Dificuldade em identificar pagamentos incorrectos;
- Ausência de histórico das operações financeiras;
- Falta de controlo sobre os métodos de pagamento utilizados;
- Inconsistências entre os valores vendidos e os valores efectivamente recebidos.

---

# Objetivos do Módulo

- Registar pagamentos associados às vendas;
- Permitir pagamentos parciais e integrais;
- Controlar os valores pendentes das vendas;
- Permitir a reversão total ou parcial de pagamentos;
- Manter um histórico das movimentações financeiras;
- Permitir a gestão dos métodos de pagamento;
- Garantir a rastreabilidade das operações realizadas pelos utilizadores.

---

# Usuários

| Perfil        | Acesso   |
| ------------- | -------- |
| Administrador | Completo |
| Default       | Parcial  |

O perfil Default poderá consultar as informações financeiras das vendas e realizar operações de pagamento ou reversão, desde que possua as respectivas permissões.

A gestão dos métodos de pagamento deverá ser reservada aos utilizadores autorizados.

---

# User Stories

## 💰 Módulo de Pagamentos

**US-01:** Como operador de caixa, quero consultar a situação financeira de uma venda para identificar o valor total, o montante recebido e o saldo pendente.

**US-02:** Como operador de caixa, quero registar pagamentos directamente na página de detalhes de uma venda, para actualizar a sua situação financeira.

**US-03:** Como operador de caixa, quero poder efectuar pagamentos parciais, para permitir que um cliente liquide uma venda em diferentes momentos.

**US-04:** Como gestor, quero consultar o histórico de pagamentos de uma venda, para acompanhar todas as movimentações financeiras realizadas.

**US-05:** Como utilizador autorizado, quero efectuar a reversão de um pagamento, para corrigir operações financeiras realizadas incorrectamente.

**US-06:** Como utilizador autorizado, quero efectuar reversões parciais, para corrigir apenas uma parte do valor recebido.

**US-07:** Como operador de caixa, quero adicionar ou actualizar a nota de uma venda, para registar observações relevantes sem alterar directamente os seus dados comerciais.

## 💳 Módulo de Métodos de Pagamento

**US-08:** Como administrador, quero registar métodos de pagamento, para disponibilizar diferentes formas de recebimento.

**US-09:** Como administrador, quero editar os métodos de pagamento existentes, para actualizar as suas informações.

**US-10:** Como administrador, quero activar ou desactivar métodos de pagamento, para controlar quais estão disponíveis durante o registo de pagamentos.

**US-11:** Como administrador, quero eliminar métodos de pagamento que já não sejam necessários, desde que não comprometa a integridade do histórico financeiro.

---

# Funcionalidades

A secção deverá apresentar duas áreas funcionais:

## 1. Gestão de pagamentos

Esta funcionalidade estará integrada na página de detalhes de cada venda.

### 1.1. Visualização dos dados da venda

Deverão ser apresentados:

- Identificador da venda;
- Data da venda;
- Produtos comercializados;
- Valor total da venda;
- Total recebido;
- Saldo pendente;
- Situação financeira;
- Nota da venda.

Os dados comerciais e financeiros deverão estar disponíveis apenas para consulta.

**Excepção:** o campo `nota` poderá ser editado directamente nesta secção.

### 1.2. Registo de pagamentos

Deverá existir um botão para iniciar o registo de um pagamento.

Ao clicar, será apresentado um modal contendo um formulário com:

- Valor a pagar;
- Método de pagamento;
- Data do pagamento, quando aplicável.

O formulário deverá apresentar o saldo pendente da venda para orientar o operador.

Após a confirmação, o sistema deverá registar o pagamento e actualizar a situação financeira da venda.

### 1.3. Reversão de pagamentos

Cada pagamento registado deverá disponibilizar uma acção para iniciar a sua reversão.

Ao clicar, será apresentado um modal contendo:

- Informações do pagamento original;
- Valor originalmente recebido;
- Valor ainda disponível para reversão;
- Valor a reverter;
- Motivo da reversão.

A reversão poderá ser total ou parcial.

Após a confirmação, o sistema deverá actualizar os valores recebidos e pendentes da venda.

### 1.4. Histórico de pagamentos

Deverá existir uma listagem dos pagamentos efectuados na venda, apresentando:

- Data do pagamento;
- Valor recebido;
- Método utilizado;
- Utilizador responsável;
- Estado do pagamento;
- Acções disponíveis.

As reversões deverão permanecer associadas ao pagamento original, permitindo consultar o histórico das respectivas operações.

## 2. Gestão de métodos de pagamento

Esta funcionalidade deverá possuir uma secção independente.

Deverá disponibilizar um CRUD com:

- Listagem dos métodos de pagamento;
- Criação;
- Consulta de detalhes;
- Edição;
- Activação e desactivação;

Os métodos de pagamento poderão representar, por exemplo:

- Numerário;
- Transferência bancária;
- Multicaixa Express;
- TPA.

A listagem deverá permitir pesquisar e filtrar os métodos por estado.

---

# Requisitos Funcionais

## RF001 — Consulta financeira da venda

O sistema deverá apresentar os dados comerciais e financeiros da venda, permitindo consultar o seu estado de liquidação.

## RF002 — Registo de pagamentos

O sistema deverá permitir associar pagamentos a vendas existentes.

## RF003 — Pagamentos parciais

O sistema deverá permitir registar múltiplos pagamentos para uma mesma venda.

## RF004 — Actualização da situação financeira

O sistema deverá actualizar automaticamente o saldo pendente e a situação financeira após cada pagamento ou reversão.

## RF005 — Reversão de pagamentos

O sistema deverá permitir efectuar reversões totais ou parciais de pagamentos previamente registados.

## RF006 — Histórico financeiro

O sistema deverá manter o histórico dos pagamentos e respectivas reversões.

## RF007 — Gestão de métodos de pagamento

O sistema deverá disponibilizar mecanismos para criar, consultar, editar, activar, desactivar e eliminar métodos de pagamento.

## RF008 — Protecção do histórico financeiro

O sistema deverá impedir a eliminação de pagamentos e reversões já confirmados.

## RF009 — Actualização da nota da venda

O sistema deverá permitir editar exclusivamente o campo `nota` através da secção de pagamentos.

## RF010 — Controlo de permissões

O sistema deverá validar as permissões do utilizador antes de permitir qualquer operação financeira ou administrativa.

---

# Regras de Negócio

## RN001 — Associação do pagamento

Todo pagamento deverá estar associado a uma venda existente.

## RN002 — Valor do pagamento

O valor de um pagamento deverá ser obrigatoriamente superior a zero.

## RN003 — Limite do pagamento

O sistema não deverá permitir que o valor recebido ultrapasse o saldo pendente da venda.

## RN004 — Múltiplos pagamentos

Uma venda poderá possuir vários pagamentos, desde que a soma dos valores líquidos recebidos não ultrapasse o valor total da venda.

## RN005 — Imutabilidade dos pagamentos

Após a confirmação de um pagamento, os seus dados financeiros não poderão ser directamente editados ou eliminados.

Qualquer correcção deverá ser realizada através de uma reversão.

## RN006 — Reversão de pagamentos

Uma reversão deverá estar obrigatoriamente associada a um pagamento existente.

## RN007 — Limite da reversão

O valor acumulado das reversões de um pagamento não poderá ultrapassar o valor originalmente recebido.

## RN008 — Justificação da reversão

Toda reversão deverá possuir um motivo que justifique a operação.

## RN009 — Histórico das operações

O sistema deverá preservar o histórico dos pagamentos e reversões, incluindo o utilizador responsável e a data de realização.

## RN010 — Consulta dos dados da venda

Os dados comerciais e financeiros da venda deverão ser apresentados em modo de consulta.

O campo `nota` será a única informação da venda directamente editável nesta secção.

## RN011 — Métodos de pagamento activos

Apenas métodos de pagamento activos poderão ser seleccionados durante o registo de novos pagamentos.

## RN012 — Restrição de eliminação dos métodos de pagamento

O sistema não deverá permitir eliminar todos os métodos de pagamento existentes.

Deverá permanecer pelo menos um método de pagamento disponível.

## RN013 — Métodos utilizados em pagamentos

Um método de pagamento que já tenha sido utilizado em operações financeiras não deverá poder ser eliminado.

Nestes casos, deverá ser possível desactivá-lo, preservando o histórico das operações.

## RN014 — Métodos de pagamento

O nome e o código de um método de pagamento deverão ser únicos.

## RN016 — Consistência financeira

O registo de pagamentos e reversões deverá ser realizado através de transacções na base de dados, garantindo a consistência das informações financeiras.

---

# Estados Financeiros da Venda

A situação financeira deverá ser determinada automaticamente com base no valor total da venda e nos pagamentos líquidos recebidos.

| Estado   | Condição                                           |
| -------- | -------------------------------------------------- |
| Pendente | Nenhum valor recebido                              |
| Parcial  | Existe valor recebido, mas ainda há saldo pendente |
| Pago     | O valor total foi liquidado                        |

**Fórmulas:**

Total recebido = Soma dos pagamentos - Soma das reversões

Saldo pendente = Total da venda - Total recebido

---

# Fluxo Determinado

## 1. Gestão de pagamentos

```text
┌──────────────────────────────┐
│ 1. Acessar listagem de vendas│
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│ 2. Seleccionar uma venda     │
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│ 3. Visualizar detalhes       │
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│ 4. Consultar dados financeiros│
└──────────────┬───────────────┘
               │
               ▼
        Escolher acção
               │
       ┌───────┴────────┐
       ▼                ▼
 Registar pagamento  Consultar histórico
       │                │
       ▼                ▼
 Abrir modal       Seleccionar pagamento
       │                │
       ▼                ▼
 Preencher formulário  Iniciar reversão
       │                │
       ▼                ▼
 Validar dados       Abrir modal
       │                │
       ▼                ▼
 Confirmar pagamento Preencher motivo e valor
       │                │
       ▼                ▼
 Actualizar saldo    Validar reversão
       │                │
       │                ▼
       │          Confirmar reversão
       │                │
       └────────┬───────┘
                ▼
       Actualizar informação
                │
                ▼
       Encerrar operação
```

## 2. Gestão de métodos de pagamento

```text
┌──────────────────────────────┐
│ 1. Acessar métodos pagamento │
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│ 2. Listar métodos existentes │
└──────────────┬───────────────┘
               │
               ▼
          Escolher acção
               │
       ┌───────┴─────────┐
       ▼                 ▼
 Novo método       Seleccionar método
       │                 │
       ▼                 ▼
 Preencher formulário  Visualizar detalhes
       │                 │
       ▼                 ▼
 Validar dados       Escolher operação
       │                 │
       ▼           ┌─────┼──────────┐
 Criar método       ▼     ▼          ▼
                  Editar Activar/   Eliminar
                         Desactivar
                     │     │          │
                     ▼     ▼          ▼
                   Validar permissões
                         │
                         ▼
                  Aplicar restrições
                         │
                         ▼
                  Actualizar listagem
                         │
                         ▼
                    Encerrar
```

---

# Restrições e Considerações Técnicas

1. Os pagamentos confirmados deverão ser tratados como registos financeiros imutáveis.
2. As reversões não deverão eliminar os pagamentos originais.
3. As operações financeiras deverão ser protegidas contra registos concorrentes, evitando que dois operadores liquidem simultaneamente o mesmo saldo.
4. Os cálculos monetários deverão utilizar valores inteiros em Kz, evitando imprecisões de ponto flutuante.
5. A desactivação de um método de pagamento não deverá afectar os pagamentos históricos que o utilizaram.
6. O sistema deverá registar automaticamente o utilizador responsável por cada operação.
7. As operações de pagamento e reversão deverão ser executadas atomicamente.
8. A interface deverá apresentar confirmações antes de operações irreversíveis.
9. Os métodos de pagamento iniciais deverão ser disponibilizados através de uma Seeder.
10. A eliminação de métodos de pagamento deverá ser uma operação excepcional, privilegiando-se a desactivação.

---

# Funcionalidades Futuras

As seguintes funcionalidades poderão ser consideradas em versões posteriores:

- Emissão e impressão de recibos;
- Relatórios de recebimentos por período;
- Resumo diário de pagamentos por método;
- Fecho diário de caixa;
- Exportação de relatórios financeiros em PDF;
- Identificação de operadores responsáveis pelos recebimentos;
- Histórico de alterações administrativas dos métodos de pagamento.

Estas funcionalidades não fazem parte do âmbito obrigatório da versão 1.0.0.
