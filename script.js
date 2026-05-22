const simbolosL1 = 
[
    "🍎","🍌","🍇","🍓",
    "🍎","🍌","🍇","🍓"
];
const simbolosL2 =
[
    "🍎","🍌","🍇","🍓",
    "🍎","🍌","🍇","🍓",
    "😊","🚀","🛸","🍰",
    "😊","🚀","🛸","🍰"
]
let simbolos;


let level = 1;

switch(level)
{
    case 1:
        simbolos = simbolosL1;
        break;
    case 2:
        simbolos = simbolosL2;
        break;
}

let cartas = embaralhar(simbolos);


const tabuleiro = document.getElementById("tabuleiro");

let primeiraCarta = null;
let segundaCarta = null;
let bloqueado = false;
let tentativas = 0;

criarTabuleiro();

function criarTabuleiro()
{   
    tabuleiro.innerHTML = "";

    cartas.forEach((simbolo, index) => {
        const carta = document.createElement("div");
        carta.classList.add("carta");

        carta.dataset.valor = simbolo;
        carta.dataset.index = index;

        carta.onclick = () => virarCarta(carta);

        tabuleiro.appendChild(carta);
    });

}

function virarCarta(carta)
{
    if(bloqueado) return;
    if(carta.classList.contains("aberta")) return;

    carta.classList.add("aberta");
    carta.innerHTML = carta.dataset.valor;

    if(!primeiraCarta)
    {
        primeiraCarta = carta;
        return;
    }

    segundaCarta =carta;

    tentativas++;

    document.getElementById("tentativas").innerText = tentativas;

    bloquear();

    if(primeiraCarta.dataset.valor === segundaCarta.dataset.valor)
    {
        primeiraCarta.classList.add("encontrada");
        segundaCarta.classList.add("encontrada");

        resetar();
        verificar();
    }
    else
    {
        setTimeout(() =>
        {
            primeiraCarta.classList.remove("aberta");
            segundaCarta.classList.remove("aberta");

            primeiraCarta.innerHTML = "";
            segundaCarta.innerHTML = "";

            resetar();

        },1000)
    }
}

function bloquear()
{
    bloqueado = true;
}

function resetar()//Só reseta as cartas irmão, num vou trocar mais o nome, Yha?
{
    [primeiraCarta, segundaCarta] = [null, null];

    bloqueado = false;
}

function verificar()
{
    const encontradas = document.querySelectorAll(".encontrada");

    if(encontradas.length === cartas.length)
    {
        alert("Você venceu pronto para o proximo Nível?");
        level++;

        salvar();
    }
}

function embaralhar(array)
{
    //return array.sort(() => Math.random() - 0.5);
    for (let i = array.length -1; i > 0; i--)
    {
        const j = Math.floor(Math.random() * (i+1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

function reiniciar()
{
    switch(level)
    {
        case 1:
            simbolos = simbolosL1;
            break;
        case 2:
            simbolos = simbolosL2;
            break;
    }

    cartas = embaralhar(simbolos);

    tentativas = 0;

    document.getElementById("tentativas").innerText = 0;

    primeiraCarta = null;
    segundaCarta = null;
    bloqueado = false;

    criarTabuleiro();
}

function salvar()
{
    fetch("salvar.php",{
        method: "POST",
        headers:
        {
            "Content-Type":
            "application/x-www-form-urlencoded"
        },
        body: "tentativas=" + tentativas
    });
}