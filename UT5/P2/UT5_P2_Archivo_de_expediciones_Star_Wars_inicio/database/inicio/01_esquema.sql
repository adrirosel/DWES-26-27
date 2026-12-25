CREATE TABLE IF NOT EXISTS planetas(
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE IF NOT EXISTS bases (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80),
    planeta_id INTEGER NOT NULL,
    FOREIGN KEY (planeta_id) REFERENCES planetas(id)
);

CREATE TABLE IF NOT EXISTS facciones(
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE IF NOT EXISTS naves(
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE IF NOT EXISTS personajes(
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE IF NOT EXISTS expediciones(
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80),
    fecha_salida DATE NOT NULL,
    base_id INTEGER NOT NULL,
    faccion_id INTEGER NOT NULL,
    nave_id INTEGER NOT NULL,
    FOREIGN KEY (base_id) REFERENCES bases(id),
    FOREIGN KEY (faccion_id) REFERENCES facciones(id),
    FOREIGN KEY (nave_id) REFERENCES naves(id)
);

CREATE TABLE IF NOT EXISTS participaciones(
    expedicion_id INTEGER NOT NULL,
    personaje_id INTEGER NOT NULL,
    cometido VARCHAR(80) NOT NULL CHECK (char_length(trim(cometido)) BETWEEN 1 AND 80),
    PRIMARY KEY (expedicion_id, personaje_id),
    FOREIGN KEY (expedicion_id) REFERENCES expediciones(id),
    FOREIGN KEY (personaje_id) REFERENCES personajes(id)
);