-- TODO 01. Crear las tablas categorias, ubicaciones y equipos según el enunciado.
CREATE TABLE IF NOT EXISTS categorias(
    codigo TEXT PRIMARY KEY,
    nombre TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS ubicaciones(
    id INTEGER PRIMARY KEY,
    nombre TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS equipos(
    id INTEGER PRIMARY KEY, 
    nombre TEXT NOT NULL,
    categoria_codigo TEXT NOT NULL,
    FOREIGN KEY (categoria_codigo) REFERENCES categorias(codigo),
    ubicacion_id INTEGER NOT NULL,
    FOREIGN KEY (ubicacion_id) REFERENCES ubicaciones(id),
    observaciones TEXT NOT NULL
);
-- TODO 02. Insertar las categorías, las ubicaciones y los equipos indicados en el enunciado.
INSERT INTO categorias
    VALUES ('audio', 'Audio'),
           ('proyeccion', 'Proyección'),
           ('informatica', 'Informática');

INSERT INTO ubicaciones
    VALUES (1, 'Armario A1'),
           (2, 'Aula 2.4');

INSERT INTO equipos
    VALUES (7, 'Altavoz portátil', 'audio', 1, 'Revisar el cable de carga'),
           (12, 'Micrófono de mano', 'audio', 1, 'Cambiar las pilas de repuesto'),
           (21, 'Proyector del aula', 'proyeccion', 2, 'Limpiar el filtro');