/*
 * BANCO DE QUESTÕES — QUIZ LINUX
 * Desenvolvimento Web 1 — Trabalho Prático
 *
 * Este arquivo é FORNECIDO pelo professor. Copie-o para a pasta js/ do seu
 * projeto e carregue-o ANTES do seu script do quiz:
 *
 *     <script src="js/questoes.js"></script>
 *     <script src="js/quiz.js"></script>
 *
 * Estrutura de cada questão (objeto):
 *     id            número único da questão
 *     categoria     assunto da questão (texto)
 *     enunciado     pergunta a ser exibida (texto)
 *     alternativas  array com 4 textos
 *     correta       ÍNDICE (0 a 3) da alternativa correta dentro do array
 *     explicacao    texto a ser exibido depois que a pessoa responder
 *
 * Não altere a estrutura nem o conteúdo das questões existentes.
 * Você pode acrescentar novas questões ao final, seguindo o mesmo formato.
 */

const QUESTOES = [
    {
        id: 1,
        categoria: "Conceitos",
        enunciado: "Quem iniciou o desenvolvimento do kernel Linux, em 1991?",
        alternativas: [
            "Richard Stallman",
            "Linus Torvalds",
            "Dennis Ritchie",
            "Bill Gates"
        ],
        correta: 1,
        explicacao: "Linus Torvalds, então estudante na Finlândia, publicou a primeira versão do kernel Linux em 1991."
    },
    {
        id: 2,
        categoria: "Conceitos",
        enunciado: "O que é o kernel de um sistema operacional?",
        alternativas: [
            "O núcleo do sistema, que gerencia hardware, memória e processos",
            "O programa usado para navegar na internet",
            "A interface gráfica com janelas e ícones",
            "O editor de textos padrão do sistema"
        ],
        correta: 0,
        explicacao: "O kernel é o núcleo do sistema operacional: faz a ponte entre os programas e o hardware."
    },
    {
        id: 3,
        categoria: "Conceitos",
        enunciado: "Qual das opções a seguir NÃO é uma distribuição Linux?",
        alternativas: [
            "Ubuntu",
            "Debian",
            "Fedora",
            "Windows Server"
        ],
        correta: 3,
        explicacao: "Ubuntu, Debian e Fedora são distribuições Linux. O Windows Server é um sistema operacional da Microsoft."
    },
    {
        id: 4,
        categoria: "Conceitos",
        enunciado: "Como é chamado o usuário administrador, com acesso total ao sistema, no Linux?",
        alternativas: [
            "admin",
            "master",
            "root",
            "system"
        ],
        correta: 2,
        explicacao: "O superusuário do Linux se chama root e pode executar qualquer operação no sistema."
    },
    {
        id: 5,
        categoria: "Navegação",
        enunciado: "Qual comando lista o conteúdo de um diretório?",
        alternativas: [
            "cd",
            "pwd",
            "ls",
            "cat"
        ],
        correta: 2,
        explicacao: "O comando ls (list) lista arquivos e pastas. Com ls -l a listagem traz permissões, dono, tamanho e data."
    },
    {
        id: 6,
        categoria: "Navegação",
        enunciado: "Qual comando exibe o caminho completo do diretório em que você está?",
        alternativas: [
            "pwd",
            "whoami",
            "ls",
            "path"
        ],
        correta: 0,
        explicacao: "pwd significa print working directory: imprime o diretório de trabalho atual."
    },
    {
        id: 7,
        categoria: "Navegação",
        enunciado: "Estando em /home/ana/projetos, para qual diretório o comando cd .. leva você?",
        alternativas: [
            "/",
            "/home",
            "/home/ana/projetos",
            "/home/ana"
        ],
        correta: 3,
        explicacao: "Os dois pontos (..) representam o diretório pai. O pai de /home/ana/projetos é /home/ana."
    },
    {
        id: 8,
        categoria: "Navegação",
        enunciado: "No terminal, o símbolo ~ (til) é um atalho para qual diretório?",
        alternativas: [
            "O diretório raiz do sistema",
            "O diretório pessoal (home) do usuário atual",
            "O diretório de arquivos temporários",
            "O diretório anterior ao atual"
        ],
        correta: 1,
        explicacao: "O til (~) representa a pasta pessoal do usuário, por exemplo /home/ana."
    },
    {
        id: 9,
        categoria: "Arquivos e diretórios",
        enunciado: "Qual comando cria um novo diretório?",
        alternativas: [
            "touch",
            "newdir",
            "mkdir",
            "rmdir"
        ],
        correta: 2,
        explicacao: "mkdir (make directory) cria diretórios. Já o touch cria um arquivo vazio e o rmdir remove um diretório vazio."
    },
    {
        id: 10,
        categoria: "Arquivos e diretórios",
        enunciado: "Qual comando é usado tanto para mover quanto para renomear arquivos?",
        alternativas: [
            "cp",
            "mv",
            "rn",
            "rm"
        ],
        correta: 1,
        explicacao: "mv (move) move arquivos. Renomear é mover para o mesmo diretório com outro nome: mv antigo.txt novo.txt."
    },
    {
        id: 11,
        categoria: "Arquivos e diretórios",
        enunciado: "O que faz o comando rm -r fotos?",
        alternativas: [
            "Renomeia o diretório fotos",
            "Lista o conteúdo do diretório fotos em ordem reversa",
            "Remove o diretório fotos e todo o seu conteúdo",
            "Restaura o diretório fotos a partir da lixeira"
        ],
        correta: 2,
        explicacao: "rm remove arquivos; a opção -r (recursivo) remove o diretório com tudo o que há dentro. No terminal não existe lixeira!"
    },
    {
        id: 12,
        categoria: "Arquivos e diretórios",
        enunciado: "Qual comando exibe no terminal o conteúdo de um arquivo de texto?",
        alternativas: [
            "cat",
            "ls",
            "echo",
            "open"
        ],
        correta: 0,
        explicacao: "cat (concatenate) imprime o conteúdo de um ou mais arquivos na saída do terminal."
    },
    {
        id: 13,
        categoria: "Arquivos e diretórios",
        enunciado: "Na estrutura de diretórios do Linux, onde ficam, em geral, os arquivos de configuração do sistema?",
        alternativas: [
            "/home",
            "/tmp",
            "/bin",
            "/etc"
        ],
        correta: 3,
        explicacao: "O diretório /etc guarda os arquivos de configuração do sistema e dos serviços instalados."
    },
    {
        id: 14,
        categoria: "Permissões",
        enunciado: "Qual comando altera as permissões de leitura, escrita e execução de um arquivo?",
        alternativas: [
            "chown",
            "chmod",
            "perm",
            "sudo"
        ],
        correta: 1,
        explicacao: "chmod (change mode) altera as permissões. Já o chown altera o dono do arquivo."
    },
    {
        id: 15,
        categoria: "Permissões",
        enunciado: "Depois de executar chmod 755 script.sh, quais são as permissões do arquivo?",
        alternativas: [
            "Dono: leitura, escrita e execução; grupo e outros: leitura e execução",
            "Todos os usuários: leitura, escrita e execução",
            "Dono: leitura e escrita; grupo e outros: somente leitura",
            "Somente o dono pode ler; ninguém pode executar"
        ],
        correta: 0,
        explicacao: "Cada dígito soma leitura (4), escrita (2) e execução (1). 7 = rwx para o dono; 5 = r-x para grupo e outros."
    },
    {
        id: 16,
        categoria: "Permissões",
        enunciado: "Em uma listagem ls -l aparece: -rw-r--r-- notas.txt. O que os membros do grupo do arquivo podem fazer?",
        alternativas: [
            "Ler e escrever",
            "Ler, escrever e executar",
            "Apenas ler",
            "Nada"
        ],
        correta: 2,
        explicacao: "Depois do primeiro caractere (tipo), vêm três blocos: dono (rw-), grupo (r--) e outros (r--). O grupo só tem leitura."
    },
    {
        id: 17,
        categoria: "Permissões",
        enunciado: "Para que serve o comando sudo?",
        alternativas: [
            "Desligar o computador",
            "Trocar a senha do usuário atual",
            "Atualizar o sistema automaticamente",
            "Executar um comando com privilégios de administrador"
        ],
        correta: 3,
        explicacao: "sudo executa um comando com os privilégios de outro usuário — por padrão, o root."
    },
    {
        id: 18,
        categoria: "Processos e utilitários",
        enunciado: "Qual comando procura um texto dentro de arquivos?",
        alternativas: [
            "grep",
            "find",
            "ls",
            "locate"
        ],
        correta: 0,
        explicacao: "grep busca linhas que contêm um texto ou padrão. Já find e locate procuram arquivos pelo nome ou por atributos."
    },
    {
        id: 19,
        categoria: "Processos e utilitários",
        enunciado: "Qual comando encerra um processo a partir do seu número de identificação (PID)?",
        alternativas: [
            "stop",
            "kill",
            "exit",
            "ps"
        ],
        correta: 1,
        explicacao: "kill envia um sinal de encerramento ao processo indicado pelo PID. O ps apenas lista os processos."
    },
    {
        id: 20,
        categoria: "Processos e utilitários",
        enunciado: "Qual comando abre o manual de ajuda de outro comando, como em: ___ ls?",
        alternativas: [
            "info-me",
            "doc",
            "man",
            "what"
        ],
        correta: 2,
        explicacao: "man (manual) abre a página de manual do comando informado: man ls, man chmod etc."
    }
];
