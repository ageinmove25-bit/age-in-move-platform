// Ficha de atividade "Equilíbrio Depois do AVC" — treino de equilíbrio e transferência de peso para o
// lado afetado, com base na revisão de van Duijnhoven et al. (Stroke, 2016). Só com fisioterapeuta.
// A perna afetada está desenhada a cor (verde-água), como na publicação de referência.

const K = '#1F2937', G = '#9CA3AF', P = '#14B8A6';
const SET = '<defs><marker id="ea" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="4" markerHeight="4" orient="auto"><path d="M0,0 L10,5 L0,10 z" fill="#1F2937"/></marker></defs>';
const s = i => `<svg viewBox="0 0 200 200" width="100%" height="100%">${SET}${i}</svg>`;
const L = (d, w = 8, c = K) => `<path d="${d}" fill="none" stroke="${c}" stroke-width="${w}" stroke-linecap="round" stroke-linejoin="round"/>`;
const A = d => `<path d="${d}" fill="none" stroke="${K}" stroke-width="5" stroke-linecap="round" marker-end="url(#ea)"/>`;
const H = (x, y, r = 12) => `<circle cx="${x}" cy="${y}" r="${r}" fill="${K}"/>`;
const CHAO = '<line x1="8" y1="188" x2="192" y2="188" stroke="#D1D5DB" stroke-width="4"/>';
// Pessoa de frente: perna esquerda do desenho = lado são; perna direita do desenho = lado afetado (cor)
const FRENTE = (x = 100, pe = 'M116,186', extra = '') => `${L(`M${x},118 L${x},62`)}${H(x, 44)}${L(`M${x},118 L${x - 14},186 M${x - 24},186 L${x - 12},186`)}${L(`M${x},118 L${x + 14},186 M${x + 12},186 L${x + 24},186`, 9, P)}${extra}`;

// 1. Parede ao lado (lado são encostado à parede)
const PAREDE_LADO = s(`<rect x="0" y="0" width="58" height="188" fill="#F3F4F6"/>${CHAO}${FRENTE(100)}${L('M100,72 L70,106')}${L('M100,72 L130,106')}${A('M140,150 L170,150')}`);
// 2. Costas na parede
const PAREDE_TRAS = s(`<rect x="130" y="0" width="70" height="188" fill="#F3F4F6"/>${CHAO}${L('M118,118 L120,62')}${H(120, 44)}${L('M118,118 L112,186 M100,186 L114,186', 9, P)}${L('M120,72 L104,108')}`);
// 3. Balança debaixo do pé afetado, bloco da mesma altura debaixo do outro
const BALANCA = s(`${CHAO}<rect x="56" y="170" width="40" height="18" rx="3" fill="#E5E7EB" stroke="${G}" stroke-width="3"/><rect x="104" y="166" width="46" height="22" rx="4" fill="#fff" stroke="${K}" stroke-width="3"/>
  <rect x="114" y="171" width="26" height="9" rx="2" fill="${P}"/>${L('M100,104 L100,48')}${H(100, 30)}${L('M100,104 L80,170', 8)}${L('M100,104 L122,166', 9, P)}${L('M100,58 L74,92')}${L('M100,58 L126,92')}`);
// 4. Alcançar para o lado afetado (bola suspensa / alvo), fisioterapeuta atrás
const ALCANCE = s(`${CHAO}<line x1="170" y1="6" x2="170" y2="66" stroke="${G}" stroke-width="2"/><circle cx="170" cy="72" r="9" fill="${P}"/>
  <g opacity=".35">${L('M60,118 L60,62')}${H(60, 44)}${L('M60,118 L52,186 M60,118 L70,186')}</g>
  ${L('M108,118 L112,62')}${H(114, 44)}${L('M112,72 L162,74')}${L('M108,118 L94,186 M84,186 L96,186')}${L('M108,118 L124,186 M122,186 L134,186', 9, P)}`);
// 5. Passos: o pé são vai ao alvo / bloco / copo, enquanto a perna afetada aguenta o peso
const PASSOS = s(`${CHAO}<ellipse cx="44" cy="186" rx="22" ry="6" fill="none" stroke="${P}" stroke-width="4"/>
  <rect x="70" y="164" width="30" height="24" rx="3" fill="#E5E7EB" stroke="${G}" stroke-width="3"/><path d="M144,164 L149,148 L163,148 L168,164 Z" fill="${P}"/><rect x="134" y="164" width="46" height="24" rx="3" fill="#E5E7EB" stroke="${G}" stroke-width="3"/>
  ${T(44, 160, 'chão')}${T(85, 156, 'bloco')}
  ${L('M120,96 L118,40')}${H(118, 24, 11)}${L('M118,50 L98,80')}${L('M118,50 L138,80')}${L('M120,96 L112,186 M104,186 L116,186', 9, P)}${L('M120,96 L146,118 L156,144')}`);
