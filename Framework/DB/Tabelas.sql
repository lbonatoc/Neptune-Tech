use qts; 

Drop table if exists denuncias;
Drop table if exists usuario;


CREATE TABLE IF NOT EXISTS USUARIO (
	USERID INT AUTO_INCREMENT,
    USERNAME VARCHAR(255) NOT NULL,
    USERMAIL VARCHAR(100) NOT NULL UNIQUE,
    USERCPF VARCHAR(15) NOT NULL UNIQUE,
    USERPASSWORD VARCHAR(255) NOT NULL UNIQUE,
    USERTEL VARCHAR(20) NOT NULL UNIQUE,
    DATA_CRIADO timestamp default now(),
    primary key (USERID)
);

CREATE TABLE IF NOT EXISTS Denuncias (
	DenunciaID int auto_increment, 
    userId int not null,
    tipo varchar(30) not null,
    descricao varchar(255), 
    longitude bigint not null,
    latitude bigint not null, 
    anonimato bool default false,
    imagem mediumblob,
    statusDenuncia enum("Pendente", "Ativa", "Finalizada") default "Pendente",
    dataDenuncia time default now(),
    primary key (DenunciaID),
    foreign key (userId) references USUARIO(USERID)
);




select * from usuario;
