CREATE DATABASE triagem;
USE triagem;

CREATE TABLE paciente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    idade INT NOT NULL,
    cpf VARCHAR(20) NOT NULL,
    sexo VARCHAR(10),
    data_nascimento DATE,
    telefone VARCHAR(20),
    endereço VARCHAR(200),


);