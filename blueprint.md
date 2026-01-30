# Blueprint: Padaria do Bairro

## Visão Geral do Projeto

Este projeto é um site institucional para a "Padaria do Bairro". O objetivo é apresentar a história, produtos e informações de contato da padaria de forma moderna e atraente. O site é construído com HTML, CSS e JavaScript puros, focando em tecnologias web da Baseline para garantir performance, manutenibilidade e um design responsivo de alta qualidade.

---

## Arquitetura e Recursos Implementados

*   **Estrutura do Projeto:**
    *   `index.html`: A página principal.
    *   `pedidos.html`: Página para formulário de encomendas.
    *   `contato-geral.html`: Página para contato geral.
    *   `termos-de-servico.html`: Página para os termos de serviço.
    *   `sucesso.html` e `erro.html`: Páginas de feedback para os formulários.
    *   `style.css`: Folha de estilos principal.
    *   `main.js`: Scripts para interatividade.
    *   `imagens/`: Pasta dedicada para os recursos visuais do site.

*   **Design e UI:**
    *   **Logo Tipográfico:** O cabeçalho usa a fonte Google Fonts (Cormorant Garamond) e um ícone da Material Symbols para um logo leve e escalável.
    *   **Seção de Produtos:** Cards com imagens e descrições para destacar os principais itens.
    *   **Seção de Depoimentos:** Cards para exibir provas sociais e aumentar a confiança.
    *   **Seção de FAQ Interativa:** Uma seção de Perguntas Frequentes que revela as respostas com `hover`, melhorando a experiência do usuário.
    *   **Sistema de Botões:** Implementado um sistema de botões modular e semântico.
    *   **Rodapé Consistente:** Um rodapé informativo e consistente em todas as páginas, com links de navegação e ícones de redes sociais (Font Awesome).

*   **Documentação:**
    *   `blueprint.md` (este arquivo): Fonte da verdade para a arquitetura e o planejamento.

---

## Plano para a Próxima Etapa: Carrossel de Delícias

**Objetivo:** Criar uma galeria de imagens visualmente impactante e interativa para destacar os ambientes e produtos especiais da padaria, adicionando dinamismo à página principal.

**Passos:**

1.  **Verificação dos Arquivos:**
    *   Confirmar que as quatro imagens (`carousel-1.webp` a `carousel-4.webp`) foram adicionadas à pasta `imagens/`.

2.  **Construção do Componente Carrossel (HTML):**
    *   Adicionar uma nova seção na `index.html` (logo após a seção "Nossos Produtos", onde já existe um comentário marcador).
    *   Estruturar o HTML com um container principal, um "slider" que conterá as imagens e os botões de navegação (anterior/próximo).

3.  **Estilização do Carrossel (CSS):**
    *   Criar os estilos para o carrossel, garantindo que ele seja responsivo.
    *   Ocultar o excesso de imagens (overflow) e posicionar os botões de navegação de forma intuitiva.
    *   Adicionar transições suaves para a troca de slides, criando um efeito de deslize.

4.  **Implementação da Interatividade (JavaScript):**
    *   Adicionar a lógica no `main.js` para controlar a funcionalidade do carrossel.
    *   Programar os botões "anterior" e "próximo" para moverem o slider e exibirem a imagem correspondente.
