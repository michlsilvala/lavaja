# Telas

Rascunhos feitos no Figma para celular, com 360 px de largura. Nomes, preços e telefones são exemplos.

## Tela 1: Lista de lava-jatos (H1)

![Tela 1](telas/tela-1-lista.png)

- **Topo:** logo LavaJá, etiqueta "Bodocó-PE", título "Escolha um lava-jato" e o texto "Peça seu horário para hoje direto pelo celular, sem login."
- **Lista:** um cartão por lava-jato, com foto, nome, endereço e uma seta.
- **Ação:** tocar em um cartão abre a Tela 2.

## Tela 2: Detalhes do lava-jato (H2)

![Tela 2](telas/tela-2-detalhes.png)

- **Topo:** botão de voltar e o título "Detalhes".
- **Fotos:** uma por vez, com setas para passar e bolinhas que mostram a posição.
- **Dados:** nome, endereço e o link "Ver no mapa".
- **Funcionamento:** dias e horas, como "Seg a Sáb, 08h–18h", com a etiqueta "Aberto hoje".
- **Telefone / WhatsApp:** o número e a ação "Ligar".
- **Serviços e preços:** nome, descrição curta e preço de cada serviço.
- **Ação:** o botão "Pedir horário", no rodapé, abre a Tela 3.

> A decidir: a tela mostra uma descrição em cada serviço, mas a tabela `servicos` não tem esse campo.

## Tela 3: Pedir horário (H3)

![Tela 3](telas/tela-3-pedir-horario.png)

- **Topo:** botão de voltar, título "Pedir horário" e o nome do lava-jato.
- **Campos:** Nome, WhatsApp (campo `telefone` da tabela `pedidos`), Carro e Horário (uma lista, como "Hoje às 15:00").
- **Aviso:** "O pedido é para hoje e só vale depois que o lava-jato aceitar. A resposta chega pelo WhatsApp."
- **Ação:** o botão "Enviar pedido" salva o pedido e abre a Tela 4.

## Tela 4: Pedido enviado (H3)

![Tela 4](telas/tela-4-pedido-enviado.png)

- **Confirmação:** "Pedido enviado!", com o nome do lava-jato e o horário.
- **Situação:** "Falta avisar o lava-jato pelo WhatsApp".
- **Botão "Avisar pelo WhatsApp":** abre o WhatsApp do lava-jato com a mensagem pronta.
- **Aviso:** "Se não responderem em 30 minutos, ligue para (87) 99912-3456 ou escolha outro lava-jato."
- **Botão "Voltar para a lista":** abre a Tela 1.

**Depois do toque em "Avisar pelo WhatsApp"** (não aparece no desenho): o texto vira "Aguardando o lava-jato aceitar" e o botão vira "Avisar de novo".
