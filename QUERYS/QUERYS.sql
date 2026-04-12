https://www.w3schools.com/php/func_filesystem_unlink.asp
https://www.it-swarm.dev/es/php/como-borrar-todas-las-cookies-de-mi-sitio-web-en-php/968469262/


ALTER TABLE CatUsuario COLLATE=utf8_general_ci;


===CONEXIONES PARA BAUTISTALOPEZ.COM PHP Y MYSQL.

Host:localhost:3306
Database name:bautist1_catalogos
User name:bauti_catalog
CONTRA: Sjlc41$3

===CONEXIONES PARA BAUTISTALOPEZ.COM PHP Y MYSQL.

CREATE TABLE t1 (
  id          INT(11) NOT NULL AUTO_INCREMENT,
  description VARCHAR(50),
  PRIMARY KEY(id)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=latin1;

SET NAMES latin1;


DROP TABLE CatUsuario;
CREATE TABLE CatUsuario(
    IDUsr INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(255), 
    Paterno VARCHAR(255),
    Materno VARCHAR(255),
    Email VARCHAR(255),
    Usuario VARCHAR(255),
    Password VARCHAR(255),
    NombreCorto VARCHAR(100) DEFAULT NULL,
	EsRegistro INT DEFAULT 0,
	IDUsers INT DEFAULT 0
);



SELECT * FROM CatGrupos

DROP TABLE CatGrupos
CREATE TABLE CatGrupos(
IDGrupo INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
Grupo varchar(255),
Descripcion varchar(255),
Fecha DATETIME DEFAULT current_timestamp,
IDUsr INT
)



DELIMITER $$
CREATE PROCEDURE spGetUsuario(in p_user varchar(255), in p_pwd varchar(255))
BEGIN
   SELECT * FROM CatUsuario WHERE Usuario=p_user AND Password=p_pwd;
END$$



CREATE TABLE CatErrorFiles(
    IDErrorFile INT NOT NULL,
    ErrorFile VARCHAR(50)
);


INSERT INTO CatErrorFiles(IDErrorFile, ErrorFile) VALUES(0, 'Error Desconocido');
INSERT INTO CatErrorFiles(IDErrorFile, ErrorFile) VALUES(1, 'OK');
INSERT INTO CatErrorFiles(IDErrorFile, ErrorFile) VALUES(2, 'El Archivo ya Existe');
INSERT INTO CatErrorFiles(IDErrorFile, ErrorFile) VALUES(3, 'Archivo muy Grande');
INSERT INTO CatErrorFiles(IDErrorFile, ErrorFile) VALUES(4, 'JPG, JPEG, PNG, PDF y GIF estan permitidos')


CREATE TABLE tblFiles(
    IDFile INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    NombreFile VARCHAR(255), 
	NameFile VARCHAR(255),
    Status INT NOT NULL,  	
    Ruta NVARCHAR(255),
	ComImagen NVARCHAR(255),
	IDUsr INT NOT NULL
);
   AAAA

ALTER TABLE Visitas
ADD IDPage INT AFTER DFecha;
