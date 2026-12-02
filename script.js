
// info detalhes

let produtos = [
    {
        nome: "Evelyn Hugo",
        descricao: "Miniatura artesanal feita à mão em biscuit, inspirada na personagem do livro Os Sete Maridos de Evelyn Hugo. Perfeita para quem ama literatura e personagens marcantes."
    },
    {
        nome: "Quico",
        descricao: "Miniatura feita à mão em biscuit, inspirada no personagem Quico do seriado Chaves, uma peça artesanal cheia de nostalgia. Uma peça especial para os fãs desse clássico da televisão."
    },
    {
        nome: "Anne with an E",
        descricao: "Miniatura artesanal feita à mão em biscuit, inspirada em Anne Shirley, da série Anne with an E. Uma miniatura para quem ama histórias delicadas, literatura e personagens cheios de imaginação."
    },
    {
        nome: "Number Five",
        descricao: "Miniatura artesanal do Número Cinco de The Umbrella Academy, feita em biscuit. Ideal para os fãs que gostam de colecionar seus personagens favoritos."
    }
];

// mostrar detalhes
function mostrarDetalhes(indice) {
    let detalhes = document.getElementById("detalhes" + indice);

    if (detalhes.innerHTML === "") {
        detalhes.innerHTML = "<b>" + produtos[indice].nome + "</b><br>" +
            produtos[indice].descricao;
    } else {
        detalhes.innerHTML = "";
    }
}

//validação formulário
let formulario = document.getElementById("formContato");

if (formulario) {
    formulario.onsubmit = function(event) {
        event.preventDefault();

        let nome = document.getElementById("nome").value.trim();
        let email = document.getElementById("email").value.trim();
        let mensagem = document.getElementById("mensagem").value.trim();

        if (nome === "" || email === "" || mensagem === "") {
            alert("Preencha todos os campos!");
        } else {
            alert("Mensagem enviada com sucesso!");
            formulario.reset();
        }
    };
}