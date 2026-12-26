# Histórias do Usuário

As tarefas e as horas de cada história ficam no [quadro do Trello](https://trello.com/b/ycA53jjs).

## H1: Ver a lista de lava-jatos (RF01)

**História:** Como morador, quero ver os lava-jatos da cidade sem fazer login, para escolher onde lavar o carro.

**Critérios de aceite:**

- Dado que há lava-jatos cadastrados, quando o morador abre o site sem login, então vê a lista com nome, foto e endereço.

## H2: Ver os detalhes do lava-jato (RF02)

**História:** Como morador, quero ver os detalhes de um lava-jato, para saber se ele me atende.

**Critérios de aceite:**

- Dado que o morador está na lista, quando toca em um lava-jato, então vê endereço, localização, fotos, contato, serviços com preço e horário de funcionamento.

## H3: Pedir um horário (RF03)

**História:** Como morador, quero pedir um horário em um lava-jato, para não perder a viagem.

**Critérios de aceite:**

- Dado que o morador está na página de um lava-jato, quando preenche nome, telefone, carro e horário e envia, então o pedido é salvo como “pendente” e ele vê a tela “Pedido enviado”, com o texto “Falta avisar o lava-jato pelo WhatsApp”.
- Dado que o pedido foi enviado, quando o morador toca em “Avisar pelo WhatsApp”, então o WhatsApp do lava-jato abre com a mensagem pronta, a tela mostra “Aguardando o lava-jato aceitar” e o botão vira “Avisar de novo”.
- Dado que o horário já passou, tem menos de 1 hora de antecedência ou está fora do funcionamento, quando o morador envia, então o sistema não aceita e explica o motivo.

## H4: Criar conta e entrar (RF04)

**História:** Como dono, quero criar minha conta e fazer login, para administrar meu lava-jato com segurança.

**Critérios de aceite:**

- Dado que o dono tem conta, quando entra com e-mail e senha corretos, então acessa o painel; com dados errados, vê uma mensagem de erro.

## H5: Cadastrar e editar o lava-jato (RF05)

**História:** Como dono, quero cadastrar e editar meu lava-jato, para aparecer no site com os dados certos.

**Critérios de aceite:**

- Dado que o dono está logado, quando salva os dados do lava-jato, então eles aparecem no site na hora; se tentar editar o de outro dono, o sistema bloqueia.
- Dado que o dono não informou o WhatsApp, quando tenta salvar, então o sistema não salva e avisa que o campo é obrigatório.

## H6: Responder aos pedidos (RF06)

**História:** Como dono ou funcionário, quero ver os pedidos e aceitar ou recusar, para organizar os horários do dia.

**Critérios de aceite:**

- Dado que há um pedido pendente, quando o dono ou o funcionário aceita ou recusa, então a situação muda e o WhatsApp abre com a mensagem pronta para o morador.
- Dado que há um pedido pendente, quando o horário chega e ninguém respondeu, então ele vira “sem resposta” e não pode mais ser aceito.

## H7: Cadastrar e remover funcionários (RF07)

**História:** Como dono, quero cadastrar e remover meus funcionários, para que eles respondam aos pedidos quando eu estiver ocupado.

**Critérios de aceite:**

- Dado que o dono cadastrou um funcionário, quando ele entra no sistema, então vê os pedidos, mas não consegue editar o lava-jato nem cadastrar outros funcionários. Quando o dono remove o funcionário, ele perde o acesso.
