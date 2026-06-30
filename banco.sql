CREATE DATABASE projeto1
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE projeto1;

-- ===========================
-- Usuários
-- ===========================

CREATE TABLE usuarios(

id INT AUTO_INCREMENT PRIMARY KEY,

nome VARCHAR(150) NOT NULL,

email VARCHAR(150) UNIQUE NOT NULL,

senha VARCHAR(255) NOT NULL,

perfil ENUM('Administrador','Membro') DEFAULT 'Membro',

foto VARCHAR(255),

status ENUM('Ativo','Inativo') DEFAULT 'Ativo',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- ===========================
-- Membros
-- ===========================

CREATE TABLE membros(

id INT AUTO_INCREMENT PRIMARY KEY,

foto VARCHAR(255),

nome VARCHAR(150) NOT NULL,

empresa VARCHAR(150),

segmento VARCHAR(120),

telefone VARCHAR(20),

instagram VARCHAR(120),

cidade VARCHAR(120),

email VARCHAR(150),

bio TEXT,

produtos TEXT,

cliente_ideal TEXT,

status ENUM('Ativo','Inativo') DEFAULT 'Ativo',

data_entrada DATE,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- ===========================
-- Indicações
-- ===========================

CREATE TABLE indicacoes(

id INT AUTO_INCREMENT PRIMARY KEY,

id_origem INT,

id_destino INT,

descricao TEXT,

status ENUM(

'Pendente',

'Em andamento',

'Concluída'

) DEFAULT 'Pendente',

data_indicacao DATE,

FOREIGN KEY(id_origem)

REFERENCES membros(id),

FOREIGN KEY(id_destino)

REFERENCES membros(id)

);

-- ===========================
-- Reuniões 1:1
-- ===========================

CREATE TABLE reunioes(

id INT AUTO_INCREMENT PRIMARY KEY,

membro1 INT,

membro2 INT,

data_reuniao DATE,

local_reuniao VARCHAR(150),

observacoes TEXT,

FOREIGN KEY(membro1)

REFERENCES membros(id),

FOREIGN KEY(membro2)

REFERENCES membros(id)

);

-- ===========================
-- Visitantes
-- ===========================

CREATE TABLE visitantes(

id INT AUTO_INCREMENT PRIMARY KEY,

nome VARCHAR(150),

empresa VARCHAR(150),

telefone VARCHAR(20),

email VARCHAR(150),

cidade VARCHAR(100),

convidado_por INT,

data_visita DATE,

FOREIGN KEY(convidado_por)

REFERENCES membros(id)

);

-- ===========================
-- Presença
-- ===========================

CREATE TABLE presencas(

id INT AUTO_INCREMENT PRIMARY KEY,

id_membro INT,

data_reuniao DATE,

presente BOOLEAN,

FOREIGN KEY(id_membro)

REFERENCES membros(id)

);

-- ===========================
-- Negócios Gerados
-- ===========================

CREATE TABLE negocios(

id INT AUTO_INCREMENT PRIMARY KEY,

id_membro INT,

descricao TEXT,

valor DECIMAL(12,2),

data_negocio DATE,

FOREIGN KEY(id_membro)

REFERENCES membros(id)

);

-- ===========================
-- Ranking
-- ===========================

CREATE TABLE ranking(

id INT AUTO_INCREMENT PRIMARY KEY,

id_membro INT,

pontos INT DEFAULT 0,

indicacoes INT DEFAULT 0,

reunioes INT DEFAULT 0,

visitantes INT DEFAULT 0,

negocios DECIMAL(12,2) DEFAULT 0,

FOREIGN KEY(id_membro)

REFERENCES membros(id)

);

-- ===========================
-- Agenda
-- ===========================

CREATE TABLE agenda(

id INT AUTO_INCREMENT PRIMARY KEY,

titulo VARCHAR(150),

descricao TEXT,

data_evento DATE,

hora TIME,

local VARCHAR(150)

);

-- ===========================
-- Configurações
-- ===========================

CREATE TABLE configuracoes(

id INT AUTO_INCREMENT PRIMARY KEY,

nome_empresa VARCHAR(150),

logo VARCHAR(255),

cor_principal VARCHAR(30),

email_contato VARCHAR(150)

);

-- ===========================
-- Usuário Administrador
-- senha: 123456
-- ===========================

INSERT INTO usuarios(

nome,
email,
senha,
perfil

)

VALUES(

'Administrador',

'admin@projeto1.com',

'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9LLlMZxjN4i7J6Q4R4Y6a.',

'Administrador'

);