use qts; 

Drop table if exists denuncias;
Drop table if exists usuario;
Drop table if exists moderacao;
Drop table if exists `Status`;
Drop table if exists Relatorios;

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



insert into Usuario values(1, "Joao", "Joao@email.com", "22333232332", "123", "19997833044", now(), 1);
insert into Usuario values(2, "Moderador", "Moderador@email.com", "22334232332", "123", "19997833045", now(), 2);
insert into Usuario values(8, "adm", "adm@email.com", "11111111111", "123", "19997832345", now(), 3);
select * from usuario;
select * from denuncias;
select * from relatorios;
select * from Moderacao;
select * from `Status` order by id asc;
