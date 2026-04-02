<p align="center">
  <img src="https://img.shields.io/badge/Laravel-Sandbox-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel Sandbox">
  <img src="https://img.shields.io/badge/Testing-Pest/PHPUnit-777BB4?style=for-the-badge&logo=php" alt="Testing">
  <img src="https://img.shields.io/badge/Status-Experimental-orange?style=for-the-badge" alt="Status">
</p>

<h1 align="center">🧪 Projeto Teste & Laboratório Laravel</h1>

<p align="center">
  <strong>Ambiente de experimentação para validação de conceitos, novas bibliotecas e arquiteturas no ecossistema PHP/Laravel.</strong>
</p>

---

## 📝 Sobre o Projeto

Este repositório funciona como meu **Sandbox (caixa de areia)** pessoal. O objetivo principal aqui não é construir um produto final, mas sim realizar provas de conceito (PoC) de forma isolada e segura antes de levá-las para projetos de produção como o **MarioBET**.

### 🔬 O que eu testo aqui?

* **Novas Bibliotecas:** Instalação e configuração de pacotes via Composer para ver como se comportam.
* **Refatoração:** Testes de padrões de projeto (Design Patterns) como *Service Layers* ou *Repositories*.
* **Integrações de API:** Testes rápidos de chamadas via Guzzle ou Laravel Http Client.
* **Testes Automatizados:** Implementação de testes unitários e de integração utilizando **Pest** ou **PHPUnit**.

---

## 🏗️ Estrutura de Testes

Para garantir que as funcionalidades testadas funcionem como esperado, utilizo a seguinte estrutura de validação:

```bash
# Executar todos os testes do projeto
php artisan test
