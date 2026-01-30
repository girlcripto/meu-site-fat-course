# Backlog do Projeto: Padaria do Bairro

Este documento rastreia as tarefas de desenvolvimento, bugs e melhorias para o site da Padaria do Bairro.

---

## 🚀 Em Andamento

*(Nenhuma tarefa em andamento no momento)*

---

## backlog (Tarefas a Fazer)

### 1. Estilização Geral (CSS)
*   **Descrição:** Aplicar estilos visuais para dar vida ao design do site.
*   **Tarefas:**
    *   [ ] Estilizar o novo logo tipográfico (ícone e fonte).
    *   [ ] Criar um padrão visual para os botões de ação (CTA).
    *   [ ] Estilizar o rodapé (`<footer>`).
    *   [ ] Revisão geral do design (cores, espaçamento, etc.).

### 2. Finalizar Ícones (Favicon)
*   **Descrição:** Criar as versões rasterizadas do ícone do site para garantir compatibilidade com todos os dispositivos, especialmente Apple e navegadores mais antigos.
*   **Arquivos Necessários:**
    *   `[PENDENTE]` `apple-touch-icon.png`, `android-chrome-192x192.png`, `android-chrome-512x512.png`
    *   `[PENDENTE]` `favicon.ico` (versões 32x32 e 16x16)

### 3. Mídias Ausentes
*   **Descrição:** O projeto precisa de assets visuais essenciais para se tornar mais atraente.
*   **Arquivos Necessários:**
    *   `[PENDENTE]` `src/assets/images/fachada.webp`
    *   `[PENDENTE]` `src/assets/images/ambiente.webp`

### 4. Elaborar Conteúdo Jurídico (Termos e Privacidade)
*   **Descrição:** Redigir o texto completo e juridicamente adequado para a página de Termos de Serviço e Política de Privacidade.
*   **Ações:**
    *   [ ] Detalhar o uso de dados coletados pelos formulários.
    *   [ ] Esclarecer as responsabilidades do usuário e da padaria.

### 5. Implementar Web Components
*   **Descrição:** Refatorar elementos repetidos para se tornarem componentes reutilizáveis.
*   **Componentes a Criar:**
    *   `<header-padaria></header-padaria>`
    *   `<footer-padaria></footer-padaria>`

---

## ✅ Concluído

### 1. Backend dos Formulários (PHP)
*   **Descrição:** Criação dos scripts PHP para processar os dados dos formulários de contato e pedidos, com validação no servidor e simulação de envio de e-mail.
*   **Itens Concluídos:**
    *   [x] Criado `processar_contato.php` com sanitização e validação de dados.
    *   [x] Criado `processar_pedido.php` com sanitização e validação de dados.
    *   [x] Implementada lógica de redirecionamento para feedback do usuário.
    *   [x] Criadas as páginas de feedback `sucesso.html` e `erro.html`.

### 2. Validação e Acessibilidade de Formulários
*   **Descrição:** Melhoria da robustez, segurança e conformidade dos formulários de contato e pedidos.
*   **Itens Concluídos:**
    *   [x] Adicionados atributos de validação (`minlength`, `maxlength`, `pattern`) em todos os campos.
    *   [x] Implementado script (`main.js`) para bloquear datas passadas em formulários de pedido.
    *   [x] Adicionado campo `required` de consentimento de privacidade com link para a página de termos.
    *   [x] Criada página placeholder `termos-de-servico.html`.

### 3. Otimização de Metadados e Estrutura
*   **Descrição:** Revisão completa e implementação de metadados para SEO e redes sociais, e criação de páginas de formulário.
*   **Itens Concluídos:**
    *   [x] Adicionadas meta tags (`description`, `keywords`, Open Graph, Twitter Cards) a todas as páginas.
    *   [x] Criado o arquivo `pedidos.html` com formulário de encomenda.
    *   [x] Reestruturado o `contato-geral.html` para usar CSS externo e seguir o padrão do site.
    *   [x] Criado `favicon.svg` e `site.webmanifest`.

### 4. Refatoração da Estrutura Inicial
*   **Descrição:** Reorganização do HTML para melhor manutenibilidade.
*   **Itens Concluídos:**
    *   [x] Seção "Fale Conosco" criada no `index.html`.
    *   [x] Estrutura de pastas `src/assets/images` criada.

### 5. Implementação do Logo Tipográfico
*   **Descrição:** Substituição do logo provisório por uma solução com Google Fonts e Material Symbols.
*   **Itens Concluídos:**
    *   [x] Adicionado Google Font "Cormorant Garamond".
    *   [x] Adicionada biblioteca Material Symbols.
    *   [x] Ícone `bakery_dining` inserido no cabeçalho.
