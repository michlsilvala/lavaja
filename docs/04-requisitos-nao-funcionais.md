# Requisitos Não Funcionais

| Nº    | Requisito                                                                               | Como testar                                                                   |
| ----- | --------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------- |
| RNF01 | As senhas são salvas apenas em hash (embaralhadas, sem como ler a original)             | Olhar o banco e não encontrar nenhuma senha legível                           |
| RNF02 | Dono e funcionário só acessam os dados do próprio lava-jato                             | Entrar com um dono e tentar alterar o lava-jato de outro: o sistema bloqueia  |
| RNF03 | O site é feito primeiro para o celular (mobile first) e se adapta a tablet e computador | Usar todas as telas em 360, 768 e 1280 px de largura, sem rolar para os lados |
| RNF04 | A lista de lava-jatos carrega em até 2 segundos                                         | Medir o tempo no navegador, simulando uma conexão 4G                          |
| RNF05 | Nome e telefone do morador só aparecem para o lava-jato que recebeu o pedido            | Abrir o site sem login e com outro dono: os dados não aparecem                |
