use qts; 

Drop table if exists Relatorios;
Drop table if exists denuncias;
Drop table if exists usuario;
Drop table if exists moderacao;
Drop table if exists `Status`;


CREATE TABLE IF NOT EXISTS Moderacao (
	id int primary key,
    tipo varchar(25) unique not null
); 
insert into Moderacao values(1, 'Denunciante');
insert into Moderacao values(2, 'Moderador');
insert into Moderacao values(3, 'Administrador');

CREATE TABLE IF NOT EXISTS `Status` (
	id int primary key,
    tipo varchar(25) not null Unique
);
insert into `Status` values(1, 'Pendente');
insert into `Status` values(2, 'Em analise');
insert into `Status` values(3, 'Concluida');
insert into `Status` values(4, 'Excluida');
insert into `Status` values(5, 'Rascunho');
insert into `Status` values(6, 'Finalizada');

CREATE TABLE IF NOT EXISTS Usuario (
	userId INT AUTO_INCREMENT primary key,
    userName VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cpf VARCHAR(15) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NOT NULL UNIQUE,
    dataCriacao timestamp default current_timestamp,
    moderacaoId int default 1,
    foreign key (moderacaoId) references Moderacao(id)
);

CREATE TABLE IF NOT EXISTS Denuncias (
	denunciaId int auto_increment, 
    userId int not null,
    tipo varchar(30) not null,
    descricao text not null, 
    longitude Decimal(10,6) not null,
    latitude Decimal(10,6) not null, 
    anonimato boolean default false,
    imagem mediumblob,
    idStatus int default 1,
    dataDenuncia timestamp default current_timestamp,
    primary key (DenunciaID),
    foreign key (userId) references USUARIO(userId),
    foreign key (idStatus) references `Status`(id)
);

CREATE TABLE IF NOT EXISTS Relatorios (
	relatorioId int auto_increment primary key,
    denunciaId int not null,
    statusRelatorioId int not null default 4,
    usuarioId int not null,
    resumo text not null,
    observacoes text,
    arquivos mediumblob,
    dataCriacaoRelatorio timestamp default current_timestamp,
    foreign key (denunciaId) references denuncias(denunciaId),
    foreign key (usuarioId) references Usuario(userId),
    foreign key (statusRelatorioId) references `Status`(id)
);


INSERT INTO Usuario (userName, email, cpf, senha, telefone, moderacaoId)
VALUES
('Alice Ferreira', 'adm@example.com', '123.456.789-00', 'senha123', '(11)90000-0001', 3),

('Bruno Martins', 'moderador@example.com', '987.654.321-00', 'senha123', '(11)90000-0002', 2),

('Carlos Silva', 'carlos.silva@example.com', '321.654.987-00', 'senha123', '(11)90000-0003', 1),
('Daniela Rocha', 'daniela.rocha@example.com', '654.987.321-00', 'senha123', '(11)90000-0004', 1),
('Eduardo Ramos', 'eduardo.ramos@example.com', '852.741.963-00', 'senha123', '(11)90000-0005', 1),
('Fernanda Souza', 'fernanda.souza@example.com', '741.852.369-00', 'senha123', '(11)90000-0006', 1),
('Guilherme Porto', 'guilherme.porto@example.com', '159.753.486-00', 'senha123', '(11)90000-0007', 1);

INSERT INTO Denuncias (userId, tipo, descricao, longitude, latitude, anonimato, idStatus)
VALUES
(3, 'Poluicao Marinha', 'Grande mancha de óleo visível próxima ao litoral.', -43.1729, -22.9068, FALSE, 1),
(4, 'Pesca Ilegal', 'Barco pescando em área proibida durante a madrugada.', -46.6333, -23.5505, TRUE, 2),
(5, 'Embarcacao Suspeita', 'Embarcação sem identificação navegando em baixa velocidade.', -38.5161, -12.9711, FALSE, 1),
(6, 'Trafico Marinho', 'Possível transbordo de cargas duvidosas entre navios.', -48.5480, -27.5954, FALSE, 3),
(7, 'Poluicao Marinha', 'Descarte irregular de resíduos industriais.', -34.8813, -8.0476, TRUE, 1),
(3, 'Pesca Ilegal', 'Rede de pesca encontrada em área de proteção ambiental.', -35.7371, -9.6658, FALSE, 2),
(4, 'Embarcacao Suspeita', 'Lancha desligando luzes de navegação próximo ao porto.', -44.3026, -2.5297, FALSE, 1);

INSERT INTO Relatorios (denunciaId, statusRelatorioId, usuarioId, resumo, observacoes)
VALUES
(1, 6, 2, 'Mancha de óleo confirmada e reportada às autoridades ambientais.', 'Amostras coletadas.'),
(2, 5, 2, 'Investigação inicial de pesca ilegal.', 'Aguardando fotos adicionais.'),
(3, 6, 1, 'Embarcação suspeita monitorada por drones.', 'Sem risco imediato.'),
(4, 6, 1, 'Possível tráfico marinho. Ação conjunta com Polícia Federal.', 'Movimentação interrompida.'),
(5, 5, 2, 'Descarte irregular em investigação.', 'Coordenadas enviadas ao órgão competente.'),
(6, 6, 1, 'Rede ilegal removida da área de preservação.', 'Relatório concluído.'),
(7, 4, 2, 'Denúncia arquivada devido à falta de evidências.', 'Caso encerrado.');

select * from usuario;
select * from denuncias;
select * from relatorios;
select * from Moderacao;
select * from `Status` order by id asc;
