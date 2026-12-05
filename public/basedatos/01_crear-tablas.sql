-- Creación de las tablas
CREATE TABLE usuario (
    id_usuario INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email      VARCHAR(200) NOT NULL UNIQUE,
    passwd     VARCHAR(255) NOT NULL,
    created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITHOUT TIME ZONE NULL
);

CREATE TABLE nota (
    id_nota    INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    contenido  TEXT NOT NULL,
    id_usuario INT  NOT NULL,
    created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITHOUT TIME ZONE NULL,

    CONSTRAINT fk_nota_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario (id_usuario)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);