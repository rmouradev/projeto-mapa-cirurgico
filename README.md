# 🏥 Sistema de Mapa Cirúrgico (Dashboard Hospitalar)

Um ecossistema completo para gestão e visualização em tempo real de agendamentos em centros cirúrgicos. O projeto é composto por uma **API RESTful robusta em Java (Spring Boot)** e um **Painel Front-end dinâmico em PHP**.

## 🏗️ Arquitetura do Projeto

O sistema foi desenhado utilizando uma arquitetura baseada em microsserviços/desacoplamento, separando claramente as responsabilidades de persistência, regras de negócio e apresentação visual.

* **Back-end:** Java 17+ com Spring Boot 3
* **Front-end:** PHP 8 (cURL) + HTML5/CSS3 puro
* **Banco de Dados:** PostgreSQL
* **Integração:** REST API (JSON)

## ⚙️ Funcionalidades

* **Painel em Tempo Real:** Visualização em grid dividida por salas cirúrgicas, atualizada automaticamente.
* **Gestão de Conflitos:** O Service do Java possui travas (`RuntimeException`) que impedem o agendamento de duas cirurgias na mesma sala no mesmo horário.
* **Filtro Dinâmico:** Consulta do mapa cirúrgico filtrado por data específica.
* **Indicadores Visuais:** Cores adaptativas baseadas no status do procedimento (Agendado, Em Andamento, Concluído, Cancelado).

## 🚀 Como Executar Localmente

### Pré-requisitos
* [JDK 17+](https://www.oracle.com/java/technologies/javase-downloads.html)
* [Maven](https://maven.apache.org/)
* [PHP 8+](https://windows.php.net/download) (com extensão `curl` habilitada no `php.ini`)
* [PostgreSQL](https://www.postgresql.org/)

### 1. Configurando o Banco de Dados
Crie um banco de dados no PostgreSQL chamado `Mapa_cirurgico`. Ao iniciar a aplicação Spring Boot, o Hibernate (`ddl-auto=update`) validará a estrutura das tabelas automaticamente.

### 2. Iniciando a API (Java)
```bash
cd backend-java
./mvnw spring-boot:run 
```
A API estará disponível em http://localhost:8080.

### 3. Iniciando o Painel (PHP)

```bash
cd frontend-php
php -S localhost:8000
```
Acesse o painel web através de http://localhost:8000.

📡 Endpoints da API
A documentação base dos recursos REST expostos pelo Spring Boot:

| Método | Rota | Descrição |
| :--- | :---: | ---: |
| GET | /api/agendamentos/mapa?data=YYYY-MM-DD | Retorna as cirurgias do dia selecionado |
| POST | /api/agendamentos | Agenda uma nova cirurgia (Valida choque de horários) |
| POST | /api/pacientes | Cadastra um novo paciente no sistema |
| GET | /api/salas/ativas | Lista todas as salas cirúrgicas disponíveis |

👨‍💻 Autor
Rodrigo Moura

LinkedIn: https://www.linkedin.com/in/rmouradev/

GitHub: https://github.com/rmouradev

Este projeto foi desenvolvido como uma prova de conceito de integração entre sistemas legados/rápidos (PHP) e ambientes corporativos robustos (Java/Spring).
