create database db_financeiro;
use db_financeiro;

create table usuario(
id int not null auto_increment primary key,
nome varchar(255),
usuario varchar(20),
email varchar(255),
senha varchar(255)
);

create table despesa(
id int not null auto_increment primary key,
descricao varchar(255),
tipo ENUM('entrada', 'saida'),
data_despesa date not null,
valor decimal(10,2),
id_usuario int,
id_categoria int
);

create table categoria(
id int not null auto_increment primary key,
nome varchar(255),
id_despesa int
);

create table orcamento(
id int not null auto_increment primary key,
nome varchar(255),
id_usuario int
);

create table itens_orcamentos(
id int not null auto_increment primary key,
nome_item varchar(255),
valor_item decimal(10,2),
link_item varchar(255),
id_usuario int,
id_orcamento int
);

INSERT INTO usuario (usuario, senha) values ('jonatas', 'jonas123'); 

INSERT INTO categoria (nome) VALUES 
('Lazer'),
('Salário'),
('Transferência'),
('Cartão de crédito'),
('Empréstimo'),
('Transporte');

ALTER TABLE despesa 
ADD COLUMN grupo_id INT NULL DEFAULT NULL,
ADD COLUMN numero_parcela INT NULL DEFAULT NULL,
ADD COLUMN total_parcelas INT NULL DEFAULT NULL;

ALTER TABLE orcamento
ADD CONSTRAINT fk_id_usuario
FOREIGN KEY (id_usuario)
REFERENCES usuario (id)
ON DELETE CASCADE
ON UPDATE CASCADE;

alter table itens_orcamentos
add constraint fk_itens_orcamento
FOREIGN KEY (id_orcamento)
references orcamento (id)
on delete cascade
on update cascade; 

alter table itens_orcamentos 
add constraint fk_itens_orcamentos
FOREIGN KEY (id_usuario)
REFERENCES usuario(id)
on delete cascade
on update cascade; 

ALTER TABLE despesa
ADD CONSTRAINT fk_despesas_usuario
FOREIGN KEY (id_usuario)
REFERENCES usuario(id)
ON DELETE CASCADE
ON UPDATE CASCADE;

ALTER TABLE despesa
ADD CONSTRAINT fk_categoria_despesas
FOREIGN KEY (id_categoria)
REFERENCES categoria(id)
ON DELETE CASCADE
ON UPDATE CASCADE;

ALTER TABLE categoria
ADD CONSTRAINT fk_id_categoria_despesa
FOREIGN KEY(id_despesa)
REFERENCES despesa (id)
ON DELETE CASCADE
ON UPDATE CASCADE;
