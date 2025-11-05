# Projeto 1 — Sistema de Cadastro (CRUD de Serviços)

**Aluno:** Paulo Artur Silva Felix  
**Disciplina:** Programação Web  
**Professor:** Daniel Brandão  

---

## 🎯 Objetivo
Estender o projeto de cadastro de clientes desenvolvido em sala de aula, criando um segundo módulo completo de cadastro (CRUD) com tema livre, utilizando PHP e MySQLi, mantendo a mesma estrutura de código e funcionamento do projeto base.

---

## 💼 Tema escolhido
**Cadastro de Serviços**

Permite gerenciar serviços prestados pela empresa, incluindo nome, descrição, preço e data de cadastro.

---

## ⚙️ Tecnologias utilizadas
- PHP 8.x  
- Banco de dados MySQL  
- Biblioteca MySQLi (procedural)  
- Servidor local XAMPP  

---

## 🧩 Funcionalidades implementadas
| Função | Descrição |
|--------|------------|
| Create | Permite incluir novos serviços |
| Read | Exibe todos os serviços cadastrados |
| Update | Permite alterar serviços existentes |
| Delete | Remove serviços do banco de dados |

---

## 🗃️ Estrutura da Tabela
```sql
CREATE TABLE servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🧭 Como executar o projeto
1. Coloque a pasta `projeto1` em `htdocs`.
2. Inicie Apache e MySQL no painel do XAMPP.
3. Importe o banco e execute o script SQL acima.
4. Acesse: `http://localhost/projeto1/`
5. Clique em **Serviços** para abrir o CRUD completo.