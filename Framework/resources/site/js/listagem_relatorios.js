// const dadosRelatorios = [
//     {
//         id: 1001,
//         moderador: "João Carlos",
//         data: "2025-06-24",
//         status: "Finalizado",
//         resumo: "Investigação de pesca ilegal. Foram encontrados vestígios e fotos no local.",
//         comentarios: "Moderador concluiu que foi descumprida a legislação.",
//     },
//     {
//         id: 1003,
//         moderador: "Lucas Mendes",
//         data: "2025-06-25",
//         status: "Finalizado",
//         resumo: "Ocorrência de embarcação em área restrita. Caso encerrado com multa.",
//         comentarios: "Anexado laudo técnico e mapa da zona costeira.",
//     },
//     {
//         id: 1004,
//         moderador: "Ana Oliveira",
//         data: "2025-06-25",
//         status: "Finalizado",
//         resumo: "Relato de derramamento de óleo em área de mangue. Medidas emergenciais aplicadas.",
//         comentarios: "Aguardando relatório do IBAMA.",
//     },
// ];

// const tabela = document.getElementById('tabelaRelatorios');
// const filtroNome = document.getElementById('filtroModerador');
// const filtroData = document.getElementById('filtroData');

// function renderizarTabela() {
//     const nomeFiltro = filtroNome.value.toLowerCase();
//     const dataFiltro = filtroData.value;

//     tabela.innerHTML = '';

//     dadosRelatorios.forEach(rel => {
//         const nomeOK = rel.moderador.toLowerCase().includes(nomeFiltro);
//         const dataOK = !dataFiltro || rel.data === dataFiltro;

//         if (nomeOK && dataOK) {
//             const linha = document.createElement('tr');
//             linha.innerHTML = `
//           <td>#${rel.id}</td>
//           <td>${rel.moderador}</td>
//           <td>${new Date(rel.data).toLocaleDateString('pt-BR')}</td>
//           <td><span class="badge bg-success">${rel.status}</span></td>
//           <td><a href="detalhes_relatorios?id=${rel.id}" class="btn btn-sm btn-outline-primary">Ver Detalhes</a></td>
//         `;
//             tabela.appendChild(linha);
//         }
//     });
// }

// function verDetalhes(id) {
//     const rel = dadosRelatorios.find(r => r.id === id);
//     const detalhes = `
//       <p><strong>ID da Denúncia:</strong> #${rel.id}</p>
//       <p><strong>Moderador:</strong> ${rel.moderador}</p>
//       <p><strong>Data:</strong> ${new Date(rel.data).toLocaleDateString('pt-BR')}</p>
//       <p><strong>Resumo:</strong> ${rel.resumo}</p>
//       <p><strong>Comentários:</strong> ${rel.comentarios}</p>
//     `;
//     document.getElementById('conteudoDetalhes').innerHTML = detalhes;
//     const modal = new bootstrap.Modal(document.getElementById('modalDetalhes'));
//     modal.show();
// }

// filtroNome.addEventListener('input', renderizarTabela);
// filtroData.addEventListener('change', renderizarTabela);

// // Carrega a tabela inicialmente
// renderizarTabela();

// // Voltar e sair
// document.getElementById('btnVoltar').addEventListener('click', () => {
//     window.location.href = 'relatorios';
// });

// function fazerLogout() {
//     // Aqui você pode limpar localStorage, sessão ou redirecionar
//     localStorage.clear(); // se estiver usando localStorage
//     alert("Logout realizado com sucesso!");
//     window.location.href = "/"; // ajuste conforme o nome da sua página de login
// }