function T(x, y, t) { return `<text x="${x}" y="${y}" text-anchor="middle" font-family="Nunito, sans-serif" font-weight="800" font-size="15" fill="${K}">${t}</text>`; }

// Cartão de progressão
const PROG_BASE = s(`${CHAO}${L('M60,118 L60,62')}${H(60, 44)}${L('M60,118 L40,186 M60,118 L80,186', 7)}${L('M140,118 L140,62')}${H(140, 44)}${L('M140,118 L134,186 M140,118 L146,186', 7)}${A('M88,100 L112,100')}`);
const PROG_ALC = s(`${CHAO}<circle cx="60" cy="80" r="9" fill="${P}" opacity=".5"/><circle cx="176" cy="70" r="9" fill="${P}"/>${L('M100,118 L102,62')}${H(102, 44)}${L('M102,72 L166,70')}${L('M100,118 L90,186 M100,118 L112,186')}${A('M120,100 L170,100')}`);
const PROG_ALT = s(`${CHAO}<rect x="30" y="172" width="40" height="16" fill="#E5E7EB" stroke="${G}" stroke-width="3"/><rect x="120" y="148" width="40" height="40" fill="#E5E7EB" stroke="${G}" stroke-width="3"/>${A('M84,166 L108,150')}`);
const PROG_PREC = s(`${CHAO}<circle cx="56" cy="160" r="30" fill="none" stroke="${P}" stroke-width="5"/><circle cx="146" cy="168" r="10" fill="none" stroke="${P}" stroke-width="5"/>${A('M94,160 L126,160')}`);

