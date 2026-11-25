CREATE TABLE profesores (
	idProfesor TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombreApellidos VARCHAR(150) NOT NULL,
	siglas CHAR(3) NOT NULL,
	correo VARCHAR(200) NOT NULL,
	etapa_principal VARCHAR(15) NULL,
	tutor CHAR(2) DEFAULT("SI"),
	CONSTRAINT CK_tutor CHECK (tutor = 'SI' OR tutor = 'NO'),
	CONSTRAINT UQ_correo UNIQUE (correo)
);