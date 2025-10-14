// document.getElementById('formCadastro').addEventListener('submit', function (e) {
//     e.preventDefault();

//     const cpfCnpj = document.getElementById('cpfCnpj').value.trim();
//     const nome = document.getElementById('nome').value.trim();
//     const email = document.getElementById('email').value.trim();
//     const telefone = document.getElementById('telefone').value.trim();
//     const senha = document.getElementById('senha').value;
//     const confirmarSenha = document.getElementById('confirmarSenha').value;

//     if (senha !== confirmarSenha) {
//         alert("As senhas não coincidem.");
//         return;
//     }

//     // Simula o armazenamento no localStorage
//     const novoUsuario = {
//         id: cpfCnpj, // Aqui tratamos CPF como identificador único
//         nome,
//         email,
//         telefone,
//         senha,
//         permissao: "Denunciante"
//     };

//     let usuarios = JSON.parse(localStorage.getItem('usuarios') || '[]');
//     if (usuarios.some(u => u.id === cpfCnpj)) {
//         alert("Usuário com este CPF/CNPJ já cadastrado.");
//         return;
//     }

//     const apenasNumeros = cpfCnpj.replace(/\D/g, '');

//     if (apenasNumeros.length === 11) {
//         if (!validarCPF(apenasNumeros)) {
//             alert("CPF inválido.");
//             return;
//         }
//     } else if (apenasNumeros.length === 14) {
//         if (!validarCNPJ(apenasNumeros)) {
//             alert("CNPJ inválido.");
//             return;
//         }
//     } else {
//         alert("Documento inválido. Verifique o CPF ou CNPJ.");
//         return;
//     }

//     if (!validarTelefone(telefone)) {
//         alert("Telefone inválido. Verifique o número digitado.");
//         return;
//     }

//     if (apenasNumeros.length === 11) {
//         if (!validarCPF(apenasNumeros)) {
//             cpfCnpjInput.classList.add('is-invalid');
//             document.getElementById('feedbackCpfCnpj').classList.remove('d-none');
//             return;
//         }
//     } else if (apenasNumeros.length === 14) {
//         if (!validarCNPJ(apenasNumeros)) {
//             cpfCnpjInput.classList.add('is-invalid');
//             document.getElementById('feedbackCpfCnpj').classList.remove('d-none');
//             return;
//         }
//     } else {
//         cpfCnpjInput.classList.add('is-invalid');
//         document.getElementById('feedbackCpfCnpj').classList.remove('d-none');
//         return;
//     }
//     cpfCnpjInput.classList.remove('is-invalid');
//     cpfCnpjInput.classList.add('is-valid');
//     document.getElementById('feedbackCpfCnpj').classList.add('d-none');

//     if (!validarEmail(email)) {
//         document.getElementById('email').classList.add('is-invalid');
//         document.getElementById('feedbackEmail').classList.remove('d-none');
//         return;
//     } else {
//         document.getElementById('email').classList.remove('is-invalid');
//         document.getElementById('email').classList.add('is-valid');
//         document.getElementById('feedbackEmail').classList.add('d-none');
//     }

//     if (senha !== confirmarSenha) {
//         document.getElementById('senha').classList.add('is-invalid');
//         document.getElementById('confirmarSenha').classList.add('is-invalid');
//         document.getElementById('feedbackSenha').classList.remove('d-none');
//         return;
//     } else {
//         document.getElementById('senha').classList.remove('is-invalid');
//         document.getElementById('confirmarSenha').classList.remove('is-invalid');
//         document.getElementById('senha').classList.add('is-valid');
//         document.getElementById('confirmarSenha').classList.add('is-valid');
//         document.getElementById('feedbackSenha').classList.add('d-none');
//     }

//     usuarios.push(novoUsuario);
//     localStorage.setItem('usuarios', JSON.stringify(usuarios));

//     alert("Cadastro realizado com sucesso!");
//     window.location.href = "/";
// });

// const cpfCnpjInput = document.getElementById('cpfCnpj');
// const tipoDocumento = document.getElementById('tipoDocumento');

// cpfCnpjInput.addEventListener('input', function () {
//     let valor = this.value.replace(/\D/g, ''); // remove tudo que não é número

