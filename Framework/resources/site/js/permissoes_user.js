// let usuarios = [];

// const dadosSalvos = localStorage.getItem('usuarios');

// if (dadosSalvos) {
//     usuarios = JSON.parse(dadosSalvos);
// } else {
//     usuarios = [
//         { id: 1, cpf: "123.456.789-00", nome: "João da Silva", permissao: "Denunciante" },
//         { id: 2, cpf: "987.654.321-11", nome: "Maria Oliveira", permissao: "Moderador" },
//         { id: 3, cpf: "456.789.123-22", nome: "Carlos Lima", permissao: "Administrador" }
//     ];
//     localStorage.setItem('usuarios', JSON.stringify(usuarios)); // salva inicial
// }

// function renderTabela(filtro = "") {
//     const corpo = document.getElementById("tabelaUsuarios");
//     corpo.innerHTML = "";

//     usuarios
//         .filter(u => u.cpf.includes(filtro) || u.nome.toLowerCase().includes(filtro.toLowerCase()))
//         .forEach(u => {
//             corpo.innerHTML += `
//             <tr id="usuario-${u.id}">
//               <td>#${u.id}</td>
//               <td>${u.cpf}</td>
//               <td>${u.nome}</td>
//               <td>${badgePermissao(u.permissao)}</td>
//               <td class="text-center">
//                 <button class="btn btn-sm btn-outline-primary" onclick="alterarPermissao(${u.id})">
//                   <i class="bi bi-shield-lock"></i> Permissão
//                 </button>
//               </td>
//             </tr>`;
//         });
// }

// let usuarioSelecionadoId = null;

// function alterarPermissao(id) {
//     const usuario = usuarios.find(u => u.id === id);
//     usuarioSelecionadoId = id;

//     document.getElementById('usuarioNomePermissao').innerText = usuario.nome;
//     document.getElementById('selectPermissao').value = usuario.permissao;

//     const modal = new bootstrap.Modal(document.getElementById('modalPermissao'));
//     modal.show();
// }

// document.getElementById('btnSalvarPermissao').addEventListener('click', () => {
//     const novaPermissao = document.getElementById('selectPermissao').value;
//     const usuario = usuarios.find(u => u.id === usuarioSelecionadoId);
//     usuario.permissao = novaPermissao;

//     renderTabela(document.getElementById("filtroUsuario").value);

//     const modal = bootstrap.Modal.getInstance(document.getElementById('modalPermissao'));
//     modal.hide();

//     localStorage.setItem('usuarios', JSON.stringify(usuarios));

//     alert(`Permissão de ${usuario.nome} atualizada para ${novaPermissao}`);
// });

// document.getElementById("filtroUsuario").addEventListener("input", (e) => {
//     renderTabela(e.target.value);
// });

// function badgePermissao(permissao) {
//     switch (permissao) {
//         case "Administrador":
//             return `<span class="badge bg-danger">${permissao}</span>`;
//         case "Moderador":
//             return `<span class="badge bg-warning text-dark">${permissao}</span>`;
//         case "Denunciante":
//             return `<span class="badge bg-success">${permissao}</span>`;
//         default:
//             return `<span class="badge bg-secondary">${permissao}</span>`;
//     }
// }

// function fazerLogout() {
//     // Aqui você pode limpar localStorage, sessão ou redirecionar
//     localStorage.clear(); // se estiver usando localStorage
//     alert("Logout realizado com sucesso!");
//     window.location.href = "Index.html"; // ajuste conforme o nome da sua página de login
// }


// renderTabela();