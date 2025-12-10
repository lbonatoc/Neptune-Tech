// const dadosRelatorios = [
//     {
//         id: 1001,
//         moderador: "João Carlos",
//         data: "2025-06-24",
//         status: "Finalizado",
//         resumo: "Investigação de pesca ilegal. Foram encontrados vestígios e fotos no local.",
//         comentarios: "Moderador concluiu que foi descumprida a legislação.",
//         anexos: ["laudo_pesca.pdf", "fotos_barco.jpg"]
//     },
//     {
//         id: 1003,
//         moderador: "Lucas Mendes",
//         data: "2025-06-25",
//         status: "Finalizado",
//         resumo: "Ocorrência de embarcação em área restrita. Caso encerrado com multa.",
//         comentarios: "Anexado laudo técnico e mapa da zona costeira.",
//         anexos: ["mapa_zona.pdf"]
//     },
//     {
//         id: 1004,
//         moderador: "Ana Oliveira",
//         data: "2025-06-25",
//         status: "Finalizado",
//         resumo: "Relato de derramamento de óleo em área de mangue. Medidas emergenciais aplicadas.",
//         comentarios: "Aguardando relatório do IBAMA.",
//         anexos: ["relatorio_inicial.docx", "fotos_area.jpg"]
//     }
// ];

// // Utilitário para obter o ID via URL
// function getIdFromUrl() {
//     const params = new URLSearchParams(window.location.search);
//     return parseInt(params.get('id'));
// }

// // Renderizar os detalhes
// function renderizarRelatorio() {
//     const id = getIdFromUrl();
//     const rel = dadosRelatorios.find(r => r.id === id);

//     if (!rel) {
//         document.getElementById('conteudoRelatorio').innerHTML = `
//           <div class="alert alert-danger">Relatório não encontrado.</div>`;
//         return;
//     }

//     const html = `
//         <p><strong>ID da Denúncia:</strong> #${rel.id}</p>
//         <p><strong>Moderador Responsável:</strong> ${rel.moderador}</p>
//         <p><strong>Data de Criação:</strong> ${new Date(rel.data).toLocaleDateString('pt-BR')}</p>
//         <p><strong>Status:</strong> <span class="badge bg-success">${rel.status}</span></p>
//         <hr />
//         <p><strong>Resumo Técnico:</strong></p>
//         <p>${rel.resumo}</p>
//         <p><strong>Comentários Adicionais:</strong></p>
//         <p>${rel.comentarios}</p>
//         <p><strong>Anexos:</strong></p>
//         <ul>
//           ${rel.anexos.map(nome => `<li><i class="bi bi-paperclip me-1"></i>${nome}</li>`).join('')}
//         </ul>
//       `;

//     document.getElementById('conteudoRelatorio').innerHTML = html;
// }


// // Navegação
// document.getElementById('btnVoltar').addEventListener('click', () => {
//     window.location.href = 'listagem_relatorios';
// });

// function fazerLogout() {
//     // Aqui você pode limpar localStorage, sessão ou redirecionar
//     localStorage.clear(); // se estiver usando localStorage
//     alert("Logout realizado com sucesso!");
//     window.location.href = "/"; // ajuste conforme o nome da sua página de login
// }

// renderizarRelatorio();