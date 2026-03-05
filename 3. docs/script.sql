CREATE TABLE encuestas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NULL,
    fecha_inicio DATETIME NULL,
    fecha_fin DATETIME NULL,
    esta_activa TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB;
CREATE TABLE tipos_pregunta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NULL
) ENGINE=InnoDB;
CREATE TABLE preguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    encuesta_id INT NOT NULL,
    tipo_pregunta_id INT NOT NULL,
    texto TEXT NOT NULL,
    es_obligatoria TINYINT(1) NOT NULL DEFAULT 0,
    orden INT NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT fk_preguntas_encuesta
        FOREIGN KEY (encuesta_id) REFERENCES encuestas(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_preguntas_tipo
        FOREIGN KEY (tipo_pregunta_id) REFERENCES tipos_pregunta(id)
) ENGINE=InnoDB;
CREATE TABLE opciones_pregunta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pregunta_id INT NOT NULL,
    texto_opcion VARCHAR(255) NOT NULL,
    valor INT NULL,
    orden INT NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT fk_opciones_pregunta
        FOREIGN KEY (pregunta_id) REFERENCES preguntas(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE respuestas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    encuesta_id INT NOT NULL,
    fecha_respuesta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    origen VARCHAR(100) NULL,
    ip_respuesta VARCHAR(45) NULL,
    CONSTRAINT fk_respuestas_encuesta
        FOREIGN KEY (encuesta_id) REFERENCES encuestas(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE detalles_respuesta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    respuesta_id INT NOT NULL,
    pregunta_id INT NOT NULL,
    opcion_pregunta_id INT NULL,
    respuesta_texto TEXT NULL,
    respuesta_numerica DECIMAL(10,2) NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT fk_detalle_respuesta
        FOREIGN KEY (respuesta_id) REFERENCES respuestas(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_detalle_pregunta
        FOREIGN KEY (pregunta_id) REFERENCES preguntas(id),
    CONSTRAINT fk_detalle_opcion
        FOREIGN KEY (opcion_pregunta_id) REFERENCES opciones_pregunta(id)
) ENGINE=InnoDB;