module.exports = {
  slug: 'equilibrio-apos-avc',
  titulo: 'Equilíbrio Depois do AVC',
  subtitulo: 'Pôr peso na perna afetada — da parede aos passos',
  kicker: 'Ficha de atividade · reabilitação após AVC · só com fisioterapeuta',
  origem: 'Baseada em publicação de referência (van Duijnhoven et al., 2016) + adaptação Age in Move',
  cor: '#0F766E', corClara: '#CCFBF1', corEscura: '#134E4A',
  paraQue: 'Depois de um AVC, a pessoa tende a pôr o peso só na perna boa. Uma revisão de 43 estudos (AVC há 6 meses ou mais) mostrou que o treino de equilíbrio com transferência de peso e passos é o que mais melhora o equilíbrio. Estes exercícios ensinam a perna afetada a aguentar o peso: primeiro com a parede, depois a alcançar e a dar passos.',
  duracao: '15 a 25 min', grupo: 'Individual, com fisioterapeuta', custo: '0 a 20 €',
  paraGrupos: {
    fisico: 'Pessoas após AVC que se mantêm de pé com ou sem apoio (habitualmente Grupo 1 ou 2). Exercícios 1 a 3 com supervisão próxima; 4 e 5 só quando a pessoa aguenta peso na perna afetada.',
    cognitivo: 'Grupos A e B (perceber "peso na perna afetada"). Grupo C: só o exercício 1, guiado.',
    ebook: 'Física — atividade terapêutica individual. Faz parte do volume "Parkinson e AVC".'
  },
  materiais: [
    'Uma parede livre e uma cadeira firme por perto',
    'Uma balança de casa e um livro ou bloco da mesma altura (exercício 3)',
    'Uma bola leve pendurada num fio, ou alvos de cores colados na parede (exercício 4)',
    'Um alvo no chão (fita-cola), um bloco baixo e um copo de plástico (exercício 5)'
  ],
  preparar: [
    'Confirmar com o fisioterapeuta qual é o lado afetado e o nível.',
    'O terapeuta fica sempre do lado afetado, com uma mão pronta junto à cintura.',
    'Calçado fechado (e a ortótese, se usar). Chão seco, sem tapetes.'
  ],
  passos: [
    { faz: '1–2 · Parede: de lado (lado são na parede) e depois de costas, levar o peso à perna afetada.', diz: 'Ponha o peso nesta perna… sem bloquear o joelho.' },
    { faz: '3 · Balança: pé afetado na balança, o outro no bloco. Tentar subir o número.', diz: 'Veja a balança: consegue pôr mais peso deste lado?' },
    { faz: '4 · Alcançar para o lado afetado: tocar na bola ou no alvo.', diz: 'Estique-se para este lado e toque na bola.' },
    { faz: '5 · Passos: a perna afetada aguenta, o pé são vai ao alvo, ao bloco, ao copo.', diz: 'Esta perna segura… o outro pé toca no copo, de leve.' }
  ],
  niveis: {
    n1: 'Só os exercícios 1 e 2, com uma mão na parede ou na cadeira. Pés afastados. 5 a 8 transferências de peso, devagar.',
    n2: 'Exercícios 1 a 4, sem as mãos se possível. Alcances perto e para a frente. Passos só ao alvo no chão.',
    n3: 'Os 5 exercícios sem apoio das mãos. Pés mais juntos, alcances mais longe e em várias direções, bloco mais alto e copo (toque leve, sem pôr peso).'
  },
  atencao: 'Só com indicação e acompanhamento do fisioterapeuta. "Sem apoio das mãos" é o objetivo, não o ponto de partida: o terapeuta está sempre ao lado. Não bloquear o joelho da perna afetada. O copo de plástico é só para tocar — nunca para apoiar o peso. Parar se houver dor, cansaço ou desequilíbrio.',
  seCorrerMal: 'Se a pessoa não aguenta peso na perna afetada, volte à parede e afaste os pés. Se o joelho bloqueia ou dói, reduza a amplitude. Registe o número da balança: mostra a evolução.',
  variantes: [
    'Registar o peso na balança em cada sessão e mostrar a evolução à pessoa.',
    'Alvos de cores ditas pelo terapeuta (atenção).',
    'Passos ao ritmo de uma contagem em voz alta.',
    'Treino de marcha com marcas no chão, depois dos passos.'
  ],
  registo: true,
  cartoesPassos: {
    titulo: 'OS 5 EXERCÍCIOS', sub: 'A perna a cor é o lado afetado · terapeuta do lado afetado',
    itens: [
      { svg: PAREDE_LADO, nome: '1 · Parede ao lado', desc: 'Lado são encostado à parede; passar o peso para a perna afetada', tempo: '8 a 10 vezes' },
      { svg: PAREDE_TRAS, nome: '2 · Costas na parede', desc: 'Pés perto da parede; aguentar o corpo direito sem bloquear o joelho', tempo: '5 × 10 seg' },
      { svg: BALANCA, nome: '3 · A balança ajuda', desc: 'Pé afetado na balança, o outro num bloco da mesma altura', tempo: '5 × 10 seg' },
      { svg: ALCANCE, nome: '4 · Alcançar para o lado afetado', desc: 'Tocar na bola ou no alvo, levando o peso para o lado afetado', tempo: '8 a 10 toques' },
      { svg: PASSOS, nome: '5 · Passos: chão, bloco, copo', desc: 'A perna afetada aguenta; o pé são toca no alvo, no bloco, no copo', tempo: '6 a 8 de cada' }
    ],
    lembrar: ['Só com fisioterapeuta', 'Peso na perna afetada', 'Sem apoio das mãos — quando possível']
  },
  cartoes: [
    { titulo: 'COMO PROGREDIR', sub: 'Mude uma coisa de cada vez, conforme o controlo',
      itens: [
        { nome: 'Pés mais juntos', svg: PROG_BASE },
        { nome: 'Alcances mais longe', svg: PROG_ALC },
        { nome: 'Bloco mais alto', svg: PROG_ALT },
        { nome: 'Alvo mais pequeno', svg: PROG_PREC },
        { nome: 'Menos apoio das mãos', svg: s(`${CHAO}${L('M100,118 L100,62')}${H(100, 44)}${L('M100,118 L88,186 M100,118 L112,186')}${L('M100,72 L72,108')}${L('M100,72 L128,108')}<path d="M30,60 L60,90 M60,60 L30,90" stroke="#DC2626" stroke-width="7" stroke-linecap="round"/>`) },
        { nome: 'Fonte', svg: s(`<text x="100" y="80" text-anchor="middle" font-family="Nunito, sans-serif" font-weight="800" font-size="15" fill="${K}">van Duijnhoven et al.</text><text x="100" y="104" text-anchor="middle" font-family="Nunito, sans-serif" font-size="14" fill="${K}">Stroke 2016;</text><text x="100" y="124" text-anchor="middle" font-family="Nunito, sans-serif" font-size="14" fill="${K}">47:2603–2610</text>`) }
      ] }
  ]
};
