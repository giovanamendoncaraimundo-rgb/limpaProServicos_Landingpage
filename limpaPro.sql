create database limpaPro;
use limpaPro;

create table servicos (
id int auto_increment primary key,
descricao varchar (255) not null
);

select*from clientes;

CREATE TABLE clientes (
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(255) NOT NULL,
email VARCHAR(255) NOT NULL,
telefone VARCHAR(50),
servico_id INT NOT NULL,
FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE RESTRICT
);

select * from servicos;

insert into servicos (descricao) values 
('Limpeza Residencial Padrão'),
('Limpeza Comercial (Escritório)'),
('Limpeza Pós-Obra'),
('Higienização de Estofados'),
('Limpeza de Vidros e Fachadas');