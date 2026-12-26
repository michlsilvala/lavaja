# 02 - Definir como funciona o pedido de horário

Descrição

*Problema: o dono pode não querer mostrar "lotado" nem ficar atualizando o site o dia todo.*

*Decisão: o morador pede um horário, e o lava-jato aceita ou recusa.*

## Decidir como funciona o pedido de horário

O morador escolhe o lava-jato e pede um horário, sem login, informando nome, telefone, carro e horário.

O dono ou o funcionário vê o pedido, aceita ou recusa e responde ao morador pelo WhatsApp.

## Escrever a regra

Todo pedido começa como "pendente". O horário só está garantido depois que o lava-jato aceita.

Somente o dono e o funcionário daquele lava-jato podem aceitar ou recusar o pedido.

Se o horário não servir, o lava-jato recusa e pode combinar outro pelo WhatsApp.

O pedido vale somente para o mesmo dia.

O morador só pode escolher um horário com pelo menos 1 hora de antecedência e dentro do funcionamento do lava-jato.

Depois de enviar o pedido, o morador pode tocar em "Avisar pelo WhatsApp", que abre o WhatsApp do lava-jato com a mensagem pronta. Depois do toque, a tela mostra "Aguardando o lava-jato aceitar", e o botão vira "Avisar de novo".

O sistema avisa o morador: se não responderem em 30 minutos, ligue ou escolha outro lava-jato.

Se o horário chegar e ninguém responder, o pedido vira "sem resposta" e não vale.
