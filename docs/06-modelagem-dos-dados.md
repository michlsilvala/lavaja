# Modelagem dos Dados

## Minimundo

A cidade de Bodocó-PE tem vários lava-jatos, e os moradores nem sempre sabem quais existem, quanto cobram e se têm horário. Para resolver isso, será criado o sistema LavaJá.

De cada lava-jato, deseja-se guardar o nome, o endereço, a localização no mapa (latitude e longitude) e o WhatsApp, que é obrigatório.

Um lava-jato oferece um ou vários serviços, como lavagem simples e polimento. Cada serviço tem nome e preço e pertence a um único lava-jato, já que cada um define os seus preços.

O lava-jato pode ter várias fotos, exibidas em uma ordem definida pelo dono. De cada foto, guarda-se o caminho do arquivo e a ordem. Um lava-jato pode ainda não ter nenhuma foto.

Cada lava-jato informa pelo menos um horário de funcionamento, com dia da semana, hora de abertura e hora de fechamento. Um lava-jato que fecha para o almoço tem dois horários no mesmo dia.

O sistema é administrado por usuários, que têm nome, e-mail, senha e tipo: dono ou funcionário. O e-mail não pode se repetir. Cada usuário está ligado a no máximo um lava-jato, pois o dono cria a conta antes de cadastrar o seu. Um lava-jato tem um único dono e pode ter vários funcionários.

O morador não faz login. Para lavar o carro, ele faz um pedido a um lava-jato, informando nome, telefone, carro e horário desejado. Um lava-jato pode receber vários pedidos, mas cada pedido é feito a um único lava-jato.

Todo pedido começa como "pendente" e pode passar para "aceito", "recusado" ou "sem resposta". Quando um usuário aceita ou recusa, o sistema registra quem respondeu e quando. Um usuário pode responder a vários pedidos, mas cada pedido é respondido por no máximo um usuário.

## Tabelas

| Tabela                 | Campos                                                                                    | Requisitos       |
| ---------------------- | ----------------------------------------------------------------------------------------- | ---------------- |
| lava_jatos             | id, nome, endereco, latitude, longitude, whatsapp (obrigatório)                           | RF01, RF02, RF05 |
| users                  | id, nome, email, senha, tipo (dono ou funcionário), lava_jato_id                          | RF04, RF07       |
| servicos               | id, lava_jato_id, nome, preco                                                             | RF02             |
| fotos                  | id, lava_jato_id, caminho, ordem                                                          | RF02             |
| horarios_funcionamento | id, lava_jato_id, dia_semana, abre, fecha                                                 | RF02, RF03       |
| pedidos                | id, lava_jato_id, nome, telefone, carro, horario, situacao, respondido_por, respondido_em | RF03, RF06       |

## Como as tabelas se ligam

Um lava-jato tem vários serviços, fotos, horários de funcionamento, pedidos e usuários (1:N).

Um usuário responde a vários pedidos (1:N). O campo respondido_por fica vazio até alguém responder.

## Decisões

O morador não tem tabela, porque não faz login. Nome, telefone e carro ficam no próprio pedido.

Dono e funcionário ficam na mesma tabela, e o campo tipo diz quem é quem.

O lava_jato_id do dono começa vazio, porque ele cria a conta antes de cadastrar o lava-jato.

O WhatsApp do lava-jato é obrigatório, porque o botão "Avisar pelo WhatsApp" depende dele.

O horário do pedido guarda data e hora. O morador escolhe só a hora, e o sistema completa com o dia de hoje.

A situação do pedido pode ser: pendente, aceito, recusado ou sem resposta.

A foto fica em uma pasta, e o banco guarda só o caminho e a ordem.

Se o lava-jato fecha para o almoço, o mesmo dia tem duas linhas em horarios_funcionamento.

## Modelos e telas

Modelo conceitual (brModelo Web): [modelagem lavajá](https://app.brmodeloweb.com/conceptual/6b2e96bceba25dec81a5ce1c)

Modelo lógico (brModelo Web): [modelagem lavajá_convertido](https://app.brmodeloweb.com/logic/6b2e97f5eba25dec81a5ce24)

Telas (Figma): [LavaJa - Telas](https://www.figma.com/design/3dwJPYvVMz9PthaViz8qMW/LavaJa--Telas)