//     if (valor.length <= 11) {
//         tipoDocumento.innerText = 'Documento identificado como CPF';
//         this.value = valor.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, function (_, p1, p2, p3, p4) {
//             return `${p1}.${p2}.${p3}-${p4}`;
//         });
//     } else if (valor.length <= 14) {
//         tipoDocumento.innerText = 'Documento identificado como CNPJ';
//         this.value = valor.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{0,2})/, function (_, p1, p2, p3, p4, p5) {
//             return `${p1}.${p2}.${p3}/${p4}-${p5}`;
//         });
//     } else {
//         tipoDocumento.innerText = '';
//     }
// });

// function validarCPF(cpf) {
//     cpf = cpf.replace(/\D/g, '');
//     if (cpf.length !== 11 || /^(\d)\1+$/.test(cpf)) return false;

//     let soma = 0;
//     for (let i = 0; i < 9; i++) soma += parseInt(cpf[i]) * (10 - i);
//     let resto = (soma * 10) % 11;
//     if (resto === 10 || resto === 11) resto = 0;
//     if (resto !== parseInt(cpf[9])) return false;

//     soma = 0;
//     for (let i = 0; i < 10; i++) soma += parseInt(cpf[i]) * (11 - i);
//     resto = (soma * 10) % 11;
//     if (resto === 10 || resto === 11) resto = 0;
//     return resto === parseInt(cpf[10]);
// }

// function validarCNPJ(cnpj) {
//     cnpj = cnpj.replace(/\D/g, '');
//     if (cnpj.length !== 14) return false;

//     let tamanho = cnpj.length - 2;
//     let numeros = cnpj.substring(0, tamanho);
//     let digitos = cnpj.substring(tamanho);
//     let soma = 0;
//     let pos = tamanho - 7;

//     for (let i = tamanho; i >= 1; i--) {
//         soma += numeros.charAt(tamanho - i) * pos--;
//         if (pos < 2) pos = 9;
//     }

//     let resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
//     if (resultado != digitos.charAt(0)) return false;

//     tamanho = tamanho + 1;
//     numeros = cnpj.substring(0, tamanho);
//     soma = 0;
//     pos = tamanho - 7;

//     for (let i = tamanho; i >= 1; i--) {
//         soma += numeros.charAt(tamanho - i) * pos--;
//         if (pos < 2) pos = 9;
//     }

//     resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
//     return resultado == digitos.charAt(1);
// }

// function validarTelefone(telefone) {
//     const numeros = telefone.replace(/\D/g, '');

//     if (numeros.length === 10) {
//         // Telefone fixo: (99) 9999-9999
//         return true;
//     }

//     if (numeros.length === 11 && numeros[2] === '9') {
//         // Celular válido: (99) 9XXXX-XXXX
//         return true;
//     }

//     return false;
// }

// const telefoneInput = document.getElementById('telefone');

// telefoneInput.addEventListener('input', function () {
//     let valor = this.value.replace(/\D/g, '');

//     if (valor.length > 11) valor = valor.slice(0, 11); // Limita 11 dígitos

//     if (valor.length <= 10) {
//         // Formato para telefone fixo (ex: (99) 9999-9999)
//         this.value = valor.replace(/(\d{2})(\d{4})(\d{0,4})/, function (_, ddd, parte1, parte2) {
//             return `(${ddd}) ${parte1}${parte2 ? '-' + parte2 : ''}`;
//         });
//     } else {
//         // Formato para celular (ex: (99) 99999-9999)
//         this.value = valor.replace(/(\d{2})(\d{5})(\d{0,4})/, function (_, ddd, parte1, parte2) {
//             return `(${ddd}) ${parte1}${parte2 ? '-' + parte2 : ''}`;
//         });
//     }
// });

// telefoneInput.addEventListener('blur', function () {
//     const valido = validarTelefone(telefoneInput.value);

//     if (valido) {
//         telefoneInput.classList.remove('is-invalid');
//         telefoneInput.classList.add('is-valid');
//         document.getElementById('feedbackTelefone').classList.add('d-none');
//     } else {
//         telefoneInput.classList.remove('is-valid');
//         telefoneInput.classList.add('is-invalid');
//         document.getElementById('feedbackTelefone').classList.remove('d-none');
//     }
// });


// function validarEmail(email) {
//     const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//     return re.test(email);
// }